<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User as ModelUser;
use App\Models\Toko;
use Illuminate\Support\Facades\Auth;

class User extends Component
{
    public $pilihanMenu = 'lihat';
    public $nama;
    public $email;
    public $password;
    public $peran;
    public $toko_id; // Ganti $toko dengan $toko_id
    public $penggunaTerpilih;
    public $tokos; // Untuk daftar toko yang ditampilkan di form

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['superadmin'])) {
            abort(403);
        }
        
        $this->tokos = Toko::all(); 
    }

    public function pilihMenu($menu)
    {
        $this->pilihanMenu = $menu;
    }
    
    public function pilihEdit($id)
    {
        $this->penggunaTerpilih = ModelUser::findOrFail($id);
        $this->nama = $this->penggunaTerpilih->name;
        $this->email = $this->penggunaTerpilih->email;
        $this->peran = $this->penggunaTerpilih->peran;
        $this->toko_id = $this->penggunaTerpilih->toko_id; // Pastikan mengambil `toko_id` langsung
        $this->pilihanMenu = 'edit';
    }

    public function simpanEdit()
    {
        $validatedData = $this->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email,' . $this->penggunaTerpilih->id,
            'peran' => 'required',
            'toko_id' => 'required'
        ], [
            'nama.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format harus email',
            'email.unique' => 'Email sudah terdaftar',
            'peran.required' => 'Peran harus dipilih',
            'toko_id.required' => 'Toko harus dipilih',
        ]);

        $simpan = $this->penggunaTerpilih;
        $simpan->name = $this->nama;
        $simpan->email = $this->email;
        if ($this->password) {
            $simpan->password = bcrypt($this->password);
        }
        $simpan->peran = $this->peran;
        $simpan->toko_id = $this->toko_id; // Simpan `toko_id`
        $simpan->save();

        $this->reset(['nama', 'email', 'password', 'peran', 'toko_id', 'penggunaTerpilih']);
        $this->pilihanMenu = 'lihat';
    }

    public function simpan()
    {
        $validatedData = $this->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'peran' => 'required',
            'toko_id' => 'required'
        ], [
            'nama.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format harus email',
            'email.unique' => 'Email sudah terdaftar',
            'peran.required' => 'Peran harus dipilih',
            'toko_id.required' => 'Toko harus dipilih',
            'password.required' => 'Password harus diisi'
        ]);

        $simpan = new ModelUser();
        $simpan->name = $this->nama;
        $simpan->email = $this->email;
        $simpan->password = bcrypt($this->password);
        $simpan->peran = $this->peran;
        $simpan->toko_id = $this->toko_id; // Simpan `toko_id`
        $simpan->save();

        $this->reset(['nama', 'email', 'password', 'peran', 'toko_id']);
        $this->pilihanMenu = 'lihat';
    }

    public function render()
    {
        return view('livewire.user')->with([
            'semuaPengguna' => ModelUser::with('toko')->get() // Pastikan relasi `toko` dimuat
        ]);
    }
}
