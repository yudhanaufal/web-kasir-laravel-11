<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaksi;
use Carbon\Carbon;
use App\Models\DetailPembelian;
use App\Models\Toko;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\member;

class LaporanTransaksi extends Component
{
    use WithPagination;

    public $selectedTransaksi = null;
    public $startDate;
    public $endDate;
    public $tokoFilter = null; // Tambahkan properti untuk filter toko

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {

        if (!in_array(Auth::user()->peran, ['admin', 'manajer', 'kasir'])) {
            abort(403);
        }
        $this->startDate = Carbon::today()->format('Y-m-d');
        $this->endDate = Carbon::today()->format('Y-m-d');
    }

    public function getLaporanData($startDate, $endDate)
    {
        $transaksis = Transaksi::with(['detailTransaksi.produk', 'toko'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $data = $transaksis->map(function ($transaksi) {
            return $transaksi->detailTransaksi->map(function ($detail) use ($transaksi) {
               


                // Cari harga beli berdasarkan FIFO di tabel detail pembelian
                $detailPembelian = \App\Models\DetailPembelian::where('produk_id', $detail->produk_id)
                    ->where('toko_id', $transaksi->toko_id)
                    ->orderBy('created_at', 'asc')
                    ->first();

                $hargaJual = $detail->harga_khusus ?? $detailPembelian->harga_jual;
                $hargaBeli = $detailPembelian ? $detailPembelian->harga_beli : 0;

                
                $gapUntungAngka = $hargaJual - $hargaBeli;
                $gapUntungPersen = $hargaBeli > 0 ? ($gapUntungAngka / $hargaBeli) * 100 : 0;

             
                $member = $detail->kode_member
                    ? member::where('kode', $detail->kode_member)->first()
                    : null;

                return [
                    'invoice' => $transaksi->kode,
                    'member' => $member ? $member->nama : 'Non-Member',
                    'alamat_member' => $member ? $member->alamat : '-',
                    'kategori_member' => $member ? $member->kategori : '-',
                    'no_hp_member' => $member ? $member->no_hp : '-',
                    'toko' => $transaksi->toko->nama ?? '-',
                    'kasir' => $transaksi->kasir,
                    'produk' => $detail->produk->nama ?? '-',
                    'qty' => $detail->jumlah,
                    'harga_jual' => $hargaJual,
                    'harga_beli' => $hargaBeli,
                    'gap_untung_angka' => $gapUntungAngka,
                    'gap_untung_persen' => round($gapUntungPersen, 2),
                    'tgl' => $transaksi->created_at->format('Y-m-d'),
                    'jam' => $transaksi->created_at->format('H:i:s'),
                ];
            });
        });

        return $data->flatten(1)->toArray();
    }

    public function exportExcel()
    {
        $this->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
        ]);

        $laporan = $this->getLaporanData($this->startDate, $this->endDate);

        return Excel::download(
            new \App\Exports\TransaksiExport($laporan, $this->startDate, $this->endDate),
            'laporan_transaksi_' . $this->startDate . '_to_' . $this->endDate . '.xlsx'
        );
    }

    public function selectTransaksi($transaksiId)
    {
        $this->selectedTransaksi = Transaksi::with('detailTransaksi.produk')->find($transaksiId);

        if ($this->selectedTransaksi) {
            foreach ($this->selectedTransaksi->detailTransaksi as $detail) {
                // Periksa jika ada harga_khusus, jika tidak gunakan harga_jual dari detail pembelian
                $hargaJual = $detail->harga_khusus ?? $this->getActiveHargaJual($detail->produk_id);
                $detail->harga_jual = $hargaJual;
            }
        }
    }

    public function filterTransaksi()
    {
        $this->resetPage(); // Mengatur ulang pagination ke halaman pertama saat filter diterapkan
    }

    public function getActiveHargaJual($produkId)
    {
        $detailPembelian = DetailPembelian::where('produk_id', $produkId)
            ->orderBy('created_at', 'desc')
            ->first();
        return $detailPembelian ? $detailPembelian->harga_jual : null;
    }
    public function deleteTransaksi($transaksiId)
    {
        $transaksi = Transaksi::with('detailTransaksi')->find($transaksiId);

        if (!$transaksi) {
            session()->flash('error', 'Transaksi tidak ditemukan.');
            return;
        }

        // Loop melalui setiap detail transaksi untuk mengembalikan stok ke detail pembelian
        foreach ($transaksi->detailTransaksi as $detail) {
            // Cari stok yang sesuai di detail_pembelians (FIFO)
            $stokFIFO = DetailPembelian::where('produk_id', $detail->produk_id)
                ->where('toko_id', $transaksi->toko_id)
                ->orderBy('created_at', 'asc')
                ->first();

            if ($stokFIFO) {
                // Kembalikan jumlah stok
                $stokFIFO->jumlah += $detail->jumlah;
                $stokFIFO->save();
            } else {
                // Jika tidak ada data pembelian, tambahkan pemberitahuan
                session()->flash('error', 'Detail pembelian untuk produk ini tidak ditemukan.');
                return;
            }
        }

        // Hapus transaksi
        $transaksi->delete();

        session()->flash('success', 'Transaksi berhasil dihapus dan stok dikembalikan.');
    }


    public function render()
    {
        $query = Transaksi::query();

        $query->whereBetween('created_at', [
            Carbon::parse($this->startDate)->startOfDay(),
            Carbon::parse($this->endDate)->endOfDay()
        ]);


        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay()
            ]);
        }

        if ($this->tokoFilter) {
            $query->where('toko_id', $this->tokoFilter);
        }

        $transaksis = $query->paginate(10);

        return view('livewire.laporan-transaksi', [
            'transaksis' => $transaksis,
            'tokos' => Toko::all(), // Ambil semua data toko untuk dropdown filter
        ]);
    }
}
