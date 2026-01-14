<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\DetailTransaksi;
use App\Models\Transaksi as ModelsTransaksi;
use App\Models\Produk;
use App\Models\Member;
use App\Models\DetailPembelian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EditTransaksi extends Component
{
    public $transaksiId;
    public $transaksi;
    public $detailTransaksi = [];
    public $kode_member;
    public $nama_member;
    public $bayar;
    public $kembalian;
    public $totalSemuaBelanja = 0;
    public $searchProduk = '';
    public $hasilPencarian = [];
    public $hargaKhusus = [];
    public $jumlah = 1;
    public $createdAt;
    public $updatedAt;

    public function mount($transaksiId)

    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola'])) {
            abort(403);
        }

        $this->transaksiId = $transaksiId;
        $this->transaksi = ModelsTransaksi::with('detailTransaksi.produk')->find($transaksiId);

        if ($this->transaksi) {
            $this->kode_member = $this->transaksi->kode_member ?? null;
            $this->nama_member = $this->kode_member ? Member::where('kode', $this->kode_member)->value('nama') : 'Bukan Member';
            $this->detailTransaksi = $this->transaksi->detailTransaksi->toArray();
            $this->createdAt = $this->transaksi->created_at->format('Y-m-d H:i:s'); // Inisialisasi
            $this->updatedAt = $this->transaksi->updated_at->format('Y-m-d H:i:s'); // Inisialisasi
            $this->hitungTotalBelanja();
        }
    }

    public function updatedBayar()
    {
        $bayarNumerik = (float) $this->bayar;
        $totalNumerik = (float) $this->totalSemuaBelanja;
        $this->kembalian = $bayarNumerik - $totalNumerik;
    }

    public function updatedKodeMember()
    {
        $this->nama_member = ''; // Reset nama member
        if (!empty($this->kode_member)) {
            $member = Member::where('kode', $this->kode_member)->first();
            if ($member) {
                $this->nama_member = $member->nama;
                session()->flash('success', 'Member ditemukan: ' . $this->nama_member);
            } else {
                session()->flash('error', 'Member tidak ditemukan dengan kode: ' . $this->kode_member);
                $this->nama_member = 'Member tidak ditemukan';
            }
        }
    }

    public function ubahJumlah($detailTransaksiId, $jumlahBaru)
    {
        $detailTransaksi = DetailTransaksi::find($detailTransaksiId);
        if ($detailTransaksi) {
            $produk = Produk::find($detailTransaksi->produk_id);
            if (!$produk) return;

            $jumlahLama = $detailTransaksi->jumlah;
            $perbedaanJumlah = $jumlahBaru - $jumlahLama;

            if ($perbedaanJumlah > 0) {
                $jumlahDiambil = $this->ambilJumlahProduk($produk->id, $perbedaanJumlah);
                if ($jumlahDiambil < $perbedaanJumlah) {
                    session()->flash('error', 'Stok tidak mencukupi untuk penambahan yang diminta.');
                    return;
                }
            } else if ($perbedaanJumlah < 0) {
                $this->kembalikanStok($produk->id, abs($perbedaanJumlah));
            }

            $detailTransaksi->jumlah = $jumlahBaru;
            $detailTransaksi->save();
            $this->hitungTotalBelanja();
        }
    }
    
    public function updatedSearchProduk()
    {
        if ($this->transaksi && $this->transaksi->toko_id) {
            $this->hasilPencarian = Produk::where('toko_id', $this->transaksi->toko_id)
                ->where(function ($query) {
                    $query->where('nama', 'like', '%' . $this->searchProduk . '%')
                        ->orWhere('kode', 'like', '%' . $this->searchProduk . '%');
                })
                ->limit(10)
                ->get();
        } else {
            $this->hasilPencarian = collect(); // Kosongkan hasil pencarian jika toko_id tidak tersedia
        }
    }


    public function tambahProduk($produkId)
    {
        $produk = Produk::find($produkId);
        if ($produk && $this->transaksi) {
            $hargaJual = $this->getActiveHargaJual($produkId);
            if (is_null($hargaJual)) {
                session()->flash('error', 'Harga jual tidak ditemukan untuk produk ini.');
                return;
            }

            // Mengurangi jumlah stok di detail pembelian
            $detailPembelian = DetailPembelian::where('produk_id', $produkId)
                ->where('jumlah', '>', 0)
                ->orderBy('created_at', 'asc')
                ->first();

            if (!$detailPembelian) {
                session()->flash('error', 'Stok tidak mencukupi untuk produk ini.');
                return;
            }

            $detailPembelian->jumlah -= 1;
            $detailPembelian->save();

            DetailTransaksi::updateOrCreate([
                'transaksi_id' => $this->transaksi->id,
                'produk_id' => $produkId,
            ], [
                'kode_produk' => $produk->kode,
                'harga_jual' => $hargaJual,
                'jumlah' => DB::raw("COALESCE(jumlah, 0) + 1"),
                'toko_id' => $this->transaksi->toko_id, // Pastikan toko_id disertakan
            ]);

            $this->reset('searchProduk', 'hasilPencarian', 'jumlah');
            $this->hitungTotalBelanja();
        }
    }


    public function ubahHargaKhusus($detailTransaksiId, $hargaBaru)
    {
        $detailTransaksi = DetailTransaksi::find($detailTransaksiId);
        if ($detailTransaksi) {
            $detailTransaksi->harga_khusus = $hargaBaru;
            $detailTransaksi->save();
            $this->hitungTotalBelanja();
        }
    }

    public function hapusProduk($id)
    {
        $detail = DetailTransaksi::find($id);
        if ($detail) {
            $this->kembalikanStok($detail->produk_id, $detail->jumlah);
            $detail->delete();
            $this->hitungTotalBelanja();
        }
    }

    public function getActiveHargaJual($produkId)
    {
        $detailPembelian = DB::table('detail_pembelians')
            ->where('produk_id', $produkId)
            ->orderBy('created_at', 'desc')
            ->first();
        return $detailPembelian ? $detailPembelian->harga_jual : null;
    }


    private function ambilJumlahProduk($produkId, $jumlahDibutuhkan)
    {
        $batches = DetailPembelian::where('produk_id', $produkId)
            ->where('jumlah', '>', 0)
            ->orderBy('created_at', 'asc')
            ->get();

        $jumlahDiambil = 0;
        foreach ($batches as $batch) {
            $jumlahMungkin = min($batch->jumlah, $jumlahDibutuhkan - $jumlahDiambil);
            if ($jumlahMungkin > 0) {
                $batch->jumlah -= $jumlahMungkin;
                $batch->save();
                $jumlahDiambil += $jumlahMungkin;
            }
            if ($jumlahDiambil >= $jumlahDibutuhkan) {
                break;
            }
        }

        if ($jumlahDiambil < $jumlahDibutuhkan) {
            session()->flash('error', 'Stok tidak mencukupi. Hanya tersedia ' . $jumlahDiambil . ' dari ' . $jumlahDibutuhkan);
        }

        return $jumlahDiambil;
    }

    private function kembalikanStok($produkId, $jumlah)
    {
        $batches = DetailPembelian::where('produk_id', $produkId)
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($batches as $batch) {
            if ($jumlah > 0) {
                $jumlahDapatDikembalikan = min($batch->stok - $batch->jumlah, $jumlah);
                $batch->jumlah += $jumlahDapatDikembalikan;
                $batch->save();
                $jumlah -= $jumlahDapatDikembalikan;
            }
            if ($jumlah <= 0) {
                break;
            }
        }
    }

    public function hitungTotalBelanja()
    {
        $total = 0;
        if ($this->transaksi) {
            foreach ($this->transaksi->detailTransaksi as $detail) {
                $harga = $detail->harga_khusus ?? $this->getActiveHargaJual($detail->produk_id);
                $total += $detail->jumlah * $harga;
            }
        }
        $this->totalSemuaBelanja = $total;
    }
    public function simpanTransaksi()
    {
        if ($this->transaksi) {
            // Hapus pembaruan `kode_member` di model Transaksi
            $this->transaksi->total = $this->totalSemuaBelanja;
            $this->transaksi->save();

            // Perbarui `kode_member` hanya di tabel `detail_transaksis`
            if ($this->kode_member) {
                DetailTransaksi::where('transaksi_id', $this->transaksi->id)
                    ->update(['kode_member' => $this->kode_member]);
            }

            session()->flash('success', 'Transaksi berhasil diperbarui.');
            return redirect()->route('laporan-transaksi');
        }
    }
    public function updateTimestamps()
    {
        if ($this->transaksi) {
            // Validasi format tanggal
            try {
                $createdAt = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $this->createdAt);
                $updatedAt = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $this->updatedAt);

                $this->transaksi->created_at = $createdAt;
                $this->transaksi->updated_at = $updatedAt;
                $this->transaksi->save();

                session()->flash('success', 'Tanggal berhasil diperbarui.');
            } catch (\Exception $e) {
                session()->flash('error', 'Format tanggal tidak valid. Gunakan format: Y-m-d H:i:s.');
            }
        }
    }


    public function render()
    {
        return view('livewire.edit-transaksi', [
            'transaksi' => $this->transaksi
        ]);
    }
}
