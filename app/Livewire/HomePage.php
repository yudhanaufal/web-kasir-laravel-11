<?php


namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Toko;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Sum;




class HomePage extends Component
{
    public $startDate;
    public $endDate;
    public $penjualanBerdasarkanTanggal;
    public $penjualanHariIni;
    public $penjualanBulanIni;
    public $labaBersihHariIni;
    public $labaBersihBulanIni;
    public $peringkatMember = [];
    public $peringkatProduk = [];
    public $tokoFilter = null; // Tambahkan properti untuk filter toko

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola', 'kasir'])) {
            abort(403);
        }


        $this->startDate = Carbon::now()->startOfMonth()->toDateString();
        $this->endDate = Carbon::now()->endOfMonth()->toDateString();

        $this->loadData();
    }

    public function updatedStartDate()
    {
        $this->loadData();
    }

    public function updatedEndDate()
    {
        $this->loadData();
    }

    public function updatedTokoFilter()
    {
        $this->loadData();
    }
    public function filterData()
    {
        $this->loadData();
    }

    public function loadData()
    {


        $this->penjualanBerdasarkanTanggal =
            Transaksi::whereBetween('created_at', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay()
            ])
            ->when($this->tokoFilter, fn($query) => $query->where('toko_id', $this->tokoFilter))
            ->sum('total');

        // Penjualan Bulan Ini

        $this->penjualanHariIni = Transaksi::whereDate('created_at', Carbon::today())
            ->when($this->tokoFilter, fn($query) => $query->where('toko_id', $this->tokoFilter))
            ->sum('total');

        // Penjualan Bulan Ini
        $this->penjualanBulanIni = Transaksi::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->when($this->tokoFilter, fn($query) => $query->where('toko_id', $this->tokoFilter))
            ->sum('total');

        // Laba Bersih Hari Ini
        $this->labaBersihHariIni = DB::table('detail_transaksis')
            ->join('produks', 'produks.id', '=', 'detail_transaksis.produk_id')
            ->leftJoinSub(
                DB::table('detail_pembelians as dp')
                    ->select('dp.produk_id', 'dp.harga_beli', 'dp.harga_jual', 'dp.created_at')
                    ->join('detail_transaksis as dt', 'dt.produk_id', '=', 'dp.produk_id')
                    ->whereRaw('dp.created_at <= dt.created_at')
                    ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, dt.created_at, dp.created_at)) ASC')
                    ->limit(1),
                'nearest_purchase',
                'nearest_purchase.produk_id',
                '=',
                'detail_transaksis.produk_id'
            )
            ->whereDate('detail_transaksis.created_at', Carbon::today())
            ->when($this->tokoFilter, fn($query) => $query->where('produks.toko_id', $this->tokoFilter))
            ->sum(DB::raw('(COALESCE(detail_transaksis.harga_khusus, nearest_purchase.harga_jual) - nearest_purchase.harga_beli) * detail_transaksis.jumlah'));
        // Laba Bersih Bulan Ini
        
        $bulan = $this->bulanFilter ?? Carbon::now()->month; 
        $tahun = $this->tahunFilter ?? Carbon::now()->year; 
        $this->labaBersihBulanIni = DB::table('detail_transaksis')
            ->join('produks', 'produks.id', '=', 'detail_transaksis.produk_id')
            ->leftJoinSub(
                DB::table('detail_pembelians as dp')
                    ->select('dp.produk_id', 'dp.harga_beli', 'dp.harga_jual', 'dp.created_at')
                    ->join('detail_transaksis as dt', 'dt.produk_id', '=', 'dp.produk_id')
                    ->whereRaw('dp.created_at <= dt.created_at')
                    ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, dt.created_at, dp.created_at)) ASC')
                    ->limit(1),
                'nearest_purchase',
                'nearest_purchase.produk_id',
                '=',
                'detail_transaksis.produk_id'
            )
            ->whereMonth('detail_transaksis.created_at', $bulan)
            ->whereYear('detail_transaksis.created_at', $tahun)
            ->when($this->tokoFilter, fn($query) => $query->where('produks.toko_id', $this->tokoFilter))
            ->sum(DB::raw('(COALESCE(detail_transaksis.harga_khusus, nearest_purchase.harga_jual) - nearest_purchase.harga_beli) * detail_transaksis.jumlah'));

        // Produk Terlaris
        $this->peringkatProduk = DB::table('detail_transaksis')
            ->join('produks', 'produks.id', '=', 'detail_transaksis.produk_id')
            ->select(
                'produks.nama',
                DB::raw('SUM(detail_transaksis.jumlah) as jumlah_terjual'),
                DB::raw('SUM(detail_transaksis.jumlah * detail_transaksis.harga_khusus) as total_penjualan')
            )
            ->whereBetween('detail_transaksis.created_at', [$this->startDate, $this->endDate])
            ->when($this->tokoFilter, fn($query) => $query->where('produks.toko_id', $this->tokoFilter))
            ->groupBy('produks.nama')
            ->orderByDesc('jumlah_terjual')
            ->limit(20)
            ->get();
    }

    public function render()
    {
        return view('livewire.home-page', [
            'tokos' => Toko::all(), // Ambil semua toko untuk dropdown filter
        ]);
    }
}
