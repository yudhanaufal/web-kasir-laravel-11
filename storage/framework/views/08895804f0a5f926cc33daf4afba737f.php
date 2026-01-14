<div>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Pengeluaran Toko</h2>
        <div class="form-group mb-4">
            <label for="filterTokoId">Filter berdasarkan Toko:</label>
            <select wire:model.live="filterTokoId" class="form-control" id="filterTokoId">
                <option value="">Semua Toko</option>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $semuaToko; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </select>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <form wire:submit.prevent="<?php echo e($pengeluaranTerpilih ? 'simpanEdit' : 'tambahPengeluaran'); ?>">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="jenis_pengeluaran">Jenis Pengeluaran:</label>
                                <input type="text" wire:model="jenis_pengeluaran" class="form-control" placeholder="Masukkan jenis pengeluaran">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['jenis_pengeluaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="harga">Harga:</label>
                                <input type="number" wire:model="harga" class="form-control" placeholder="Masukkan harga">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['harga'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tanggal">Tanggal:</label>
                                <input type="date" wire:model="tanggal" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tanggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="toko_id">Toko:</label>
                                <select wire:model="toko_id" class="form-control">
                                    <option value="">Pilih Toko</option>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $semuaToko; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['toko_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3"><?php echo e($pengeluaranTerpilih ? 'Simpan Perubahan' : 'Tambah Pengeluaran'); ?></button>
                    <!--[if BLOCK]><![endif]--><?php if($pengeluaranTerpilih): ?>
                        <button type="button" wire:click="batal" class="btn btn-secondary mt-3">Batal</button>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </form>
            </div>
        </div>

        <div class="card mt-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Daftar Pengeluaran</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Jenis Pengeluaran</th>
                            <th>Harga</th>
                            <th>Tanggal</th>
                            <th>Toko</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $pengeluarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pengeluaran): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($index + 1); ?></td>
                                <td><?php echo e($pengeluaran->jenis_pengeluaran); ?></td>
                                <td>Rp <?php echo e(number_format($pengeluaran->harga, 2)); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($pengeluaran->tanggal)->format('d M Y')); ?></td>
                                <td><?php echo e($pengeluaran->toko->nama); ?></td>
                                <td>
                                    <button wire:click="pilihEdit(<?php echo e($pengeluaran->id); ?>)" class="btn btn-sm btn-warning">Edit</button>
                                    <button wire:click="pilihHapus(<?php echo e($pengeluaran->id); ?>)" class="btn btn-sm btn-danger">Hapus</button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data pengeluaran.</td>
                            </tr>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </tbody>
                </table>
            </div>

            <div class="card-footer text-right">
                <h5>Total Pengeluaran: <strong>Rp <?php echo e(number_format($totalPengeluaran, 2)); ?></strong></h5>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/pengeluaran.blade.php ENDPATH**/ ?>