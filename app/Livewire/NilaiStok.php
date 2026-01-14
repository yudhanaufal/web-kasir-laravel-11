<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Produk;
use App\Models\DetailPembelian;
use App\Models\Toko; // Pastikan model Toko diimport
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class NilaiStok extends Component
{
    public $startDate;
    public $endDate;
    public $tokoFilter = null; // Tambahkan properti untuk filter toko
    public $produkDetails = [];

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola'])) {
            abort(403);
        }
        
        $this->calculateStokFIFO();
    }

    public function calculateStokFIFO()
    {
        // Query dasar untuk mengambil data stok dari detail_pembelians
        $query = DetailPembelian::with('produk')
            ->orderBy('created_at', 'asc');

        // Tambahkan filter berdasarkan tanggal jika tanggal tersedia
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }

        // Tambahkan filter berdasarkan toko jika dipilih
        if ($this->tokoFilter) {
            $query->whereHas('produk', function ($q) {
                $q->where('toko_id', $this->tokoFilter);
            });
        }

        $pembelians = $query->where('jumlah', '>', 0)->get();
       
        // Proses data stok berdasarkan FIFO
        $this->produkDetails = [];
        foreach ($pembelians as $key => $pembelian) {
            $this->produkDetails[] = [
                'no' => $key + 1,
                'nama_produk' => $pembelian->produk->nama,
                'harga_beli' => $pembelian->harga_beli,
                'jumlah' => $pembelian->jumlah,
                'total' => $pembelian->jumlah * $pembelian->harga_beli,
                'tanggal' => $pembelian->created_at,
            ];
        }
    }

    public function render()
    {
        return view('livewire.nilai-stok', [
            'produkDetails' => $this->produkDetails,
            'totalNilai' => array_sum(array_column($this->produkDetails, 'total')),
            'tokos' => Toko::all(), // Ambil semua data toko untuk dropdown filter
        ]);
    }
}
