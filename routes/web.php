<?php


use Illuminate\Support\Facades\Route;
use App\Livewire\Beranda;
use App\Livewire\Laporan;
use App\Livewire\Member;
use App\Livewire\Produk;
use App\Livewire\Transaksi;
use App\Livewire\User;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Pengeluaran;
use App\Livewire\HomePage;
use App\Livewire\LaporanTransaksi;
use App\Livewire\LaporanPelanggan;
use App\Livewire\Pembelian;
use App\Livewire\LaporanPembelian;
use App\Livewire\NilaiStok;
use App\Livewire\EditPembelian;
use App\Livewire\EditTransaksi;
use App\Livewire\BrandForm;
use App\Livewire\DaysOfInventory;
use App\Livewire\ManajemenToko;
use App\Livewire\StokKasir;
use App\Livewire\SupplierForm;
use App\Exports\TransaksiExport;
use App\Livewire\Hutang;
use Maatwebsite\Excel\Facades\Excel;
use App\Livewire\LaporanBukaLaci;





 // Import Auth facade

Route::get('/', function () {
    return view('welcome');
});

// Gunakan Auth dengan benar
Auth::routes();

// Livewire components rute
Route::get('user', User::class)->middleware(['auth'])->name('user');
Route::get('home', Beranda::class)->middleware(['auth'])->name('home');
Route::get('laporan', Laporan::class)->middleware(['auth'])->name('laporan');
Route::get('produk', Produk::class)->middleware(['auth'])->name('produk');
Route::get('transaksi', Transaksi::class)->middleware(['auth'])->name('transaksi');
Route::get('member', Member::class)->middleware(['auth'])->name('member');
Route::get('/pengeluaran', Pengeluaran::class)->middleware(['auth'])->name('pengeluaran');
Route::get('/home', HomePage::class)->middleware(['auth'])->name('home');
Route::get('/laporan-transaksi', LaporanTransaksi::class)->middleware(['auth'])->name('laporan-transaksi');
Route::get('/laporan-pelanggan', LaporanPelanggan::class)->middleware(['auth'])->name('laporan-pelanggan');
Route::get('/laporan-pembelian', LaporanPembelian::class)->middleware(['auth'])->name('laporan-pembelian');
Route::get('/nilai-stok', NilaiStok::class)->middleware(['auth'])->name('nilai-stok');
Route::get('/pembelian', Pembelian::class)->middleware(['auth'])->name('pembelian');
Route::get('/edit-pembelian/{pembelianId}', EditPembelian::class)->middleware(['auth'])->name('edit.pembelian');
Route::get('/edit-transaksi/{transaksiId}', EditTransaksi::class)->middleware(['auth'])->name('edit.transaksi');
Route::get('/brand-form', BrandForm::class)->middleware(['auth'])->name('brand-form');
Route::get('/supplier-form', SupplierForm::class)->middleware(['auth'])->name('supplier-form');
Route::get('/days-of-inventory', DaysOfInventory::class)->middleware(['auth'])->name('days-of-inventory');
Route::get('/manajemen-toko', ManajemenToko::class)->middleware(['auth'])->name('manajemen-toko');
Route::get('/stok-kasir', StokKasir::class)->middleware(['auth'])->name('stok-kasir');
Route::get('/print-struk/{id}', function ($id) {
    $transaksi = App\Models\Transaksi::findOrFail($id);
    $details = $transaksi->detailTransaksi()->with('produk')->get();
    $toko = Auth::user()->toko; // Pastikan ada relasi toko di User
    $nama_member = $transaksi->kode_member ? App\Models\Member::where('kode', $transaksi->kode_member)->value('nama') : null;
    $totalSemuaBelanja = $transaksi->total;
    $bayar = $transaksi->bayar; // Pastikan kolom bayar ada
    $kembalian = $transaksi->bayar - $transaksi->total;

    return view('livewire.print-struk', compact('toko', 'transaksi', 'details', 'nama_member', 'totalSemuaBelanja', 'bayar', 'kembalian'));
})->name('print-struk');
Route::get('/laporan-transaksi/print', [LaporanTransaksi::class, 'printPreview'])->name('laporan-transaksi.print');
Route::get('/hutang', Hutang::class)->middleware(['auth'])->name('hutang');
Route::get('/open-cash-drawer', function () {
    return view('open-cash-drawer');
})->name('open.cash.drawer');


Route::get('/laporan-buka-laci', LaporanBukaLaci::class)->name('laporan-buka-laci');













