<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pembelian as ModelsPembelian;
use App\Models\Produk;
use App\Models\detailPembelian;
use App\Models\Toko;
use Illuminate\Support\Facades\Auth;


class Pembelian extends Component
{
    public $kode, $total, $bayar, $hutang, $supplier_id, $supplier;
    public $transaksiAktif = null;
    public $search = '';
    public $hasilPencarian = [];
    public $hargaBeli = [];
    public $hargaJual = [];
    public $jenisPembayaran = 'cash';
    public $toko_id = null; // Tambahkan variabel toko_id
    public $tokos; // Untuk menyimpan daftar toko

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola','kasir'])) {
            abort(403);
        }

        $this->tokos = Toko::all(); // Ambil semua toko untuk dropdown
    }


    public function setJenisPembayaran($jenis)
    {
        $this->jenisPembayaran = $jenis;
        if ($jenis === 'hutang') {
            $this->bayar = 0; // Set otomatis ke 0 jika memilih hutang
        }
    }

    public function updatedSearch()
    {
        // Pastikan hanya menampilkan hasil pencarian yang sesuai dengan toko yang dipilih
        $this->hasilPencarian = Produk::where('toko_id', $this->toko_id)
            ->where(function ($query) {
                $query->where('nama', 'like', '%' . $this->search . '%')
                    ->orWhere('kode', 'like', '%' . $this->search . '%');
            })
            ->limit(10)
            ->get();
    }

    public function batalTransaksi()
    {
        if ($this->transaksiAktif) {
            // Hapus detail pembelian terkait transaksi aktif
            DetailPembelian::where('pembelian_id', $this->transaksiAktif->id)->delete();
            $this->transaksiAktif->delete();
            session()->flash('message', 'Transaksi berhasil dibatalkan.');
        }
        // Reset data transaksi di Livewire
        $this->reset('transaksiAktif', 'total', 'supplier_id', 'search', 'hasilPencarian');
    }

    public function simpanPembelian()
    {
        if ($this->transaksiAktif) {
            $this->hitungTotalBelanja();

            // Simpan toko_id ke transaksi aktif
            $this->transaksiAktif->toko_id = $this->toko_id;
            $this->transaksiAktif->supplier_id = $this->supplier_id;

            if ($this->jenisPembayaran === 'cash') {
                $this->transaksiAktif->bayar = $this->total;
                $this->transaksiAktif->hutang = 0;
            } else {
                $this->transaksiAktif->bayar = 0;
                $this->transaksiAktif->hutang = $this->total;
            }

            $this->transaksiAktif->save();

            // Perbarui detail pembelian dengan toko_id
            foreach ($this->transaksiAktif->detailPembelian as $detail) {
                $detail->toko_id = $this->toko_id;
                $detail->save();
            }

            session()->flash('message', 'Pembelian berhasil disimpan sebagai ' . ($this->jenisPembayaran === 'cash' ? 'Cash' : 'Hutang') . '.');
        }

        $this->reset('transaksiAktif', 'total', 'supplier_id', 'bayar', 'jenisPembayaran', 'toko_id');
    }


    public function pilihProduk($produkId)
    {
        $produk = Produk::find($produkId);

        if ($produk && $this->transaksiAktif) {
            $hargaBeliTerbaru = $this->getActiveHargaBeli($produkId) ?? 0;
            $hargaJualTerbaru = $this->getActiveHargaJual($produkId) ?? 0;

            $existingDetail = DetailPembelian::where('pembelian_id', $this->transaksiAktif->id)
                ->where('produk_id', $produkId)
                ->first();

            if (!$existingDetail) {
                DetailPembelian::create([
                    'pembelian_id' => $this->transaksiAktif->id,
                    'produk_id' => $produk->id,
                    'kode_produk' => $produk->kode,
                    'harga_beli' => $hargaBeliTerbaru,
                    'harga_jual' => $hargaJualTerbaru,
                    'jumlah' => 1,
                    'stok' => 1,
                    'toko_id' => $this->toko_id, // Simpan toko_id di detail pembelian
                ]);
            } else {
                $existingDetail->increment('jumlah', 1);
                $existingDetail->increment('stok', 1);
                $existingDetail->harga_beli = $hargaBeliTerbaru;
                $existingDetail->harga_jual = $hargaJualTerbaru;
                $existingDetail->toko_id = $this->toko_id; // Pastikan toko_id diperbarui
                $existingDetail->save();
            }

            $this->hitungTotalBelanja();
        }
    }


    public function hapusProduk($id)
    {
        $detail = detailPembelian::find($id); 
        if ($detail) {
            $produk_id = $detail->produk_id; 
            $detail->delete();
            $stokTersisa = detailPembelian::where('produk_id', $produk_id)->sum('jumlah');
            $this->hitungTotalBelanja();
        }
    }




    public function transaksiBaru()
    {
        // Reset status dan data transaksi saat ini sebelum membuat yang baru
        $this->resetTransaksi();

        // Ambil transaksi terakhir berdasarkan `toko_id` yang dipilih
        $lastTransaction = ModelsPembelian::where('toko_id', $this->toko_id)
            ->orderBy('id', 'desc')
            ->first();

        // Buat nomor invoice baru yang urut berdasarkan transaksi terakhir dari toko yang sama
        $newNumber = $lastTransaction ? (int) substr($lastTransaction->kode, -4) + 1 : 1;

        $newKode = 'INV/' . str_pad($newNumber, 4, '0', STR_PAD_LEFT) . '/T' . $this->toko_id;

        // Membuat record transaksi baru
        $this->transaksiAktif = new ModelsPembelian();
        $this->transaksiAktif->kode = $newKode;
        $this->transaksiAktif->total = 0;
        $this->transaksiAktif->toko_id = $this->toko_id; // Set toko_id pada transaksi baru

        if (!$this->transaksiAktif->save()) {
            session()->flash('error', 'Gagal menyimpan transaksi baru.');
        } else {
            session()->flash('success', 'Transaksi baru berhasil dibuat.');
        }
    }
    public function resetTransaksi()
    {
        $this->reset([
            'kode',
            'total',
            'bayar',
            'hutang',
            'supplier_id',
            'search',
            'hasilPencarian',
            'hargaBeli',
            'hargaJual',
            'transaksiAktif',
            'jenisPembayaran',
        ]);
    }

    public function ubahJumlah($detailId, $jumlah)
    {
        $detail = DetailPembelian::find($detailId);

        if ($detail) {
            $detail->jumlah = max($jumlah, 0);
            $detail->stok = $detail->jumlah;
            $detail->save();
            $this->hitungTotalBelanja();
        }
    }

    public function editPembelian($id)
    {
        // Cari transaksi pembelian berdasarkan ID
        $this->transaksiAktif = ModelsPembelian::with('detailPembelian.produk')->find($id);

        if ($this->transaksiAktif) {
            // Ambil data pembelian dan supplier
            $this->kode = $this->transaksiAktif->kode;
            $this->total = $this->transaksiAktif->total;
            $this->supplier_id = $this->transaksiAktif->supplier_id;

            // Ambil detail produk dan harga beli untuk diedit
            $this->hargaBeli = $this->transaksiAktif->detailPembelian->pluck('produk.harga_beli', 'produk.id')->toArray();
        }
    }

    public function updatePembelian()
    {
        if ($this->transaksiAktif) {
            // Simpan supplier dan total terbaru
            $this->transaksiAktif->supplier_id = $this->supplier_id;
            $this->hitungTotalBelanja();
            $this->transaksiAktif->save();

            // Simpan harga beli yang telah diubah
            foreach ($this->hargaBeli as $produkId => $harga) {
                $produk = Produk::find($produkId);
                if ($produk) {
                    $produk->harga_beli = $harga;
                    $produk->save();
                }
            }

            session()->flash('message', 'Pembelian berhasil diperbarui.');
            $this->reset(); // Reset form setelah update
        }
    }


    public function ubahHargaBeli($detailId, $newPrice)
    {
        $detail = DetailPembelian::find($detailId);
        if ($detail) {
            $detail->harga_beli = $newPrice;
            $detail->save();
            $this->hitungTotalBelanja(); // Recalculate total after price update
        }
    }

    public function ubahHargaJual($detailId, $newPrice)
    {
        $detail = DetailPembelian::find($detailId);
        if ($detail) {
            $detail->harga_Jual = $newPrice;
            $detail->save();
        }
    }

    public function getActiveHargaBeli($produkId)
    {
        $detailPembelian = DetailPembelian::where('produk_id', $produkId)
            ->orderBy('created_at', 'desc') // Pastikan mengambil yang terakhir ditambahkan yang masih ada stok
            ->first();

        return $detailPembelian ? $detailPembelian->harga_beli : null;
    }
    public function getActiveHargaJual($produkId)
    {
        $detailPembelian = DetailPembelian::where('produk_id', $produkId)
            ->orderBy('created_at', 'desc') // Pastikan mengambil yang terakhir ditambahkan yang masih ada stok
            ->first();

        return $detailPembelian ? $detailPembelian->harga_jual : null;
    }

    public function hitungTotalBelanja()
    {
        if ($this->transaksiAktif) {
            $this->total = $this->transaksiAktif->detailPembelian->sum(function ($detail) {
                return $detail->jumlah * $detail->harga_beli;
            });
            $this->transaksiAktif->total = $this->total;
            $this->transaksiAktif->save();
        }
    }


    public function render()
    {
        $semuaProduk = $this->transaksiAktif ? DetailPembelian::where('pembelian_id', $this->transaksiAktif->id)->get() : [];

        return view('livewire.pembelian', [
            'semuaProduk' => $semuaProduk,
            'tokos' => $this->tokos, // Pass daftar toko ke blade
        ]);
    }
}
