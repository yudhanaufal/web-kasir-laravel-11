<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pembelian;
use App\Models\Toko;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LaporanPembelian extends Component
{
    public $laporanPembelian;
    public $selectedPembelian = null;
    public $startDate;
    public $endDate;
    public $tokoFilter = null; 

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola','kasir'])) {
            abort(403);
        }
        
        $this->getFilteredPembelian();
    }

    public function filterLaporan()
    {
        $this->getFilteredPembelian();
    }

    public function getFilteredPembelian()
    {
        $query = Pembelian::with(['DetailPembelian.produk', 'supplier']);

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay()
            ]);
        }

        if ($this->tokoFilter) {
            $query->where('toko_id', $this->tokoFilter);
        }

        $this->laporanPembelian = $query->get();
    }

    public function selectPembelian($pembelianId)
    {
        $this->selectedPembelian = Pembelian::with('DetailPembelian.produk', 'supplier')->find($pembelianId);
    }

    public function render()
    {
        return view('livewire.laporan-pembelian', [
            'laporanPembelian' => $this->laporanPembelian,
            'tokos' => Toko::all(), // Ambil semua data toko untuk dropdown filter
        ]);
    }
}
