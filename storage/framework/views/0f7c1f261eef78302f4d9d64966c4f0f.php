<div>
    <div class="container mt-4">
        <!-- Form Date Range -->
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
        <div class="form-group mb-3">
            <label for="toko_filter">Pilih Toko</label>
            <select wire:model.live="tokoFilter" class="form-control" id="toko_filter">
                <option value="">Semua Toko</option>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = \App\Models\Toko::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </select>
        </div>
        
        <!-- Filter Button -->
        <div class="text-right mb-4">
            <button wire:click="filterByDate" class="btn btn-primary">Filter</button>
        </div>
        
        <!-- Tombol Filter Kategori -->
        <div class="mb-3">
            <button wire:click="filterByKategori('all')"
                class="btn <?php echo e($kategoriFilter == 'all' ? 'btn-primary' : 'btn-outline-primary'); ?>">Semua</button>
            <button wire:click="filterByKategori('pedagang')"
                class="btn <?php echo e($kategoriFilter == 'pedagang' ? 'btn-primary' : 'btn-outline-primary'); ?>">Pedagang</button>
            <button wire:click="filterByKategori('end-user')"
                class="btn <?php echo e($kategoriFilter == 'end-user' ? 'btn-primary' : 'btn-outline-primary'); ?>">End-User</button>
        </div>
    
        <!-- Tabel Peringkat Member -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kode</th>
                        <th>Kategori</th>
                        <th>Laba Pelanggan</th>
                        <th>Total Pembelian</th>
                        <th>Jumlah Transaksi</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $peringkatMember; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index =>$member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($member->nama); ?></td>
                            <td><?php echo e($member->kode); ?></td>
                            <td><?php echo e(ucfirst($member->kategori)); ?></td>
                            <td>Rp<?php echo e(number_format($member->laba_pelanggan, 0, ',', '.')); ?></td>
                            <td>Rp<?php echo e(number_format($member->total_pembelian, 0, ',', '.')); ?></td>
                            <td><?php echo e($member->jumlah_transaksi); ?></td>
                            <td>
                                <button class="btn btn-info" wire:click="showDetail('<?php echo e($member->kode); ?>')"
                                    data-bs-toggle="modal" data-bs-target="#detailModal">Detail</button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Total:</strong></td>
                        <td>Rp<?php echo e(number_format($totalLabaPelanggan, 0, ',', '.')); ?></td>
                        <td>Rp<?php echo e(number_format($totalPembelian, 0, ',', '.')); ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    
        <!-- Modal Detail Produk -->
        <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true" wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel">Detail Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Harga per Produk</th> <!-- Kolom harga per produk -->
                                    <th>Total Jumlah</th>
                                    <th>Total Harga</th>
                                    <th>Total Laba</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $detailTransaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($detail->nama); ?></td>
                                        <td>Rp<?php echo e(number_format($detail->harga_per_produk, 0, ',', '.')); ?></td> <!-- Harga per produk -->
                                        <td><?php echo e($detail->total_jumlah); ?></td>
                                        <td>Rp<?php echo e(number_format($detail->total_harga, 0, ',', '.')); ?></td>
                                        <td>Rp<?php echo e(number_format($detail->total_laba, 0, ',', '.')); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/laporan-pelanggan.blade.php ENDPATH**/ ?>