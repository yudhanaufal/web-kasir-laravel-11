<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

  <title><?php echo e(config('app.name', 'SyifaFrozenFood')); ?></title>


  <link rel="dns-prefetch" href="//fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Favicon and Icons -->
  <link href="/assets/img/logo.png" rel="icon">
  <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Nunito:300,400,600,700|Poppins:300,400,500,600,700" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="/assets/css/style.css" rel="stylesheet">

  <!-- Livewire -->
  <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>

<body>

  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <a href="<?php echo e(route('home')); ?>" class="logo d-flex align-items-center">
        <img src="/assets/img/logo.png" alt="Logo">
        <span class="d-none d-lg-block">Syifa Frozenfood</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
    
    <ul class="navbar-nav ms-auto">
      <?php if(auth()->guard()->guest()): ?>
        <?php if(Route::has('login')): ?>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo e(route('login')); ?>"><?php echo e(__('Login')); ?></a>
          </li>
        <?php endif; ?>
       
      <?php else: ?>
        <li class="nav-item dropdown">
          <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <?php echo e(Auth::user()->name); ?>

          </a>
          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
            <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"
              onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <?php echo e(__('Logout')); ?>

            </a>
            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
              <?php echo csrf_field(); ?>
            </form>
          </div>
        </li>
      <?php endif; ?>
    </ul>
  </header>

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route('home')); ?>">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Components</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
         <?php if(Auth::user()->peran=='superadmin'): ?>
          <li>
            <a href="<?php echo e(route('user')); ?>">
              <i class="bi bi-circle"></i><span>User</span>
            </a>
          </li>
          <?php endif; ?>
          <?php if(Auth::user()->peran == 'admin'): ?>
          <li>
            <a href="<?php echo e(route('manajemen-toko')); ?>">
              <i class="bi bi-circle"></i><span>Toko</span>
            </a>
          </li>
          
          <?php endif; ?>
          <?php if(Auth::user()->peran == 'admin' || Auth::user()->peran == 'pengelola'): ?>
          <li>
            <a href="<?php echo e(route('brand-form')); ?>">
              <i class="bi bi-circle"></i><span>Brand</span>
            </a>
          </li>
          <li>
            <a href="<?php echo e(route('produk')); ?>">
              <i class="bi bi-circle"></i><span>Produk</span>
            </a>
          </li>
          <li> 
          
          <li>
            <a href="<?php echo e(route('supplier-form')); ?>">
              <i class="bi bi-circle"></i><span>Supplier</span>
            </a>
          </li>
          <li>
            <a href="<?php echo e(route('hutang')); ?>">
              <i class="bi bi-circle"></i><span>Hutang</span>
            </a>
          </li>
          <?php endif; ?>
          <?php if(Auth::user()->peran == 'admin' || Auth::user()->peran == 'kasir'): ?>
          <li>
            <a href="<?php echo e(route('transaksi')); ?>">
              <i class="bi bi-circle"></i><span>Transaksi</span>
            </a>
          </li>
          <li>
            <a href="<?php echo e(route('pembelian')); ?>">
              <i class="bi bi-circle"></i><span>Pembelian</span>
            </a>
          </li>
          <li>
            <a href="<?php echo e(route('days-of-inventory')); ?>">
              <i class="bi bi-circle"></i><span>Days of Inventory</span>
            </a>
          </li>
          <li>
            <a href="<?php echo e(route('member')); ?>">
              <i class="bi bi-circle"></i><span>Member</span>
            </a>
          </li>
          <?php endif; ?>
          <?php if(Auth::user()->peran == 'admin' ): ?>
          
          <li>
            <a href="<?php echo e(route('pengeluaran')); ?>">
              <i class="bi bi-circle"></i><span>Pengeluaran</span>
            </a>
          </li>
          <?php endif; ?>
          
        </ul>
      </li>
     
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#laporan-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Laporan</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="laporan-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <?php if(Auth::user()->peran == 'admin'): ?>
          <li>
            <a href="<?php echo e(route('nilai-stok')); ?>">
              <i class="bi bi-circle"></i><span>Nilai stok</span>
            </a>
          </li>
          <li>
            <a href="<?php echo e(route('laporan-pelanggan')); ?>">
              <i class="bi bi-circle"></i><span>Laporan Pelanggan</span>
            </a>
          </li>
        
          
          <li>
            <a href="<?php echo e(route('laporan-buka-laci')); ?>">
              <i class="bi bi-circle"></i><span>Laporan Pembukaan laci</span>
            </a>
          </li>
          <?php endif; ?>
          <?php if(Auth::user()->peran == 'kasir'||Auth::user()->peran == 'admin'): ?>
          <li>
            <a href="<?php echo e(route('laporan-transaksi')); ?>">
              <i class="bi bi-circle"></i><span>Laporan Transaksi</span>
            </a>
          </li>
          <li>
            <a href="<?php echo e(route('laporan-pembelian')); ?>">
              <i class="bi bi-circle"></i><span>Laporan Pembelian</span>
            </a>
          </li>
          <?php endif; ?>
        </ul>
      </li>
     
    </ul>
  </aside>

  <!-- ======= Main Content ======= -->
  <main id="main" class="main">
    <div class="pagetitle">
    
    </div>

    <section class="section dashboard">
      <?php echo e($slot); ?>

    </section>
  </main>

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>Syifa Frozenfood</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </footer>

  <!-- ======= Back to top ======= -->
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="/assets/vendor/echarts/echarts.min.js"></script>
  <script src="/assets/vendor/quill/quill.js"></script>
  <script src="/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="/assets/js/main.js"></script>

  <!-- Livewire -->
  <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>

</html>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/components/layouts/app.blade.php ENDPATH**/ ?>