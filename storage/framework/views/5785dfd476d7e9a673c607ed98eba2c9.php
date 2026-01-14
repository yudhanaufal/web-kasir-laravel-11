<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Welcome to POS Syifa Frozen Food</title>

        <!-- Include Tailwind CSS -->
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    </head>
    <body class="bg-gray-100 text-gray-800">
        <div class="min-h-screen flex items-center justify-center">
            <div class="bg-white shadow-md rounded-lg overflow-hidden max-w-4xl w-full">
                <div class="flex flex-col md:flex-row">
                    <div class="md:w-1/2 bg-cover bg-center" style="background-image: url('https://source.unsplash.com/featured/?frozenfood');">
                        <div class="h-full w-full bg-black bg-opacity-50 flex items-center justify-center">
                            <h1 class="text-white text-4xl font-bold text-center p-4">Welcome to POS Syifa Frozen Food</h1>
                        </div>
                    </div>
                    <div class="md:w-1/2 p-8">
                        <h2 class="text-2xl font-bold mb-4">Manage Your Business Seamlessly</h2>
                        <p class="text-gray-600 mb-6">
                            POS Syifa Frozen Food membantu Anda mengelola penjualan, inventaris, dan laporan dengan mudah. Jadikan bisnis Anda lebih efisien dan efektif.
                        </p>
                        <?php if(Route::has('login')): ?>
                            <div>
                                <?php if(auth()->guard()->check()): ?>
                                    <a href="<?php echo e(url('/home')); ?>" class="inline-block bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Go to Dashboard</a>
                                <?php else: ?>
                                    <a href="<?php echo e(route('login')); ?>" class="inline-block bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600">Log in</a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <footer class="text-center text-gray-500 mt-8">
            &copy; <?php echo e(date('Y')); ?> Syifa Frozen Food. All rights reserved.
        </footer>
    </body>
</html>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/welcome.blade.php ENDPATH**/ ?>