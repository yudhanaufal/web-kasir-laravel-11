<?php

namespace App\Livewire;

use App\Models\Toko;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class ManajemenToko extends Component
{
    public $tokos;
    public $nama;
    public $lokasi;
    public $no_hp;
    public $tokoId;
    public $isEditing = false;

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola'])) {
            abort(403);
        }

        $this->loadToko();
    }

    public function loadToko()
    {
        $this->tokos = Toko::all();
    }

    public function resetInputFields()
    {
        $this->nama = '';
        $this->lokasi = '';
        $this->no_hp = '';
        $this->tokoId = null;
        $this->isEditing = false;
    }

    public function simpan()
    {
        $this->validate([
            'nama' => 'required|unique:tokos,nama',
            'lokasi' => 'nullable|string',
            'no_hp' => 'nullable|string',
        ]);

        Toko::create([
            'nama' => $this->nama,
            'lokasi' => $this->lokasi,
            'no_hp' => $this->no_hp,
        ]);

        session()->flash('message', 'Toko berhasil ditambahkan.');
        $this->resetInputFields();
        $this->loadToko();
    }

    public function edit($id)
    {
        $toko = Toko::findOrFail($id);
        $this->tokoId = $toko->id;
        $this->nama = $toko->nama;
        $this->lokasi = $toko->lokasi;
        $this->no_hp = $toko->no_hp;
        $this->isEditing = true;
    }

    public function perbarui()
    {
        $this->validate([
            'nama' => 'required|unique:tokos,nama,' . $this->tokoId,
            'lokasi' => 'nullable|string',
            'no_hp' => 'nullable|string',
        ]);

        $toko = Toko::findOrFail($this->tokoId);
        $toko->update([
            'nama' => $this->nama,
            'lokasi' => $this->lokasi,
            'no_hp' => $this->no_hp,
        ]);

        session()->flash('message', 'Toko berhasil diperbarui.');
        $this->resetInputFields();
        $this->loadToko();
    }

    public function hapus($id)
    {
        Toko::findOrFail($id)->delete();
        session()->flash('message', 'Toko berhasil dihapus.');
        $this->loadToko();
    }
    public function bukaLaci()
    {
        try {
            // Ganti "POS-58" dengan nama printer yang sesuai
            $connector = new WindowsPrintConnector("POS-58");
            $printer = new Printer($connector);

            // Kirim sinyal untuk membuka laci
            $printer->pulse(); // Perintah untuk membuka laci

            // Tutup koneksi dengan printer
            $printer->close();

            session()->flash('message', 'Laci berhasil dibuka.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal membuka laci: ' . $e->getMessage());
        }
    }


    public function render()
    {
        return view('livewire.manajemen-toko');
    }
}
