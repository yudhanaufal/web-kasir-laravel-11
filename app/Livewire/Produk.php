<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Produk as ModelProduk;
use App\Models\Toko;
use App\Models\Brand;
use Livewire\WithPagination;
use App\Models\DetailPembelian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Produk extends Component
{
    use WithPagination;

    public $pilihanMenu = 'lihat';
    public $brand_id, $toko_id, $nama, $kode,$karton, $harga_jual, $harga_beli,$massa;
    public $produkTerpilih, $search = '';
    public $produkDetail = [], $pembelianDetail = [];
    protected $paginationTheme = 'bootstrap';
    public $sortBy = 'asc';
    public $tokos;
    public $filterToko = '';

    public function mount()
    {
        if (!in_array(Auth::user()->peran, ['admin', 'pengelola'])) {
            abort(403);
        }
        
        $this->tokos = Toko::all(); // Load data toko untuk filter
    }

    public function pilihMenu($menu)
    {
        $this->pilihanMenu = $menu;
    }

    public function getActiveHargaBeli($produkId)
    {
        $detailPembelian = DetailPembelian::where('produk_id', $produkId)
            ->orderBy('created_at', 'desc')
            ->first();

        return $detailPembelian ? $detailPembelian->harga_beli : null;
    }

    public function getActiveHargaJual($produkId)
    {
        $detailPembelian = DetailPembelian::where('produk_id', $produkId)
            ->orderBy('created_at', 'desc')
            ->first();

        return $detailPembelian ? $detailPembelian->harga_jual : null;
    }

    public function pilihDetail($id)
    {
        $this->produkTerpilih = ModelProduk::findOrFail($id);
        $this->harga_beli = $this->getActiveHargaBeli($id);
        $this->harga_jual = $this->getActiveHargaJual($id);

        // Ambil detail produk dengan harga jual dari detail_pembelians, bukan dari tabel produks
        $this->produkDetail = DB::table('detail_transaksis')
            ->join('transaksis', 'detail_transaksis.transaksi_id', '=', 'transaksis.id')
            ->leftJoin('members', 'detail_transaksis.kode_member', '=', 'members.kode')
            ->join('produks', 'detail_transaksis.produk_id', '=', 'produks.id')
            ->join('detail_pembelians', 'produks.id', '=', 'detail_pembelians.produk_id')
            ->select(
                DB::raw('COALESCE(members.nama, "pelanggan umum") as customer_name'),
                'detail_transaksis.jumlah',
                'transaksis.created_at',
                'detail_pembelians.harga_jual', // Menggunakan harga_jual dari detail_pembelians
                DB::raw('detail_transaksis.jumlah * detail_pembelians.harga_jual as total_penjualan')
            )
            ->where('detail_transaksis.produk_id', $id)
            ->get();

        $this->pembelianDetail = DB::table('detail_pembelians')
            ->join('pembelians', 'detail_pembelians.pembelian_id', '=', 'pembelians.id')
            ->join('produks', 'detail_pembelians.produk_id', '=', 'produks.id')
            ->select(
                'pembelians.supplier_id',
                'detail_pembelians.stok',
                'pembelians.created_at',
                'detail_pembelians.harga_beli',
                DB::raw('detail_pembelians.stok * detail_pembelians.harga_beli as total')
            )
            ->where('detail_pembelians.produk_id', $id)
            ->get();

        $this->pilihanMenu = 'detail';
    }
    public function simpan()
    {
        $validatedData = $this->validate([
            'nama' => 'required',
            'kode' => 'required',
            'brand_id' => 'required',
            'toko_id' => 'required',
            'karton' => 'required',
            'massa' => 'required',
        ]);
    

        $brand = Brand::find($this->brand_id);
        $fullName = $brand->name . ' ' . $this->nama.' '.$this->massa.'gr';

        $simpan = new ModelProduk();
        $simpan->brand_id = $this->brand_id;
        $simpan->toko_id = $this->toko_id;
        $simpan->nama = $fullName;
        $simpan->kode = $this->kode;
        $simpan->karton= $this->karton;
        $simpan->massa= $this->massa;
        $simpan->save();

        $this->reset(['brand_id', 'toko_id', 'nama', 'kode','karton','massa']);
        $this->pilihanMenu = 'lihat';
    }

    public function pilihEdit($id)
    {
        $this->produkTerpilih = ModelProduk::findOrFail($id);
        $this->nama = $this->produkTerpilih->nama;
        $this->kode = $this->produkTerpilih->kode;
        $this->brand_id = $this->produkTerpilih->brand_id;
        $this->toko_id = $this->produkTerpilih->toko_id;
        $this->karton = $this->produkTerpilih->karton;
        $this->massa = $this->produkTerpilih->massa;
        $this->pilihanMenu = 'edit';
    }

    public function simpanEdit()
{
    if (!$this->produkTerpilih) {
        session()->flash('error', 'Produk tidak ditemukan.');
        return;
    }

    $validatedData = $this->validate([
        'nama' => 'required',
        'kode' => 'required',
        'brand_id' => 'required',
        'toko_id' => 'required',
        'karton' => 'required',
        'massa' => 'required',
    ]);

    $simpan = $this->produkTerpilih;
    $simpan->nama = $this->nama;
    $simpan->kode = $this->kode;
    $simpan->brand_id = $this->brand_id;
    $simpan->toko_id = $this->toko_id;
    $simpan->karton = $this->karton;
    $simpan->massa = $this->massa;
    $simpan->save();

    // Reset input
    $this->reset(['nama', 'kode', 'brand_id', 'toko_id', 'karton', 'massa']);

    // Beralih ke menu lihat
    $this->pilihanMenu = 'lihat';

    // Beri notifikasi keberhasilan
    session()->flash('success', 'Produk berhasil diperbarui.');
}


    public function pilihHapus($id)
    {
        $this->produkTerpilih = ModelProduk::findOrFail($id);
        $this->pilihanMenu = 'hapus';
    }

    public function hapus()
    {
        if ($this->produkTerpilih) {
            $this->produkTerpilih->delete();
            session()->flash('message', 'Produk berhasil dihapus.');
            $this->produkTerpilih = null;
            $this->pilihanMenu = 'lihat';
        }
    }

    public function sortByStok($order)
    {
        $this->sortBy = $order;
    }

    public function render()
    {
        $searchTerm = '%' . $this->search . '%';

        $produkQuery = ModelProduk::with('brand', 'toko')
            ->withSum('DetailPembelians', 'stok')
            ->when($this->filterToko, function ($query) {
                $query->where('toko_id', $this->filterToko);
            })
            ->where(function ($query) use ($searchTerm) {
                $query->where('nama', 'like', $searchTerm)
                    ->orWhere('kode', 'like', $searchTerm);
            })
            ->orderBy('detail_pembelians_sum_stok', $this->sortBy)
            ->paginate(10);

        return view('livewire.produk', [
            'semuaProduk' => $produkQuery,
            'produkDetail' => $this->produkDetail,
            'pembelianDetail' => $this->pembelianDetail,
            'brands' => Brand::all(),
            'tokos' => $this->tokos,
        ]);
    }
}
