<div>
    <h3>Edit Pembelian: <?php echo e($pembelian->kode); ?></h3>

    <!-- Input Supplier -->
    <div class="form-group">
        <label for="supplier">Supplier</label>
        <select wire:model="supplier_id" class="form-control">
            <option value="">Pilih Supplier</option>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = \App\Models\Supplier::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($sup->id); ?>"><?php echo e($sup->nama); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </select>
    </div>

    <!-- Pencarian Produk -->
    <div class="form-group mt-3">
        <label for="search">Cari Produk</label>
        <input type="text" class="form-control" wire:model.live="search" placeholder="Cari produk...">
        <!--[if BLOCK]><![endif]--><?php if(!empty($hasilPencarian)): ?>
            <ul class="list-group mt-2">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $hasilPencarian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo e($produk->nama); ?> - Rp. <?php echo e(number_format($produk->harga_beli, 0, ',', '.')); ?>

                        <button class="btn btn-sm btn-success" wire:click="pilihProduk(<?php echo e($produk->id); ?>)">Tambah</button>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </ul>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>

    <!-- Tabel Produk -->
    <div class="mt-3">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Stok Asli</th>
                    <th>stok</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $semuaProduk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($produk['nama']); ?></td>
                        <td>
                            <input type="number" min="1" class="form-control" wire:change="updateQuantityJumlah(<?php echo e($index); ?>, $event.target.value)" value="<?php echo e($produk['jumlah']); ?>">
                        </td>
                        <td>
                            <input type="number" min="1" class="form-control" wire:change="updateQuantityStok(<?php echo e($index); ?>, $event.target.value)" value="<?php echo e($produk['stok']); ?>">
                        </td>
                        <td>
                            <input type="number" class="form-control" wire:change="updatePriceBuy(<?php echo e($index); ?>, $event.target.value)" value="<?php echo e($produk['harga_beli']); ?>">
                        </td>
                        <td>
                            <input type="number" class="form-control" wire:change="updatePriceSell(<?php echo e($index); ?>, $event.target.value)" value="<?php echo e($produk['harga_jual']); ?>">
                        </td>
                        <td>Rp. <?php echo e(number_format($produk['stok'] * $produk['harga_beli'], 0, ',', '.')); ?></td>
                        <td>
                            <button class="btn btn-danger btn-sm" wire:click="removeProduct(<?php echo e($index); ?>)">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </tbody>
        </table>
    </div>

    <!-- Total dan Tombol Simpan -->
    <div class="mt-3">
        <h5>Total: Rp. <?php echo e(number_format($total, 0, ',', '.')); ?></h5>
        <button class="btn btn-primary" wire:click="simpanPembelian">Simpan Perubahan</button>
        <a href="<?php echo e(route('laporan-pembelian')); ?>" class="btn btn-secondary">Kembali </a>
    </div>
    
    
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/edit-pembelian.blade.php ENDPATH**/ ?>