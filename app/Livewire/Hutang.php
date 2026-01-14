<?php

namespace App\Livewire;


use Livewire\Component;
use App\Models\Pembelian;
use App\Models\Toko;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class Hutang extends Component
{
    public $hutangData = [];
    public $setor = 0;
    public $selectedSupplier = null; // Properti untuk menyimpan supplier yang dipilih
    public $selectedToko = null; // Properti untuk menyimpan toko yang dipilih

    public function loadHutang()
    {
        // Ambil semua hutang yang belum lunas
        $query = Pembelian::with(['supplier', 'toko'])
            ->where('hutang', '>', 0)
            ->orderBy('created_at', 'asc'); // FIFO

        // Filter berdasarkan toko yang dipilih
        if ($this->selectedToko) {
            $query->where('toko_id', $this->selectedToko);
        }

        // Filter berdasarkan supplier yang dipilih
        if ($this->selectedSupplier) {
            $query->where('supplier_id', $this->selectedSupplier);
        }

        $this->hutangData = $query->get();
    }

    public function setorHutang()
    {
        if ($this->setor <= 0) {
            session()->flash('error', 'Nominal setor harus lebih besar dari 0.');
            return;
        }

        DB::beginTransaction();

        try {
            $setor = $this->setor;

            // Ambil semua pembelian hutang berdasarkan FIFO
            $query = Pembelian::where('hutang', '>', 0)
                ->orderBy('created_at', 'asc'); // FIFO

            // Filter berdasarkan toko yang dipilih
            if ($this->selectedToko) {
                $query->where('toko_id', $this->selectedToko);
            }

            // Filter berdasarkan supplier yang dipilih
            if ($this->selectedSupplier) {
                $query->where('supplier_id', $this->selectedSupplier);
            }

            $hutangs = $query->get();

            foreach ($hutangs as $hutang) {
                if ($setor <= 0) break;

                // Jumlah yang dapat dibayar untuk pembelian ini
                $bayar = min($hutang->hutang, $setor);

                // Kurangi hutang
                $hutang->hutang -= $bayar;
                $hutang->setor += $bayar;
                $hutang->save();

                // Kurangi nominal setor
                $setor -= $bayar;
            }

            if ($setor > 0) {
                session()->flash('warning', 'Sebagian dana setor tidak terpakai.');
            }

            DB::commit();

            session()->flash('success', 'Hutang berhasil disetor.');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal menyetor hutang: ' . $e->getMessage());
        }

        $this->setor = 0;
        $this->loadHutang(); // Perbarui data hutang
    }

    public function render()
    {
        $tokos = Toko::all(); // Ambil semua toko
        $suppliers = Supplier::all(); // Ambil semua supplier
        return view('livewire.hutang', [
            'tokos' => $tokos,
            'suppliers' => $suppliers,
            'hutangData' => $this->hutangData,
        ]);
    }
}
