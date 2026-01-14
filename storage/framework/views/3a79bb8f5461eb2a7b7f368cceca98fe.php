<div class="container mt-5">
    <h2 class="text-center mb-4">Dashboard Penjualan</h2>

    <!-- Form Date Range dan Filter Toko -->
    <div class="row mb-3">
        <div class="col-md-3">
            <label for="startDate" class="form-label">Tanggal Mulai:</label>
            <input type="date" wire:model="startDate" id="startDate" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="endDate" class="form-label">Tanggal Akhir:</label>
            <input type="date" wire:model="endDate" id="endDate" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="tokoFilter" class="form-label">Filter Toko:</label>
            <select wire:model.live="tokoFilter" id="tokoFilter" class="form-control">
                <option value="">Semua Toko</option>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tokos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button wire:click="filterData" class="btn btn-primary">Terapkan Filter</button>
        </div>
    </div>

    <!-- Display Data -->
    <section class="section dashboard">
        <div class="col-xxl-4 col-md-6">
            <div class="card info-card sales-card">
                <div class="card-body">
                    <h5 class="card-title">Penjualan <span>| Berdasarkan Tanggal</span></h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bi bi-cart"></i>
                        </div>
                        <div class="ps-3">
                            <h3>Rp <?php echo e(number_format($penjualanBerdasarkanTanggal, 2, ',', '.')); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Penjualan Hari Ini -->
            
            <div class="col-xxl-4 col-md-6">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Penjualan <span>| Hari ini</span></h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-cart"></i>
                            </div>
                            <div class="ps-3">
                                <h3>Rp <?php echo e(number_format($penjualanHariIni, 2, ',', '.')); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penjualan Bulan Ini -->
            <div class="col-xxl-4 col-md-6">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Penjualan <span>| Bulan ini</span></h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-cart"></i>
                            </div>
                            <div class="ps-3">
                                <h3>Rp <?php echo e(number_format($penjualanBulanIni, 2, ',', '.')); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
            <!-- Laba Hari Ini -->
            <div class="col-xxl-4 col-md-6">
                <div class="card info-card revenue-card">
                    <div class="card-body">
                        <h5 class="card-title">Laba <span>| Hari ini</span></h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-currency-dollar"></i>
                            </div>
                            <div class="ps-3">
                                <h3>Rp <?php echo e(number_format($labaBersihHariIni ?? 0, 2, ',', '.')); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Laba Bulan Ini -->
            <div class="col-xxl-4 col-md-6">
                <div class="card info-card revenue-card">
                    <div class="card-body">
                        <h5 class="card-title">Laba <span>| Bulan ini</span></h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-currency-dollar"></i>
                            </div>
                            <div class="ps-3">
                                <h3>Rp <?php echo e(number_format($labaBersihBulanIni ?? 0, 2, ',', '.')); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </section>

    <!-- Peringkat Produk Terlaris -->
    <div class="card mb-4">
        <div class="card-header">
            <h4>Peringkat Produk Terlaris</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Jumlah Terjual</th>
                    </tr>
                </thead>
                <tbody>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $peringkatProduk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($produk->nama); ?></td>
                            <td><?php echo e($produk->jumlah_terjual); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/home-page.blade.php ENDPATH**/ ?>