<div>
    <div>
        <h3>Laporan Pembelian</h3>

        <!-- Filter Toko -->
        <div class="mb-4">
            <label for="toko_filter">Filter Toko</label>
            <select wire:model="tokoFilter" class="form-control" id="toko_filter">
                <option value="">Semua Toko</option>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tokos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </select>
        </div>

        <!-- Filter Tanggal -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="start_date">Tanggal Mulai</label>
                    <input wire:model="startDate" type="date" class="form-control" id="start_date">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="end_date">Tanggal Selesai</label>
                    <input wire:model="endDate" type="date" class="form-control" id="end_date">
                </div>
            </div>
        </div>

        <!-- Filter Button -->
        <div class="text-right mb-4">
            <button wire:click="filterLaporan" class="btn btn-primary">Filter</button>
        </div>

        <!-- Tabel Laporan Pembelian -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Pembelian</th>
                    <th>Supplier</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $laporanPembelian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pembelian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($pembelian->created_at->format('d-m-Y')); ?></td>
                        <td><?php echo e($pembelian->kode); ?></td>
                        <td><?php echo e($pembelian->supplier ? $pembelian->supplier->nama : 'Tidak diketahui'); ?></td>
                        <td>Rp <?php echo e(number_format($pembelian->total, 0, ',', '.')); ?></td>
                        <td>
                            <button wire:click="selectPembelian(<?php echo e($pembelian->id); ?>)" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal">Lihat Detail</button>
                            <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
                            <button class="btn btn-warning">
                                <a href="<?php echo e(route('edit.pembelian', ['pembelianId' => $pembelian->id])); ?>">Edit Pembelian</a>
                            </button>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </tbody>
        </table>

        <!-- Modal untuk Menampilkan Detail Pembelian -->
        <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true" wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel">Detail Pembelian</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!--[if BLOCK]><![endif]--><?php if($selectedPembelian): ?>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga Jual</th>
                                        <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
                                        <th>Harga Beli</th>
                                        <th>Subtotal</th>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $selectedPembelian->detailPembelian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($detail->produk->nama); ?></td>
                                            <td><?php echo e($detail->stok); ?></td> 
                                            <td>Rp <?php echo e(number_format($detail->harga_jual, 0, ',', '.')); ?></td>
                                            <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
                                            <td>Rp <?php echo e(number_format($detail->harga_beli, 0, ',', '.')); ?></td>
                                            <td>Rp <?php echo e(number_format($detail->stok * $detail->harga_beli, 0, ',', '.')); ?></td>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </tbody>
                            </table>
                            <p><strong>Total:</strong> Rp <?php echo e(number_format($selectedPembelian->total, 0, ',', '.')); ?></p>
                        <?php else: ?>
                            <p>Loading detail...</p>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/laporan-pembelian.blade.php ENDPATH**/ ?>