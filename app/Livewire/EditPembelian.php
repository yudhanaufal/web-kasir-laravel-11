<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pembelian;
use App\Models\Produk;
use App\Models\DetailPembelian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class EditPembelian extends Component
{
    public $pembelianId;
    public $pembelian;
    public $supplier_id;
    public $search = '';
    public $hasilPencarian = [];
    public $semuaProduk = [];
    public $total = 0;
    public $hargaBeli = [];
    public $hargaJual = [];
    public $toko_id = 1;

    public function mount($pembelianId)
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola'])) {
            abort(403);
        }

        $this->pembelianId = $pembelianId;
        $this->pembelian = Pembelian::with('DetailPembelian.produk')->findOrFail($this->pembelianId);
        // Inisialisasi data yang diperlukan
        if ($this->pembelian) {
            $this->supplier_id = $this->pembelian->supplier_id;
            $this->semuaProduk = $this->pembelian->DetailPembelian->map(function ($item) {
                return [
                    'id' => $item->id,
                    'produk_id' => $item->produk_id,
                    'kode' => $item->produk->kode,
                    'nama' => $item->produk->nama,
                    'jumlah' => $item->jumlah,
                    'stok' => $item->stok, 
                    'harga_beli' => $item->harga_beli,
                    'harga_jual' => $item->harga_jual,
                ];
            })->toArray();
            $this->calculateTotal();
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
    

    public function pilihProduk($produkId)
    {
        $produk = Produk::find($produkId);
        if ($produk) {
            $this->semuaProduk[] = [
                'id' => null,
                'produk_id' => $produk->id,
                'kode' => $produk->kode,
                'nama' => $produk->nama,
                'jumlah' => 1,
                'stok'=>1,
                'harga_beli' => $produk->harga_beli,
                'harga_jual' => $produk->harga_jual,
            ];
            $this->calculateTotal();
        }
        $this->search = '';
        $this->hasilPencarian = [];
    }

    public function updateQuantityJumlah($index, $quantity)
    {
        if ($quantity < 1) {
            $quantity = 1;
        }
        $this->semuaProduk[$index]['jumlah'] = $quantity;
        $this->calculateTotal();
    }
    public function updateQuantityStok($index, $quantity)
    {
        if ($quantity < 1) {
            $quantity = 1;
        }
        $this->semuaProduk[$index]['stok'] = $quantity;
        $this->calculateTotal();
    }

    public function updatePriceBuy($index, $price)
    {
        $this->semuaProduk[$index]['harga_beli'] = $price;
        $this->calculateTotal();
    }
    public function updatePriceSell($index, $price)
    {
        $this->semuaProduk[$index]['harga_jual'] = $price;
        $this->calculateTotal();
    }

    public function removeProduct($index)
    {
        unset($this->semuaProduk[$index]);
        $this->semuaProduk = array_values($this->semuaProduk);
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = array_reduce($this->semuaProduk, function ($carry, $item) {
            return $carry + ($item['stok'] * $item['harga_beli']);
        }, 0);
    }

    public function simpanPembelian()
    {
        // Ambil data pembelian berdasarkan ID
        $pembelian = Pembelian::find($this->pembelianId);
        if ($pembelian) {
            // Perbarui data pembelian
            $pembelian->supplier_id = $this->supplier_id;
            $pembelian->total = $this->total;
            $pembelian->save();

            // Ambil toko_id dari pembelian
            $tokoId = $pembelian->toko_id;

            // Simpan atau perbarui detail pembelian
            foreach ($this->semuaProduk as $detail) {
                DetailPembelian::updateOrCreate(
                    [
                        'pembelian_id' => $pembelian->id,
                        'produk_id' => $detail['produk_id'],
                    ],
                    [
                        'kode_produk' => $detail['kode'],
                        'harga_beli' => $detail['harga_beli'],
                        'harga_jual' => $detail['harga_jual'],
                        'jumlah' => $detail['jumlah'],
                        'stok' => $detail['stok'],
                        'toko_id' => $tokoId, // Ambil toko_id dari pembelian
                    ]
                );
            }

            // Hapus produk yang tidak ada di input terbaru
            $produkIds = collect($this->semuaProduk)->pluck('produk_id')->toArray();
            $pembelian->DetailPembelian()->whereNotIn('produk_id', $produkIds)->delete();

            // Beri notifikasi dan redirect
            session()->flash('message', 'Pembelian berhasil diperbarui.');
            return redirect()->route('laporan-pembelian');
        }
    }

    public function render()
    {
        return view('livewire.edit-pembelian', [
            'semuaProduk' => $this->semuaProduk,
        ]);
    }
}
