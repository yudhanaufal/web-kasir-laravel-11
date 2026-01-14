<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\member as ModelMember;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\Produk as ImportProduk;
use App\Models\Toko;
use Illuminate\Support\Facades\Auth;
class Member extends Component
{
    use WithFileUploads;
    public $pilihanMenu = 'lihat';
    public $nama;
    public $kode;
    public $no_hp;
    public $alamat, $kategori = 'end-user';
    public $memberTerpilih;
    public $fileExcel;
    public $toko_id;
    public $filterToko = '';
    public $sortDirection = 'asc';


    public function mount(){
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola','kasir'])) {
            abort(403);
        }
        
    }

    public function imporExcel()
    {
        Excel::import(new ImportProduk, $this->fileExcel);
        $this->reset;
    }

    public function pilihEdit($id)
    {
        $this->memberTerpilih = ModelMember::findOrFail($id);

        $this->nama = $this->memberTerpilih->nama;
        $this->kode = $this->memberTerpilih->kode;
        $this->no_hp = $this->memberTerpilih->no_hp;
        $this->alamat = $this->memberTerpilih->alamat;
        $this->kategori = $this->memberTerpilih->kategori;
        $this->toko_id = $this->memberTerpilih->toko_id; // Set toko_id dari database

        $this->pilihanMenu = 'edit';
    }

    public function simpanEdit()
    {
        $validatedData = $this->validate([
            'nama' => 'required',
            'kode' => 'required|unique:members,kode,' . $this->memberTerpilih->id,
            'no_hp' => 'required',
            'alamat' => 'required',
            'kategori' => 'required|in:end-user,pedagang',
            'toko_id' => 'required|exists:tokos,id', // Validasi toko_id
        ]);

        $simpan = $this->memberTerpilih;
        $simpan->nama = $this->nama;
        $simpan->kode = $this->kode;
        $simpan->no_hp = $this->no_hp;
        $simpan->alamat = $this->alamat;
        $simpan->kategori = $this->kategori;
        $simpan->toko_id = $this->toko_id; // Simpan toko_id
        $simpan->save();

        $this->reset(['nama', 'kode', 'no_hp', 'alamat', 'kategori', 'toko_id']);
        $this->pilihanMenu = 'lihat';
    }
    public function pilihHapus($id)
    {
        $this->memberTerpilih = ModelMember::findOrFail($id);
        $this->pilihanMenu = 'hapus';
    }
    public function hapus()
    {
        $this->memberTerpilih->delete();
        $this->reset();
    }

    public function batal()
    {
        $this->reset();
    }
    public function updatedno_hp($value)
    {
        $this->no_hp = $this->$value;
    }



    public function simpan()
    {
        $validatedData = $this->validate([
            'nama' => 'required',
            'kode' => 'required|unique:members,kode',
            'no_hp' => 'required',
            'alamat' => 'required',
            'kategori' => 'required|in:end-user,pedagang',
            'toko_id' => 'required|exists:tokos,id', // Validasi toko_id
        ]);

        $simpan = new ModelMember();
        $simpan->nama = $this->nama;
        $simpan->kode = $this->kode;
        $simpan->no_hp = $this->no_hp;
        $simpan->alamat = $this->alamat;
        $simpan->kategori = $this->kategori;
        $simpan->toko_id = $this->toko_id; // Simpan toko_id
        $simpan->save();

        $this->reset(['nama', 'kode', 'no_hp', 'alamat', 'kategori', 'toko_id']);
        $this->pilihanMenu = 'lihat';
    }


    public function pilihMenu($menu)
    {
        $this->pilihanMenu = $menu;
    }


    public function render()
    {
        $membersQuery = ModelMember::query();

        if ($this->filterToko) {
            $membersQuery->where('toko_id', $this->filterToko);
        }

        return view('livewire.member', [
            'semuaMember' => $membersQuery->get(),
            'tokos' => Toko::all(), // Kirim data toko untuk filter
        ]);
    }
}
