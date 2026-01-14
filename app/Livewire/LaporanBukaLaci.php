<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\BukaLaci;

class LaporanBukaLaci extends Component
{
    use WithPagination;

    public $searchTerm = '';
    public $tokoFilter = '';
    public $allTokos;

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->allTokos = \App\Models\Toko::all(); // Ambil semua toko untuk filter
    }

    public function updatedSearchTerm()
    {
        // Reset pagination saat pencarian berubah
        $this->resetPage();
    }

    public function updatedTokoFilter()
    {
        // Reset pagination saat filter toko berubah
        $this->resetPage();
    }

    public function render()
    {
        $logs = BukaLaci::with(['user', 'toko'])
            ->when($this->tokoFilter, function ($query) {
                $query->where('toko_id', $this->tokoFilter);
            })
            ->when($this->searchTerm, function ($query) {
                $query->whereHas('user', function ($query) {
                    $query->where('name', 'like', '%' . $this->searchTerm . '%');
                });
            })
            ->orderBy('waktu_buka', 'desc')
            ->paginate(10);

        return view('livewire.laporan-buka-laci', [
            'logs' => $logs,
            'allTokos' => $this->allTokos,
        ]);
    }
}
