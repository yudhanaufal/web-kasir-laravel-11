<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\DetailTransaksi;
use Illuminate\Support\Carbon;
use App\Models\DetailPembelian;
use App\Models\Produk;
use App\Models\Toko;
use Illuminate\Support\Facades\Auth;
use App\Models\BukaLaci;

class DaysOfInventory extends Component
{
    public $produkData = [];
    public $startDate;
    public $endDate;
    public $tokoId;
    public $allTokos;
    public $searchTerm = '';
    public $password;
    public $errorMessage = '';
    public $sortColumn = 'nama';
    public $sortDirection = 'asc';

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola', 'kasir'])) {
            abort(403);
        }

        $this->allTokos = Toko::all();
        $this->startDate = Carbon::now()->subWeek()->toDateString();
        $this->endDate = Carbon::now()->toDateString();
        $this->tokoId = Auth::user()->toko_id;
        $this->hitungDOI();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, [
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
        ]);
    }

    public function sortBy($column)
    {
        $this->sortDirection = $this->sortColumn === $column && $this->sortDirection === 'asc' ? 'desc' : 'asc';
        $this->sortColumn = $column;
        $this->hitungDOI();
    }

    public function searchProduct()
    {
        $this->produkData = [];
        $this->hitungDOI();
    }

    public function resetFilters()
    {
        $this->startDate = Carbon::now()->subWeek()->toDateString();
        $this->endDate = Carbon::now()->toDateString();
        $this->searchTerm = '';
        $this->hitungDOI();
    }

    public function hitungDOI()
    {
        $produkList = Produk::when($this->tokoId, function ($query) {
            $query->where('toko_id', $this->tokoId);
        })
            ->when($this->searchTerm, function ($query) {
                $query->where('nama', 'like', '%' . $this->searchTerm . '%');
            })
            ->get();

        $startDate = Carbon::parse($this->startDate);
        $endDate = Carbon::parse($this->endDate);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        $data = [];
        foreach ($produkList as $produk) {
            $totalStok = DetailPembelian::where('produk_id', $produk->id)
                ->where('toko_id', $this->tokoId)
                ->sum('jumlah');

            $totalPenjualan = DetailTransaksi::where('produk_id', $produk->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('jumlah');

            $rataRataPenjualanHarian = $totalDays > 0 ? ($totalPenjualan / $totalDays) : 0;
            $rataRataPenjualanMingguan = $rataRataPenjualanHarian * 7;
            $kebutuhanTambahan = $totalStok < $rataRataPenjualanMingguan ? $rataRataPenjualanMingguan - $totalStok : 0;

            $data[] = [
                'nama' => $produk->nama,
                'totalStok' => $totalStok,
                'penjualanTotal' => $totalPenjualan,
                'rataRataPenjualanHarian' => $rataRataPenjualanHarian,
                'rataRataPenjualanMingguan' => $rataRataPenjualanMingguan,
                'kebutuhanTambahan' => $kebutuhanTambahan,
            ];
        }

        $this->produkData = collect($data)->sortBy([
            [$this->sortColumn, $this->sortDirection],
        ])->values()->toArray();
    }

    public function bukaLaci()
    {
        $this->validate([
            'password' => 'required|string',
        ]);

        if (!Auth::attempt(['email' => Auth::user()->email, 'password' => $this->password])) {
            $this->errorMessage = 'Password salah.';
            return;
        }

        BukaLaci::create([
            'user_id' => Auth::id(),
            'toko_id' => Auth::user()->toko_id,
            'waktu_buka' => now(),
        ]);

        return redirect()->route('open.cash.drawer');
    }
    public function filterData()
    {
        $this->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
        ]);
    
        if (Auth::user()->peran === 'admin' && $this->tokoId) {
            $this->produkData = [];
        }
    
        $this->hitungDOI();
    }
    

    public function render()
    {
        return view('livewire.days-of-inventory', [
            'produkData' => $this->produkData,
            'allTokos' => $this->allTokos,
        ]);
    }
}
