<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Supplier;
use App\Models\Pembelian;
use Illuminate\Support\Facades\Auth;

class SupplierForm extends Component
{
    public $nama, $alamat, $no_telp, $supplierId, $setor, $hutangId, $sisaHutang;

    protected $rules = [
        'nama' => 'required|string|max:255',
        'alamat' => 'required|string|max:255',
        'no_telp' => 'required|string|max:15',
    ];

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola'])) {
            abort(403);
        }
        
        $this->sisaHutang = 0;
    }

    public function pilihSupplier($id)
    {
        $this->supplierId = $id;
        $supplier = Supplier::find($id);

        if ($supplier) {
            $this->sisaHutang = $supplier->totalHutang();
          // Debugging: cek data pembelian terkait
        } else {
            $this->sisaHutang = 0;
        }
    }



    public function simpan()
    {
        $this->validate();

        if ($this->supplierId) {
            $supplier = Supplier::find($this->supplierId);
            $supplier->update([
                'nama' => $this->nama,
                'alamat' => $this->alamat,
                'no_telp' => $this->no_telp,
            ]);
            session()->flash('success', 'Supplier berhasil diperbarui.');
        } else {
            Supplier::create([
                'nama' => $this->nama,
                'alamat' => $this->alamat,
                'no_telp' => $this->no_telp,
            ]);
            session()->flash('success', 'Supplier berhasil ditambahkan.');
        }

        $this->reset();
    }

    public function edit($id)
    {
        $supplier = Supplier::find($id);
        if ($supplier) {
            $this->supplierId = $supplier->id;
            $this->nama = $supplier->nama;
            $this->alamat = $supplier->alamat;
            $this->no_telp = $supplier->no_telp;
        }
    }

    public function delete($id)
    {
        $supplier = Supplier::find($id);
        if ($supplier) {
            $supplier->delete();
            session()->flash('success', 'Supplier berhasil dihapus.');
        }
    }

    public function setorHutang()
    {
        if ($this->supplierId && $this->setor > 0) {
            $supplier = Supplier::find($this->supplierId);
            if ($supplier) {
                $hutangTersisa = $supplier->totalHutang();
               
                if ($hutangTersisa > 0) {
                    $pembelian = $supplier->pembelian()->orderBy('created_at')->first();
                    if ($pembelian) {
                        $pembelian->setor += $this->setor;
                        $pembelian->hutang = max($pembelian->hutang - $this->setor, 0);
                        $pembelian->save();

                        session()->flash('message', 'Setoran berhasil ditambahkan.');
                    }
                }
            }

            $this->setor = 0;
            $this->sisaHutang = $supplier->totalHutang();
        }
    }


    public function render()
    {
        return view('livewire.supplier-form', [
            'suppliers' => Supplier::all(),
            'hutangList' => Pembelian::where('hutang', '>', 0)->get(),
            'sisaHutang' => $this->sisaHutang,
        ]);
    }
}
