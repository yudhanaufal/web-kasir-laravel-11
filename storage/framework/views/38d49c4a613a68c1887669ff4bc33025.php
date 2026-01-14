<div>
    <div class="container">
        <!-- Menu Navigasi -->
        <div class="row my-2">
            <div class="col-12">
                <button wire:click="pilihMenu('lihat')"
                    class="btn <?php echo e($pilihanMenu == 'lihat' ? 'btn-primary' : 'btn-outline-primary'); ?>">Lihat
                    Produk</button>
                <button wire:click="pilihMenu('tambah')"
                    class="btn <?php echo e($pilihanMenu == 'tambah' ? 'btn-primary' : 'btn-outline-primary'); ?>">Tambah
                    Produk</button>
                <button wire:click="sortByStok('asc')" class="btn btn-outline-info">Stok Terendah</button>
                <button wire:click="sortByStok('desc')" class="btn btn-outline-info">Stok Tertinggi</button>
            </div>
        </div>

        <!-- Filter Toko -->
        <div class="row my-2">
            <div class="col-12">
                <label for="filterToko">Filter Toko:</label>
                <select class="form-control" wire:model.live="filterToko">
                    <option value="">Semua Toko</option>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tokos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </select>
            </div>
        </div>

        <!-- Lihat Produk -->
        <!--[if BLOCK]><![endif]--><?php if($pilihanMenu == 'lihat'): ?>
            <div class="row">
                <div class="col-12">
                    <div class="card border-primary">
                        <div class="card-header">Semua Produk</div>
                        <div class="card-body">
                            <input type="text" class="form-control mb-3" placeholder="Cari produk..."
                                wire:model="search">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Massa</th>
                                        <th>Karton</th>
                                        <th>Brand</th>
                                        <th>Toko</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $semuaProduk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr
                                            class="<?php if($produk->stok == 0): ?> table-danger
                                            <?php elseif($produk->stok >= 10): ?> table-primary
                                            <?php elseif($produk->stok >= 5 && $produk->stok < 10): ?> table-success
                                            <?php elseif($produk->stok <= 5): ?> table-warning <?php endif; ?>">
                                            <td><?php echo e($loop->iteration); ?></td>
                                            <td><?php echo e($produk->kode); ?></td>
                                            <td><?php echo e($produk->nama); ?></td>
                                            <td><?php echo e($produk->massa); ?>Gr</td>
                                            <td><?php echo e($produk->karton); ?></td>
                                            <td><?php echo e($produk->brand->name ?? 'Tidak Ada'); ?></td>
                                            <td><?php echo e($produk->toko->nama ?? 'Tidak Ada'); ?></td>
                                            <td><?php echo e($produk->stok); ?></td>
                                            <td>
                                                <button wire:click="pilihDetail(<?php echo e($produk->id); ?>)"
                                                    class="btn btn-outline-info">Detail</button>
                                                <button wire:click="pilihEdit(<?php echo e($produk->id); ?>)"
                                                    class="btn btn-outline-primary">Edit</button>
                                                <button wire:click="pilihHapus(<?php echo e($produk->id); ?>)"
                                                    class="btn btn-outline-danger">Hapus</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center"><?php echo e($semuaProduk->links()); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        <!--[if BLOCK]><![endif]--><?php if($pilihanMenu == 'detail'): ?>
            <div class="card border-info">
                <div class="card-header">Detail Produk</div>
                <div class="card-body">
                    <h4>Nama Produk: <?php echo e($produkTerpilih->nama); ?></h4>
                    <h5>Riwayat Penjualan</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Pelanggan</th>
                                <th>Jumlah Terjual</th>
                                <th>Harga Jual</th>
                                <th>Total</th>
                                <th>Tanggal Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $produkDetail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($detail->customer_name); ?></td>
                                    <td><?php echo e($detail->jumlah); ?></td>
                                    <td><?php echo e(number_format($detail->harga_jual, 0, ',', '.')); ?></td>
                                    <td><?php echo e(number_format($detail->total_penjualan, 0, ',', '.')); ?></td>
                                    <td><?php echo e($detail->created_at); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </tbody>
                    </table>
                    <h5>Riwayat Pembelian</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Supplier</th>
                                <th>Jumlah Dibeli</th>
                                <th>Harga Beli</th>
                                <th>Total</th>
                                <th>Tanggal Pembelian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $pembelianDetail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($detail->supplier_id); ?></td>
                                    <td><?php echo e($detail->stok); ?></td>
                                    <td><?php echo e(number_format($detail->harga_beli, 0, ',', '.')); ?></td>
                                    <td><?php echo e(number_format($detail->total, 0, ',', '.')); ?></td>
                                    <td><?php echo e($detail->created_at); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </tbody>
                    </table>
                    <button wire:click="pilihMenu('lihat')" class="btn btn-secondary">Kembali</button>
                </div>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!-- Form Tambah Produk -->
        <!--[if BLOCK]><![endif]--><?php if($pilihanMenu == 'tambah'): ?>
            <div class="card border-primary">
                <div class="card-header">Tambah Produk</div>
                <div class="card-body">
                    <form wire:submit.prevent="simpan">
                        <div class="form-group">
                            <label>Brand</label>
                            <select class="form-control" wire:model="brand_id">
                                <option value="">Pilih Brand</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($brand->id); ?>"><?php echo e($brand->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['brand_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="form-group">
                            <label>Toko</label>
                            <select class="form-control" wire:model="toko_id">
                                <option value="">Pilih Toko</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tokos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['toko_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" class="form-control" wire:model="nama">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="form-group">
                            <label>Massa Produk</label>
                            <input type="text" class="form-control" wire:model="massa">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['massa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="form-group">
                            <label>Kode</label>
                            <input type="text" class="form-control" wire:model="kode">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['kode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="form-group">
                            <label>Jumlah Per Karton</label>
                            <input type="number" class="form-control" wire:model="karton">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['karton'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                    </form>
                </div>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!-- Form Edit Produk -->
        <!--[if BLOCK]><![endif]--><?php if($pilihanMenu == 'edit'): ?>
            <div class="card border-primary">
                <div class="card-header">Edit Produk</div>
                <div class="card-body">
                    <form wire:submit.prevent="simpanEdit">

                        <div class="form-group">
                            <label>Brand</label>
                            <select class="form-control" wire:model="brand_id">
                                <option value="">Pilih Brand</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($brand->id); ?>"><?php echo e($brand->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['brand_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="form-group">
                            <label>Toko</label>
                            <select class="form-control" wire:model="toko_id">
                                <option value="">Pilih Toko</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tokos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['toko_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" class="form-control" wire:model="nama">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="form-group">
                            <label>Massa Produk</label>
                            <input type="text" class="form-control" wire:model="massa">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['massa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="form-group">
                            <label>Kode</label>
                            <input type="text" class="form-control" wire:model="kode">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['kode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="form-group">
                            <label>Jumlah Per Karton</label>
                            <input type="number" class="form-control" wire:model="karton">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['karton'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                        <button wire:click="pilihMenu('lihat')" type="button"
                            class="btn btn-secondary mt-3">Batal</button>
                    </form>
                </div>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!-- Konfirmasi Hapus Produk -->
        <!--[if BLOCK]><![endif]--><?php if($pilihanMenu == 'hapus'): ?>
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">Hapus Produk</div>
                <div class="card-body">
                    <p>Apakah Anda yakin ingin menghapus produk ini?</p>
                    <p><strong><?php echo e($produkTerpilih->nama); ?></strong></p>
                    <button wire:click="hapus" class="btn btn-danger">Hapus</button>
                    <button wire:click="pilihMenu('lihat')" class="btn btn-secondary">Batal</button>
                </div>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/produk.blade.php ENDPATH**/ ?>