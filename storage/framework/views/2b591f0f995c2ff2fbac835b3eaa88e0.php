<div>
    <div class="container">
        <div class="row mt-2">
            <div class="col-12">
                <!--[if BLOCK]><![endif]--><?php if(!$transaksiAktif): ?>
                    <button class="btn btn-primary" wire:click='transaksiBaru'>Transaksi Baru</button>
                <?php else: ?>
                    <button class="btn btn-danger" wire:click='batalTransaksi'>Batalkan Transaksi</button>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                <button class="btn btn-info" wire:loading>loading ....</button>
            </div>
        </div>

        <!--[if BLOCK]><![endif]--><?php if($transaksiAktif): ?>
        
            <div class="row mt-2">
                <div class="col-8">
                    <div class="card border-primary">
                        <div class="card-body">
                            <!--[if BLOCK]><![endif]--><?php if($transaksiAktif): ?>
                                <h4 class="card-title">No Invoice: <?php echo e($transaksiAktif->kode); ?></h4>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                           
                            <!--[if BLOCK]><![endif]--><?php if(session()->has('error')): ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo e(session('error')); ?>

                                </div>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            <input type="text" class="form-control" placeholder="Kode barang" wire:model.live='kode'>
                            <!-- Form Pencarian Produk -->
                            <input type="text" class="form-control" placeholder="Cari barang..."
                                wire:model.live='search'>

                            <!-- Menampilkan hasil pencarian -->
                            <!--[if BLOCK]><![endif]--><?php if($hasilPencarian): ?>
                                <ul class="list-group mt-2">
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $hasilPencarian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="list-group-item" wire:click="pilihProduk(<?php echo e($produk->id); ?>)">
                                            <?php echo e($produk->nama); ?> - Rp
                                            <?php echo e(number_format($this->getActiveHargaJual($produk->id), 0, ',', '.')); ?>

                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </ul>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                            <!-- Tabel Produk yang Dipilih -->
                            <table class="table table-bordered mt-2">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama barang</th>
                                        <th>Harga</th>
                                        <th>QTY</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $semuaProduk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($loop->iteration); ?></td>
                                            <td><?php echo e($produk->produk->nama); ?></td>
                                            <td>
                                                <!--[if BLOCK]><![endif]--><?php if($kode_member): ?>
                                                    <input type="number"
                                                        wire:change="ubahHargaKhusus(<?php echo e($produk->id); ?>, $event.target.value)"
                                                        wire:model.defer="hargaKhusus.<?php echo e($produk->id); ?>"
                                                        placeholder="Rp"
                                                        style="width: 70px; font-size: 12px; padding: 5px;"
                                                        value="<?php echo e($hargaKhusus[$produk->id] ?? ''); ?>">
                                                <?php else: ?>
                                                    Rp<?php echo e(number_format($produk->harga_khusus ?? $this->getActiveHargaJual($produk->produk_id), 0, ',', '.')); ?>

                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                            </td>
                                            <td>
                                                <input type="number" min="1"
                                                    wire:change="ubahJumlah(<?php echo e($produk->id); ?>, $event.target.value)"
                                                    wire:model value="<?php echo e($produk->jumlah); ?>"
                                                    style="width: 50px; font-size: 12px; padding: 5px;">
                                            </td>
                                            <td>Rp
                                                <?php echo e(number_format($produk->harga_khusus ?? $this->getActiveHargaJual($produk->produk_id) * $produk->jumlah, 0, ',', '.')); ?>

                                            </td>
                                            <td>
                                                <button class="btn btn-danger"
                                                    wire:click="hapusProduk(<?php echo e($produk->id); ?>)">Hapus</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </tbody>
                            </table>


                        </div>
                    </div>
                    <!--[if BLOCK]><![endif]--><?php if($kode_member): ?>
                    <button class="btn btn-secondary mt-2" wire:click="toggleHistory">History</button>

                    <!--[if BLOCK]><![endif]--><?php if($showHistory): ?>
                        <div class="mt-3">
                            <h4>Riwayat Pembelian</h4>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Produk</th>
                                        <th>Harga Khusus</th>
                                        <th>Jumlah</th>
                                        <th>Tanggal Transaksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($key + 1); ?></td>
                                            <td><?php echo e($detail->produk->nama); ?></td>
                                            <td>Rp<?php echo e(number_format($detail->harga_khusus ?? $detail->harga_jual, 0, ',', '.')); ?>

                                            </td>
                                            <td><?php echo e($detail->jumlah); ?></td>
                                            <td><?php echo e($detail->created_at->format('d M Y')); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>
                <div class="col-4">
                    <div>
                       
                    </div>

                    <div class="card border-info">
                        <div class="card-body">
                            <h4 class="card-title">Kode Member</h4>
                            <input type="text" class="form-control" wire:model.live="kode_member">
                            <h5>Nama Member: <?php echo e($nama_member); ?></h5>
                            <hr>

                            <h4>Total Belanja</h4>
                            <input type="text" class="form-control"
                                value="Rp <?php echo e(number_format($totalSemuaBelanja, 0, ',', '.')); ?>" disabled>

                            <h4>Bayar</h4>
                            <input type="number" class="form-control" wire:model.live="bayar">

                            <h4>Kembalian</h4>
                            <input type="text" class="form-control"
                                value="Rp <?php echo e(number_format($kembalian, 0, ',', '.')); ?>" disabled> <br>

                            <!--[if BLOCK]><![endif]--><?php if($bayar < $totalSemuaBelanja): ?>
                                <div class="alert alert-danger" role="alert">
                                    Pembayaran kurang!
                                </div>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                            <button type="button" class="btn btn-primary" wire:click="transaksiSelesai"
                                wire:loading.attr="disabled" <?php if($bayar < $totalSemuaBelanja): ?> disabled <?php endif; ?>>
                                Transaksi selesai
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/transaksi.blade.php ENDPATH**/ ?>