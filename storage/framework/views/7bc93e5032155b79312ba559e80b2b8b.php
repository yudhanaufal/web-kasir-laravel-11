<div>
    <h3>Edit Transaksi: <?php echo e($transaksi->kode); ?></h3>

    <!-- Input Kode Member (Jika Ada) -->
    <div class="form-group mb-3">
        <label for="kode_member">Kode Member</label>
        <input type="text" id="kode_member" class="form-control" wire:model.live="kode_member"
            placeholder="Masukkan kode member">
        <!--[if BLOCK]><![endif]--><?php if($nama_member): ?>
            <p>Nama Member: <strong><?php echo e($nama_member); ?></strong></p>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
    <div>
        <label for="createdAt">Tanggal Dibuat (created_at):</label>
        <input type="text" id="createdAt" wire:model="createdAt" class="form-control">
    </div>
    
    <div>
        <label for="updatedAt">Tanggal Diperbarui (updated_at):</label>
        <input type="text" id="updatedAt" wire:model="updatedAt" class="form-control">
    </div>
    
   <a href="<?php echo e(route('laporan-transaksi')); ?>" > <button class="btn btn-primary mt-3" wire:click="updateTimestamps">Simpan Tanggal</button></a>
    

    <!-- Pencarian Produk -->
    <div class="form-group mb-3">
        <label for="search_produk">Cari Produk</label>
        <input type="text" id="search_produk" class="form-control" wire:model.live="searchProduk"
            placeholder="Cari produk...">
        <!--[if BLOCK]><![endif]--><?php if(!empty($hasilPencarian)): ?>
            <ul class="list-group mt-2">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $hasilPencarian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo e($produk->nama); ?> - Rp. <?php echo e(number_format($produk->harga_jual, 0, ',', '.')); ?>

                        <button class="btn btn-sm btn-success"
                            wire:click="tambahProduk(<?php echo e($produk->id); ?>)">Tambah</button>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </ul>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>

    <!-- Tabel Detail Produk -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>Detail Produk</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Ubah harga</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $transaksi->detailTransaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="<?php echo e($detail->harga_khusus ? 'table-warning' : ''); ?>">
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($detail->produk->nama); ?></td>
                            <td>
                                <input type="number" min="1" class="form-control"
                                    wire:change="ubahJumlah(<?php echo e($detail->id); ?>, $event.target.value)"
                                    value="<?php echo e($detail->jumlah); ?>">
                            </td>
                            <td>
                                Rp <?php echo e(number_format($detail->harga_khusus ??$this->getActiveHargaJual($detail->produk_id), 0, ',', '.')); ?>

                                <!--[if BLOCK]><![endif]--><?php if($detail->harga_khusus): ?>
                                    <span class="badge bg-info">Harga Khusus</span>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </td>
                            <td>  <input type="number" class="form-control" wire:change="ubahHargaKhusus(<?php echo e($detail->id); ?>, $event.target.value)" value="<?php echo e($detail->harga_khusus ?? $detail->harga_jual); ?>"></td>
                            
                            <td>
                                Rp <?php echo e(number_format($detail->jumlah * ($detail->harga_khusus ??$this->getActiveHargaJual($detail->produk_id)), 0, ',', '.')); ?>

                            </td>
                            <td>
                                <button wire:click="hapusProduk(<?php echo e($detail->id); ?>)"
                                    class="btn btn-danger btn-sm">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Total dan Bayar -->
    <div class="card">
        <div class="card-body">
            <h5>Total Belanja: <strong>Rp. <?php echo e(number_format($totalSemuaBelanja, 0, ',', '.')); ?></strong></h5>
            <div class="form-group mb-2">
                <label for="bayar">Bayar</label>
                <input type="number" id="bayar" class="form-control" wire:model.live="bayar" min="<?php echo e($totalSemuaBelanja); ?>">
                <!--[if BLOCK]><![endif]--><?php if($bayar < $totalSemuaBelanja): ?>
                    <small class="text-danger">Pembayaran tidak cukup.</small>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
            <p>Kembalian: <strong>Rp. <?php echo e(number_format($kembalian, 0, ',', '.')); ?></strong></p>
            <button wire:click="simpanTransaksi" class="btn btn-success"
                <?php if($bayar < $totalSemuaBelanja): ?> disabled <?php endif; ?>>Simpan Perubahan</button>
            <a href="<?php echo e(route('laporan-transaksi')); ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/edit-transaksi.blade.php ENDPATH**/ ?>