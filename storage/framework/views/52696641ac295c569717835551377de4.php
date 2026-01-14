<div>
    <div>
        <div class="container">
           
                    <div class="row mt-2">
                        <div class="col-12">
                            <!-- Dropdown untuk memilih toko -->
                            <!--[if BLOCK]><![endif]--><?php if(!$transaksiAktif): ?>
                                <div class="form-group">
                                    <label for="toko_id">Pilih Toko:</label>
                                    <select id="toko_id" class="form-control" wire:model="toko_id">
                                        <option value="">-- Pilih Toko --</option>
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tokos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </select>
                                </div>
                                <br>
                                <button class="btn btn-primary" wire:click='transaksiBaru'>Pembelian Baru</button>
                            <?php else: ?>
                                <button class="btn btn-danger" wire:click='batalTransaksi'>Batalkan Pembelian</button>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            <button class="btn btn-info" wire:loading>Loading...</button>
                        </div>
                    </div>
            
            

            <!--[if BLOCK]><![endif]--><?php if($transaksiAktif): ?>
                <div class="row mt-2">
                    <div class="col-9">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h4 class="card-title">No Invoice: <?php echo e($transaksiAktif->kode); ?></h4>

                                <!-- Input Nama Supplier -->
                                <select class="form-control" wire:model="supplier_id">
                                    <option value="">Pilih Supplier</option>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = \App\Models\Supplier::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($sup->id); ?>"><?php echo e($sup->nama); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </select>

                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['supplie_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

                                <!-- Form Kode Produk dan Pencarian -->
                                <input type="text" class="form-control mt-2" placeholder="Cari barang..."
                                    wire:model.live='search'>

                                <!-- Menampilkan hasil pencarian -->
                                <!--[if BLOCK]><![endif]--><?php if($hasilPencarian): ?>
                                    <ul class="list-group mt-2">
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $hasilPencarian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="list-group-item" wire:click="pilihProduk(<?php echo e($produk->id); ?>)">
                                                <?php echo e($produk->nama); ?>

                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </ul>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                <!-- Tabel Produk yang Dipilih -->
                                <table class="table table-bordered mt-2">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Barang</th>
                                            <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
                                            <th>Harga Beli T</th>
                                            <th>Harga Jual T</th>
                                            <th>Harga Beli</th>
                                            <th>Harga Jual</th>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                            <th>QTY</th>
                                            <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
                                            <th>Subtotal</th>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]--> 
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $semuaProduk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $hargaBeliTerakhir = $this->getActiveHargaBeli($produk->produk_id);
                                                $hargaJualTerakhir = $this->getActiveHargaJual($produk->produk_id);
                                            ?>
                                            <tr>
                                                <td><?php echo e($loop->iteration); ?></td>
                                                <td><?php echo e($produk->produk->nama); ?></td>
                                                <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
                                                <td><?php echo e(number_format($hargaBeliTerakhir, 0, ',', '.')); ?></td>
                                                <td><?php echo e(number_format($hargaJualTerakhir, 0, ',', '.')); ?></td>
                                                <td>
                                                    <input type="number" wire:model="hargaBeli.<?php echo e($produk->id); ?>"
                                                        wire:change="ubahHargaBeli(<?php echo e($produk->id); ?>, $event.target.value)"
                                                        class="form-control">
                                                </td>
                                                <td>
                                                    <input type="number" wire:model="hargaJual.<?php echo e($produk->id); ?>"
                                                        wire:change="ubahHargaJual(<?php echo e($produk->id); ?>, $event.target.value)"
                                                        class="form-control">
                                                </td>
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                                <td>
                                                    <input type="number" min="1"
                                                        wire:change="ubahJumlah(<?php echo e($produk->id); ?>, $event.target.value)"
                                                        value="<?php echo e($produk->jumlah); ?>" class="form-control"
                                                        style="width: 70px;">
                                                </td>
                                                <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
                                                <td>Rp
                                                    <?php echo e(number_format($produk->jumlah * ($hargaBeli[$produk->produk->id] ?? $produk->harga_beli), 0, ',', '.')); ?>

                                                </td>
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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
                    </div>

                    <div class="col-3">
                        <div class="card border-info">
                            <div class="card-body">
                                <!-- Tombol untuk memilih jenis pembayaran -->
                                <div class="mt-2">
                                    <button type="button"
                                        class="btn <?php echo e($jenisPembayaran === 'cash' ? 'btn-success' : 'btn-outline-success'); ?>"
                                        wire:click="setJenisPembayaran('cash')">Cash</button>
                                    <button type="button"
                                        class="btn <?php echo e($jenisPembayaran === 'hutang' ? 'btn-warning' : 'btn-outline-warning'); ?>"
                                        wire:click="setJenisPembayaran('hutang')">Hutang</button>
                                </div>

                                <!-- Tombol Simpan Pembelian -->
                                <button type="button" class="btn btn-primary mt-2"
                                    wire:click="simpanPembelian">Transaksi Selesai</button>
                            </div>
                        </div>

                        <div class="card mt-3 border-info">
                            <div class="card-body">
                                <h4>Total Belanja</h4>
                                <input type="text" class="form-control"
                                    value="Rp <?php echo e(number_format($total, 0, ',', '.')); ?>" disabled>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
</div>
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/pembelian.blade.php ENDPATH**/ ?>