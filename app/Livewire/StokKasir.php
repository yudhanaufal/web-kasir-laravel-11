<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;
use App\Models\DetailPembelian;
use App\Models\DetailTransaksi;


class StokKasir extends Component
{
    use WithPagination;

    public $searchTerm = '';

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $tokoId = Auth::user()->toko_id;

        $produkData = Produk::where('toko_id', $tokoId)
            ->where('nama', 'like', '%' . $this->searchTerm . '%')
            ->paginate(10) // Menambahkan pagination di query
            ->through(function ($produk) use ($tokoId) {
                $totalStok = DetailPembelian::where('produk_id', $produk->id)
                    ->where('toko_id', $tokoId)
                    ->sum('stok');
                $sisaStok = DetailPembelian::where('produk_id', $produk->id)
                    ->where('toko_id', $tokoId)
                    ->sum('jumlah');
                $jumlahTerjual = $totalStok - $sisaStok;

                return [
                    'nama_produk' => $produk->nama,
                    'total_stok' => $totalStok,
                    'sisa_stok' => $sisaStok,
                    'jumlah_terjual' => $jumlahTerjual,
                ];
            });

        return view('livewire.stok-kasir', [
            'produkData' => $produkData
        ]);
    }
}
