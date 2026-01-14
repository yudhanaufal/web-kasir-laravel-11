<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pengeluaran as modelPengeluaran;
use App\Models\Toko;
use Illuminate\Support\Facades\Auth;

class Pengeluaran extends Component
{
    public $jenis_pengeluaran;
    public $harga;
    public $tanggal;
    public $toko_id; // Tambahkan properti toko_id
    public $totalPengeluaran;
    public $pengeluarans = [];
    public $pengeluaranTerpilih;
    public $semuaToko = []; // Tambahkan variabel untuk menyimpan data toko
    public $filterTokoId;
    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola'])) {
            abort(403);
        }
        
        $this->semuaToko = Toko::all(); // Ambil semua data toko untuk dropdown
        $this->pengeluarans = modelPengeluaran::orderBy('tanggal')->get();
        $this->hitungTotalPengeluaran();
    }

    public function updatedFilterTokoId()
    {
        // Filter pengeluaran berdasarkan toko yang dipilih
        if ($this->filterTokoId) {
            $this->pengeluarans = modelPengeluaran::where('toko_id', $this->filterTokoId)
                ->orderBy('tanggal')
                ->get();
        } else {
            // Jika tidak ada filter toko, ambil semua data
            $this->pengeluarans = modelPengeluaran::orderBy('tanggal')->get();
        }
        $this->hitungTotalPengeluaran();
    }
    public function hitungTotalPengeluaran()
    {
        $this->totalPengeluaran = $this->filterTokoId
            ? modelPengeluaran::where('toko_id', $this->filterTokoId)->sum('harga')
            : modelPengeluaran::sum('harga');
    }

    public function tambahPengeluaran()
    {
        $this->validate([
            'jenis_pengeluaran' => 'required|string',
            'harga' => 'required|numeric',
            'tanggal' => 'required|date',
            'toko_id' => 'required|exists:tokos,id', // Validasi toko_id
        ]);

        modelPengeluaran::create([
            'jenis_pengeluaran' => $this->jenis_pengeluaran,
            'harga' => $this->harga,
            'tanggal' => $this->tanggal,
            'toko_id' => $this->toko_id, // Simpan toko_id
        ]);

        $this->reset(['jenis_pengeluaran', 'harga', 'tanggal', 'toko_id']);
        $this->hitungTotalPengeluaran();
        $this->pengeluarans = modelPengeluaran::orderBy('tanggal')->get();
        $this->updatedFilterTokoId(); 
    }

    public function pilihEdit($id)
    {
        $this->pengeluaranTerpilih = modelPengeluaran::findOrFail($id);

        $this->jenis_pengeluaran = $this->pengeluaranTerpilih->jenis_pengeluaran;
        $this->harga = $this->pengeluaranTerpilih->harga;
        $this->tanggal = $this->pengeluaranTerpilih->tanggal;
        $this->toko_id = $this->pengeluaranTerpilih->toko_id;
    }

    public function simpanEdit()
    {
        $this->validate([
            'jenis_pengeluaran' => 'required|string',
            'harga' => 'required|numeric',
            'tanggal' => 'required|date',
            'toko_id' => 'required|exists:tokos,id', // Validasi toko_id
        ]);

        $this->pengeluaranTerpilih->update([
            'jenis_pengeluaran' => $this->jenis_pengeluaran,
            'harga' => $this->harga,
            'tanggal' => $this->tanggal,
            'toko_id' => $this->toko_id,
        ]);

        $this->reset(['jenis_pengeluaran', 'harga', 'tanggal', 'toko_id', 'pengeluaranTerpilih']);
        $this->hitungTotalPengeluaran();
        $this->pengeluarans = modelPengeluaran::orderBy('tanggal')->get();
    }

    public function pilihHapus($id)
    {
        $this->pengeluaranTerpilih = modelPengeluaran::findOrFail($id);
    }

    public function hapus()
    {
        if ($this->pengeluaranTerpilih) {
            $this->pengeluaranTerpilih->delete();
            $this->reset(['pengeluaranTerpilih']);
            $this->hitungTotalPengeluaran();
            $this->pengeluarans = modelPengeluaran::orderBy('tanggal')->get();
        }
    }

    public function batal()
    {
        $this->reset(['jenis_pengeluaran', 'harga', 'tanggal', 'toko_id', 'pengeluaranTerpilih']);
    }

    public function render()
    {
        return view('livewire.pengeluaran', [
            'semuaToko' => $this->semuaToko,
        ]);
    }
}
