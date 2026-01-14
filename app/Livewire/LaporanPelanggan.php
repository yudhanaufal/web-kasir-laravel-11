<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class LaporanPelanggan extends Component
{
    public $startDate;
    public $endDate;
    public $peringkatMember = [];
    public $detailTransaksi = [];
    public $kategoriFilter = 'all';
    public $tokoFilter = null;
    public $semuaToko = [];
    public $totalPembelian = 0;
    public $totalLabaPelanggan = 0;

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola'])) {
            abort(403);
        }

        $this->startDate = Carbon::now()->startOfMonth()->toDateString();
        $this->endDate = Carbon::now()->endOfMonth()->toDateString();
        $this->semuaToko = DB::table('tokos')->select('id', 'nama')->get(); // Ambil daftar toko
        $this->loadData();
    }

    public function filterByDate()
    {
        $this->loadData();
    }

    public function filterByKategori($kategori)
    {
        $this->kategoriFilter = $kategori;
        $this->loadData();
    }

    public function filterByToko($tokoId)
    {
        $this->tokoFilter = $tokoId;
        $this->loadData();
    }

    public function showDetail($kodeMember)
    {
        $subqueryDetailPembelian = DB::table('detail_pembelians')
            ->select('produk_id', 'harga_jual', 'harga_beli', DB::raw('MAX(created_at) as max_created_at'))
            ->groupBy('produk_id', 'harga_jual', 'harga_beli');

        $this->detailTransaksi = DB::table('detail_transaksis')
            ->join('produks', 'produks.id', '=', 'detail_transaksis.produk_id')
            ->joinSub($subqueryDetailPembelian, 'latest_detail_pembelian', function ($join) {
                $join->on('latest_detail_pembelian.produk_id', '=', 'detail_transaksis.produk_id');
            })
            ->select(
                'produks.nama',
                DB::raw('SUM(detail_transaksis.jumlah) as total_jumlah'),
                DB::raw('COALESCE(detail_transaksis.harga_khusus, latest_detail_pembelian.harga_jual) as harga_per_produk'), // Gunakan harga khusus jika ada
                DB::raw('SUM(detail_transaksis.jumlah * COALESCE(detail_transaksis.harga_khusus, latest_detail_pembelian.harga_jual)) as total_harga'),
                DB::raw('SUM((COALESCE(detail_transaksis.harga_khusus, latest_detail_pembelian.harga_jual) - latest_detail_pembelian.harga_beli) * detail_transaksis.jumlah) as total_laba')
            )
            ->where('detail_transaksis.kode_member', $kodeMember)
            ->whereBetween('detail_transaksis.created_at', [$this->startDate, $this->endDate])
            ->groupBy('produks.nama', 'harga_per_produk')
            ->orderBy('total_laba', 'desc')
            ->get();
    }



    public function loadData()
    {
        $subqueryDetailPembelian = DB::table('detail_pembelians')
            ->select('produk_id', 'harga_jual', 'harga_beli', DB::raw('MAX(created_at) as max_created_at'))
            ->groupBy('produk_id', 'harga_jual', 'harga_beli');

        $query = DB::table('members')
            ->join('detail_transaksis', 'detail_transaksis.kode_member', '=', 'members.kode')
            ->join('produks', 'produks.id', '=', 'detail_transaksis.produk_id')
            ->joinSub($subqueryDetailPembelian, 'latest_detail_pembelian', function ($join) {
                $join->on('latest_detail_pembelian.produk_id', '=', 'detail_transaksis.produk_id');
            })
            ->select(
                'members.nama',
                'members.kode',
                'members.kategori',
                DB::raw('SUM((COALESCE(detail_transaksis.harga_khusus, latest_detail_pembelian.harga_jual) - latest_detail_pembelian.harga_beli) * detail_transaksis.jumlah) as laba_pelanggan'),
                DB::raw('SUM(detail_transaksis.jumlah * COALESCE(detail_transaksis.harga_khusus, latest_detail_pembelian.harga_jual)) as total_pembelian'),
                DB::raw('COUNT(DISTINCT detail_transaksis.transaksi_id) as jumlah_transaksi')
            )
            ->whereBetween('detail_transaksis.created_at', [$this->startDate, $this->endDate]);

        if ($this->kategoriFilter != 'all') {
            $query->where('members.kategori', $this->kategoriFilter);
        }

        if ($this->tokoFilter) {
            $query->where('produks.toko_id', $this->tokoFilter);
        }

        $this->peringkatMember = $query
            ->groupBy('members.nama', 'members.kode', 'members.kategori')
            ->orderBy('laba_pelanggan', 'desc')
            ->limit(5)
            ->get();
        $this->totalPembelian = collect($this->peringkatMember)->sum('total_pembelian');
        $this->totalLabaPelanggan = collect($this->peringkatMember)->sum('laba_pelanggan');
    }


    public function render()
    {
        return view('livewire.laporan-pelanggan', [
            'peringkatMember' => $this->peringkatMember,
            'semuaToko' => $this->semuaToko, // Pass daftar toko ke tampilan
        ]);
    }
}
