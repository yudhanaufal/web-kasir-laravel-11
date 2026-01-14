<div>
    <div>
        <div class="container">
            <div class="row my-2">
                <div class="col-12">
                    <button wire:click="pilihMenu('lihat')" class="btn <?php echo e($pilihanMenu=='lihat'? 'btn-primary' : 'btn-outline-primary'); ?>">
                        Semua member
                    </button>
                    <button wire:click="pilihMenu('tambah')" class="btn <?php echo e($pilihanMenu=='tambah'? 'btn-primary' : 'btn-outline-primary'); ?>">
                        Tambah member
                    </button>
                    <button wire:click="pilihMenu('excel')" class="btn <?php echo e($pilihanMenu=='excel'? 'btn-primary' : 'btn-outline-primary'); ?>">
                        Import member
                    </button>
                    <button wire:loading class="btn btn-info">
                       loading ..
                    </button>
                </div>
            </div>
            <div class="mb-3">
                <label for="filterToko" class="form-label">Filter Berdasarkan Toko</label>
                <select id="filterToko" class="form-control" wire:model.live="filterToko">
                    <option value="">Semua Toko</option>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tokos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($toko->id); ?>"><?php echo e($toko->nama); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </select>
                <div class="d-flex justify-content-end mb-3">
                    <button wire:click="$set('sortDirection', 'asc')" class="btn btn-primary">
                        Urutkan Kode (A-Z)
                    </button>
                    <button wire:click="$set('sortDirection', 'desc')" class="btn btn-secondary ms-2">
                        Urutkan Kode (Z-A)
                    </button>
                </div>
                
            </div>
            <div class="row">
                <div class="col-12">
                    <!--[if BLOCK]><![endif]--><?php if($pilihanMenu=='lihat'): ?>
                    <div class="card border-primary">
                        <div class="card-header">
                            Semua member
                        </div>
                        <div class="card-body">
                           <table class="table table-bordered" >
                            <thead>
                               
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>No.HP</th>
                                <th>alamat</th>
                                <th>kategori</th>
                                <th>toko</th>
                                <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
                                <th>Data</th>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </thead>
                            <tbody>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $semuaMember; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td><?php echo e($member->kode); ?></td>
                                    <td><?php echo e($member->nama); ?></td>
                                    <td><?php echo e($member->no_hp); ?></td> 
                                    <td><?php echo e($member->alamat); ?></td>
                                    <td><?php echo e($member->kategori); ?></td>
                                    <td><?php echo e($member->toko ? $member->toko->nama : 'Tidak Ada'); ?></td>
                                    <!--[if BLOCK]><![endif]--><?php if(Auth::user()->peran == 'admin'): ?>
                                    <td>
                                        <button wire:click="pilihEdit(<?php echo e($member->id); ?>)" class="btn <?php echo e($pilihanMenu=='edit'? 'btn-primary' : 'btn-outline-primary'); ?>">
                                            Edit member
                                        </button>
                                    </td>
                                    <td>
                                        <button wire:click="pilihHapus(<?php echo e($member->id); ?>)" class="btn <?php echo e($pilihanMenu=='hapus'? 'btn-primary' : 'btn-outline-primary'); ?>">
                                            hapus member
                                        </button>
                                    </td>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </tr>
                                    
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </tbody>
                           </table>
                        </div>
                    </div>
                    <?php elseif($pilihanMenu === 'tambah' || $pilihanMenu === 'edit'): ?>
                    <form wire:submit.prevent="<?php echo e($pilihanMenu === 'tambah' ? 'simpan' : 'simpanEdit'); ?>">
                        <div class="form-group mb-3">
                            <label for="nama">Nama</label>
                            <input type="text" id="nama" class="form-control" wire:model="nama">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
            
                        <div class="form-group mb-3">
                            <label for="kode">Kode</label>
                            <input type="text" id="kode" class="form-control" wire:model="kode">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['kode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
            
                        <div class="form-group mb-3">
                            <label for="no_hp">No HP</label>
                            <input type="text" id="no_hp" class="form-control" wire:model="no_hp">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
            
                        <div class="form-group mb-3">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" class="form-control" wire:model="alamat"></textarea>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
            
                        <div class="form-group mb-3">
                            <label for="kategori">Kategori</label>
                            <select id="kategori" class="form-control" wire:model="kategori">
                                <option value="end-user">End User</option>
                                <option value="pedagang">Pedagang</option>
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['kategori'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
            
                        <div class="form-group mb-3">
                            <label for="toko_id">Toko</label>
                            <select id="toko_id" class="form-control" wire:model="toko_id">
                                <option value="">Pilih Toko</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tokos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toko): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
            
                        <button type="submit" class="btn btn-primary">
                            <?php echo e($pilihanMenu === 'tambah' ? 'Simpan' : 'Update'); ?>

                        </button>
                    </form>
            
                    
                    <?php elseif($pilihanMenu=='hapus'): ?>
                    <div class="card border-primary">
                        <div class="card-header bg-danger text-white">
                         Hapus member
                        </div>
                        <div class="card-body">
                           Anda yakin akan menghapus member ini?
                           <p>Nama : <?php echo e($memberTerpilih->nama); ?></p>
                           <p>Kode : <?php echo e($memberTerpilih->kode); ?></p>
                           <button class="btn btn-danger" wire:click='hapus' >HAPUS</button>
                           <button class="btn btn-secondary" wire:click='batal' >BATAL</button>
                        </div>
                    </div>
                    <?php elseif($pilihanMenu=='excel'): ?>
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                         Import member
                        </div>
                        <div class="card-body">
                           <form wire:submit='importExcel'>
                            <input type="file" class="form-control" wire:model='fileExcel'> <br>
                            <button class="btn btn-primary" type="submit" >Kirim</button>
                           </form>
                          
                        </div>
                    </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>
            </div>
        </div>
    </div>
    
</div>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/member.blade.php ENDPATH**/ ?>