<?php

namespace App\Livewire;

use App\Models\DetailTransaksi;
use App\Models\Transaksi as ModelsTransaksi;
use Livewire\Component;
use App\Models\Produk;
use App\Models\Member;
use App\Models\DetailPembelian;
use Illuminate\Support\Facades\DB;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class Transaksi extends Component
{
    public $kode, $total, $kembalian, $totalSemuaBelanja = 0;
    public $bayar = 0;
    public $transaksiAktif = null;
    public $kode_member;
    public $nama_member;
    public $search = '';
    public $hasilPencarian = [];
    public $hargaKhusus = [];
    public $showHistory = false;
    public $history = [];
    public $printData = [];
    public $tokoIdKasir;

    public function mount()
    {
        $this->tokoIdKasir = Auth::user()->toko_id;
    }

    public function toggleHistory()
    {
        $this->showHistory = !$this->showHistory;

        if ($this->showHistory && !empty($this->kode_member)) {
            $this->history = DetailTransaksi::where('kode_member', $this->kode_member)
                ->with('produk')
                ->orderBy('created_at', 'desc')
                ->get()
                ->unique('produk_id')
                ->map(function ($detail) {
                    if (is_null($detail->harga_khusus)) {
                        $latestWithHargaKhusus = DetailTransaksi::where('produk_id', $detail->produk_id)
                            ->where('kode_member', $this->kode_member)
                            ->whereNotNull('harga_khusus')
                            ->orderBy('created_at', 'desc')
                            ->first();

                        $detail->harga_khusus = $latestWithHargaKhusus ? $latestWithHargaKhusus->harga_khusus : null;
                    }

                    return $detail;
                });
        }
    }


    public function ubahHargaKhusus($detailTransaksiId, $hargaBaru)
    {
        $detailTransaksi = DetailTransaksi::find($detailTransaksiId);
        if ($detailTransaksi && $this->transaksiAktif) {
            $detailTransaksi->harga_khusus = $hargaBaru;
            $detailTransaksi->save();
            $this->hitungTotalBelanja(); // Perbarui total belanja
        }
    }

    public function updatedSearch()
    {
        // Filter produk sesuai toko_id kasir yang login
        $this->hasilPencarian = Produk::where('toko_id', $this->tokoIdKasir)
            ->where(function ($query) {
                $query->where('nama', 'like', '%' . $this->search . '%')
                    ->orWhere('kode', 'like', '%' . $this->search . '%');
            })
            ->limit(10)
            ->get();
    }


    public function updatedKode()
    {
        $this->resetErrorBag();

        if (!empty($this->kode)) {
            $produk = Produk::where('kode', $this->kode)
                ->where('toko_id', $this->tokoIdKasir)
                ->first();

            if (!$produk) {
                session()->flash('error', 'Produk tidak ditemukan atau tidak tersedia di toko Anda.');
                return;
            }

            $hargaKhusus = null;

            if ($this->kode_member) {
                $hargaKhusus = DetailTransaksi::where('produk_id', $produk->id)
                    ->where('kode_member', $this->kode_member)
                    ->whereNotNull('harga_khusus')
                    ->orderBy('created_at', 'desc')
                    ->value('harga_khusus');
            }

            $hargaJual = $hargaKhusus ?? $this->getActiveHargaJual($produk->id);

            if (is_null($hargaJual)) {
                session()->flash('error', 'Harga jual tidak ditemukan untuk produk ini.');
                return;
            }

            $jumlahDiambil = $this->ambilJumlahProduk($produk->id, 1);
            if ($jumlahDiambil > 0) {
                DetailTransaksi::updateOrCreate(
                    [
                        'transaksi_id' => $this->transaksiAktif->id,
                        'produk_id' => $produk->id,
                    ],
                    [
                        'kode_produk' => $produk->kode,
                        'harga_jual' => $hargaJual,
                        'harga_khusus' => $hargaKhusus,
                        'kode_member' => $this->kode_member,
                        'jumlah' => DB::raw("COALESCE(jumlah, 0) + $jumlahDiambil"),
                        'toko_id' => $this->tokoIdKasir,
                    ]
                );

                $this->kode = '';
                $this->hitungTotalBelanja();
            } else {
                session()->flash('error', 'Stok tidak mencukupi.');
            }
        }
    }

    public function pilihProduk($produkId)
    {
        $produk = Produk::where('id', $produkId)
            ->where('toko_id', $this->tokoIdKasir)
            ->first();

        if (!$produk) {
            session()->flash('error', 'Produk tidak tersedia di toko Anda.');
            return;
        }

        $hargaKhusus = null;

        if ($this->kode_member) {
            $hargaKhusus = DetailTransaksi::where('produk_id', $produkId)
                ->where('kode_member', $this->kode_member)
                ->whereNotNull('harga_khusus')
                ->orderBy('created_at', 'desc')
                ->value('harga_khusus');
        }

        $hargaJual = $hargaKhusus ?? $this->getActiveHargaJual($produkId);

        if (is_null($hargaJual)) {
            session()->flash('error', 'Harga jual tidak ditemukan untuk produk ini.');
            return;
        }

        $jumlahDiambil = $this->ambilJumlahProduk($produkId, 1);
        if ($jumlahDiambil > 0) {
            DetailTransaksi::updateOrCreate(
                [
                    'transaksi_id' => $this->transaksiAktif->id,
                    'produk_id' => $produkId,
                ],
                [
                    'kode_produk' => $produk->kode,
                    'harga_jual' => $hargaJual,
                    'harga_khusus' => $hargaKhusus,
                    'kode_member' => $this->kode_member,
                    'jumlah' => DB::raw("COALESCE(jumlah, 0) + $jumlahDiambil"),
                    'toko_id' => $this->tokoIdKasir,
                ]
            );

            $this->reset('search');
            $this->hitungTotalBelanja();
        } else {
            session()->flash('error', 'Stok tidak mencukupi.');
        }
    }


    public function updatedKodeMember()
    {
        $this->nama_member = '';
        if (!empty($this->kode_member)) {
            // Cari member berdasarkan kode atau nomor telepon
            $member = member::where('kode', $this->kode_member)
                ->orWhere('no_hp', $this->kode_member)
                ->first();
            if ($member) {
                $this->nama_member = $member->nama;
                $this->loadHargaKhususForMember();
            } else {
                session()->flash('error', 'Member tidak ditemukan.');
                $this->nama_member = 'Member tidak ditemukan';
            }
        }
    }

    // Metode untuk memuat harga khusus untuk produk terkait member
    private function loadHargaKhususForMember()
    {
        $details = DetailTransaksi::where('kode_member', $this->kode_member)
            ->where('transaksi_id', $this->transaksiAktif->id)
            ->get();

        foreach ($details as $detail) {
            $this->hargaKhusus[$detail->produk_id] = $detail->harga_khusus;
        }
    }



    public function transaksiBaru()
    {
        $this->resetTransaksi();

        // Ambil transaksi terakhir berdasarkan toko_id untuk membuat nomor invoice baru
        $lastTransaction = ModelsTransaksi::where('toko_id', $this->tokoIdKasir)
            ->orderBy('id', 'desc')
            ->first();

        $newNumber = $lastTransaction ? (int) substr($lastTransaction->kode, -4) + 1 : 1;
        $newKode = 'INV/' . $this->tokoIdKasir . '/' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        $user = Auth::user();
        $this->transaksiAktif = new ModelsTransaksi();
        $this->transaksiAktif->kode = $newKode;
        $this->transaksiAktif->total = 0;
        $this->transaksiAktif->status = 'pending';
        $this->transaksiAktif->kasir = $user->name;
        $this->transaksiAktif->toko_id = $this->tokoIdKasir;



        if (!$this->transaksiAktif->save()) {
            session()->flash('error', 'Gagal menyimpan transaksi baru.');
        } else {
            session()->flash('success', 'Transaksi baru berhasil dibuat.');
        }
    }


    public function getActiveHargaBeli($produkId)
    {
        $detailPembelian = DB::table('detail_pembelians')
            ->where('produk_id', $produkId)
            ->where('stok', '>', 0)
            ->orderBy('created_at', 'asc')
            ->first();

        return $detailPembelian ? $detailPembelian->harga_beli : null;
    }


    public function getActiveHargaJual($produkId)
    {
        $detailPembelian = DetailPembelian::where('produk_id', $produkId)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$detailPembelian) {
            return null;
        }

        // Cek jika member terdeteksi dan memiliki harga khusus
        if (!is_null($this->kode_member)) {
            $detailTransaksi = DetailTransaksi::where('produk_id', $produkId)
                ->where('kode_member', $this->kode_member)
                ->orderBy('created_at', 'desc')
                ->whereNotNull('harga_khusus')
                ->first();

            if ($detailTransaksi) {
                return $detailTransaksi->harga_khusus; // Tampilkan harga khusus jika ada
            }
        }

        return $detailPembelian->harga_jual;
    }



    private function ambilJumlahProduk($produkId, $jumlahDibutuhkan)
    {
        $batches = DetailPembelian::where('produk_id', $produkId)
            ->where('toko_id', $this->tokoIdKasir)
            ->where('jumlah', '>', 0)
            ->orderBy('created_at', 'asc') // FIFO: Urutkan berdasarkan waktu masuk dari yang paling awal
            ->get();

        $jumlahDiambil = 0;

        foreach ($batches as $batch) {

            $jumlahMungkin = min($batch->jumlah, $jumlahDibutuhkan - $jumlahDiambil);

            if ($jumlahMungkin > 0) {
                // Kurangi stok dari batch ini
                $batch->jumlah -= $jumlahMungkin;
                $batch->save(); // Simpan perubahan stok ke database
                $jumlahDiambil += $jumlahMungkin;

                // Debug log untuk melihat batch mana yang diproses dan stok yang tersisa

            }

            // Hentikan loop jika jumlah yang dibutuhkan sudah terpenuhi
            if ($jumlahDiambil >= $jumlahDibutuhkan) {
                break;
            }
        }

        // Jika jumlah yang diambil kurang dari jumlah yang dibutuhkan, beri tahu pengguna
        if ($jumlahDiambil < $jumlahDibutuhkan) {
            session()->flash('error', 'Stok tidak mencukupi. Hanya tersedia ' . $jumlahDiambil . ' dari ' . $jumlahDibutuhkan);
        }

        return $jumlahDiambil;
    }


    public function ubahJumlah($detailTransaksiId, $jumlahBaru)
    {
        $detailTransaksi = DetailTransaksi::find($detailTransaksiId);
        if ($detailTransaksi && $this->transaksiAktif) {
            $produk = Produk::find($detailTransaksi->produk_id);
            if (!$produk) return;

            // Hitung perbedaan jumlah
            $jumlahLama = $detailTransaksi->jumlah;
            $perbedaanJumlah = $jumlahBaru - $jumlahLama;

            if ($perbedaanJumlah > 0) {
                // Ambil stok tambahan jika jumlah baru lebih besar
                $jumlahDiambil = $this->ambilJumlahProduk($produk->id, $perbedaanJumlah);
                if ($jumlahDiambil < $perbedaanJumlah) {
                    session()->flash('error', 'Stok tidak mencukupi untuk penambahan yang diminta.');
                    return;
                }
            } else if ($perbedaanJumlah < 0) {
                // Kembalikan stok jika jumlah baru lebih kecil
                $this->kembalikanStok($produk->id, abs($perbedaanJumlah));
            }

            // Perbarui jumlah di detail transaksi
            $detailTransaksi->jumlah = $jumlahBaru;
            $detailTransaksi->save();

            $this->hitungTotalBelanja();
        }
    }



    public function hapusProduk($id)
    {
        $detail = DetailTransaksi::find($id);
        if ($detail) {
            $this->kembalikanStok($detail->produk_id, $detail->jumlah);
            $detail->delete();
            $this->hitungTotalBelanja();
        }
    }

    private function kembalikanStok($produkId, $jumlah)
    {
        $batches = DetailPembelian::where('produk_id', $produkId)
            ->where('toko_id', $this->tokoIdKasir)
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($batches as $batch) {
            if ($jumlah > 0) {
                $jumlahDapatDikembalikan = min($batch->stok - $batch->jumlah, $jumlah);
                $batch->jumlah += $jumlahDapatDikembalikan;
                $batch->save();
                $jumlah -= $jumlahDapatDikembalikan;
            }

            if ($jumlah <= 0) {
                break;
            }
        }
    }


    public function transaksiSelesai()
    {
        if ($this->transaksiAktif && $this->totalSemuaBelanja > $this->bayar) {
            session()->flash('error', 'Pembayaran tidak cukup.');
            return;
        }

        if ($this->transaksiAktif) {
            // Perbarui total transaksi dan ubah status menjadi selesai
            $this->transaksiAktif->total = $this->totalSemuaBelanja;
            $this->transaksiAktif->status = 'selesai';

            // Pastikan kode_member terisi
           
            $this->transaksiAktif->save();

            $details = DetailTransaksi::where('transaksi_id', $this->transaksiAktif->id)->get();

            foreach ($details as $detail) {
                // Dapatkan harga beli dan harga jual aktif
                $hargaBeli = $this->getActiveHargaBeli($detail->produk_id);
                $hargaJual = $this->getActiveHargaJual($detail->produk_id);

                // Simpan harga beli dan harga jual di detail transaksi
                $detail->harga_beli = $hargaBeli;
                $detail->harga_jual = $hargaJual;

                if ($this->kode_member) {
                    // Simpan kode_member ke detail transaksi
                    $detail->kode_member = $this->kode_member;
                
                    $hargaKhusus = $detail->harga_khusus;
                    if (is_null($hargaKhusus)) {
                        $hargaKhusus = DetailTransaksi::where('produk_id', $detail->produk_id)
                            ->where('kode_member', $this->kode_member)
                            ->whereNotNull('harga_khusus')
                            ->orderBy('created_at', 'desc')
                            ->value('harga_khusus');
                    }
                
                    if ($hargaKhusus) {
                        $detail->harga_khusus = $hargaKhusus;
                    }
                }
                

                $detail->save();
            }

            $this->preparePrintData($this->transaksiAktif->id);

            $this->resetTransaksi();

            session()->flash('success', 'Transaksi berhasil diselesaikan.');
        }
    }


    public function preparePrintData($transaksiId)
    {
        $transaksi = ModelsTransaksi::with('detailTransaksi.produk')->findOrFail($transaksiId);

        // Pastikan kode_member tersedia dan ambil informasi member
        $member = null;
        if (!empty($this->kode_member)) {
            $member = member::where('kode', $this->kode_member)->first();
        }

        // Map details dengan format yang benar
        $details = $transaksi->detailTransaksi->map(function ($detail) {
            $harga = $detail->harga_khusus ?? $this->getActiveHargaJual($detail->produk_id);
            $subtotal = $detail->jumlah * $harga;

            return [
                'produk' => $detail->produk->nama, // Ambil nama produk saja
                'jumlah' => $detail->jumlah,
                'harga' => $harga,
                'subtotal' => $subtotal,
            ];
        });

        // Siapkan data untuk struk
        $this->printData = [
            'toko' => Auth::user()->toko,
            'transaksi' => $transaksi,
            'details' => $details,
            'total' => $transaksi->total,
            'bayar' => $this->bayar,
            'kembalian' => $this->bayar - $transaksi->total,
            'member' => $member ? $member->nama : 'Non-Member', // Tambahkan nama member atau Non-Member jika tidak ada
        ];

        // Redirect ke halaman cetak struk
        return redirect()->to('/print-struk/' . $transaksiId)
            ->with('printData', $this->printData); // Kirim data menggunakan session
    }


    public function batalTransaksi()
    {
        if ($this->transaksiAktif) {
            $details = DetailTransaksi::where('transaksi_id', $this->transaksiAktif->id)->get();
            foreach ($details as $detail) {
                $this->kembalikanStok($detail->produk_id, $detail->jumlah);
            }

            DetailTransaksi::where('transaksi_id', $this->transaksiAktif->id)->delete();
            $this->transaksiAktif->delete();

            session()->flash('info', 'Transaksi dibatalkan.');
            $this->resetTransaksi();
        }
    }

    public function hitungTotalBelanja()
    {
        $total = 0;
        if ($this->transaksiAktif) {
            $details = DetailTransaksi::where('transaksi_id', $this->transaksiAktif->id)->get();
            foreach ($details as $detail) {
                // Cek harga khusus di detail transaksi
                $harga = $detail->harga_khusus ?? $this->getActiveHargaJual($detail->produk_id);
                $total += $detail->jumlah * $harga;
            }
        }
        $this->totalSemuaBelanja = $total;
    }



    public function updatedBayar()
    {
        $bayarNumerik = (float) $this->bayar; // Konversi ke float untuk memastikan tipe data
        $totalNumerik = (float) $this->totalSemuaBelanja;

        $this->kembalian = $bayarNumerik - $totalNumerik;
    }

    public function centerText($text, $maxWidth = 32)
    {
        $textLength = strlen($text);
        $padding = ($maxWidth - $textLength) / 2;

        return str_repeat(' ', max(0, floor($padding))) . $text;
    }



    public function resetTransaksi()
    {
        // Jangan reset $tokoIdKasir agar tetap mempertahankan nilainya
        $this->reset(['transaksiAktif', 'kode_member', 'nama_member', 'totalSemuaBelanja', 'bayar', 'kembalian', 'search', 'showHistory', 'hasilPencarian']);
    }


    public function render()
    {
        return view('livewire.transaksi', [
            'semuaProduk' => $this->transaksiAktif ? DetailTransaksi::where('transaksi_id', $this->transaksiAktif->id)->get() : []
        ]);
    }
}
