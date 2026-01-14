<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;

class BrandForm extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap'; // Untuk tampilan pagination dengan Bootstrap

    public $search = ''; // Properti untuk pencarian
    public $name; // Properti untuk input nama brand
    public $editMode = false; // Mode edit
    public $brandId; // ID brand untuk edit

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola'])) {
            abort(403);
        }
    }

    protected $rules = [
        'name' => 'required|string|max:255|unique:brands,name',
    ];

    public function updatingSearch()
    {
        $this->resetPage(); // Reset ke halaman pertama saat pencarian berubah
    }

    public function addBrand()
    {
        $this->validate();

        Brand::create([
            'name' => $this->name,
        ]);

        session()->flash('success', 'Brand berhasil ditambahkan.');
        $this->resetInput();
    }

    public function resetInput()
    {
        $this->name = '';
        $this->editMode = false;
        $this->brandId = null;
    }

    public function editBrand($id)
    {
        $brand = Brand::findOrFail($id);

        $this->brandId = $brand->id;
        $this->name = $brand->name;
        $this->editMode = true;
    }

    public function updateBrand()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $this->brandId,
        ]);

        $brand = Brand::findOrFail($this->brandId);
        $brand->update([
            'name' => $this->name,
        ]);

        session()->flash('success', 'Brand berhasil diperbarui.');
        $this->resetInput();
    }

    public function deleteBrand($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();

        session()->flash('success', 'Brand berhasil dihapus.');
    }

    public function render()
    {
        // Ambil data brand dengan pencarian
        $brands = Brand::where('name', 'like', '%' . $this->search . '%')
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('livewire.brand-form', [
            'brands' => $brands,
        ]);
    }
}
