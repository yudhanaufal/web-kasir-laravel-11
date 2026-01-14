<?php
    $printData = session('printData');
    $toko = $printData['toko'];
    $transaksi = $printData['transaksi'];
    $details = $printData['details'];
    $total = $printData['total'];
    $bayar = $printData['bayar'];
    $kembalian = $printData['kembalian'];
    $member = $printData['member'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Struk Transaksi</title>
    <style>
         body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            font-size: 12px; /* Ukuran font untuk printer thermal */
        }

        .ticket {
            width: 160px; /* 58mm dalam pixel (1mm = ~3.78px) */
            margin: 0; /* Tidak ada margin */
            padding: 0; /* Tidak ada padding */
            text-align: left; /* Rata kiri */
        }

        .ticket p,
        .ticket table {
            margin: 0;
            padding: 0;
        }

        .centered {
            text-align: center; /* Untuk teks yang ingin di tengah */
        }

        .ticket table {
            width: 100%;
            border-collapse: collapse;
        }

        .ticket th,
        .ticket td {
            text-align: left;
            font-size: 12px; /* Ukuran font */
        }

        .ticket th {
            font-weight: bold;
        }

        hr {
            border: 0;
            border-top: 1px dashed black; /* Garis putus-putus untuk printer */
            margin: 5px 0;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact; /* Untuk memastikan warna */
            }

            .hidden-print {
                display: none !important; /* Sembunyikan tombol saat mencetak */
            }
        }
    </style>
</head>

<body>
    <div class="ticket">
        <!-- Logo dan Header Toko -->
        <div class="centered">  
            <h2><?php echo e($toko['nama']); ?></h2>
            <p><?php echo e($toko['lokasi']); ?><br>No. Telp <?php echo e($toko['no_hp']); ?></p>
        </div>
        <br>

        <!-- Informasi Transaksi -->
        <div>
            <p>No Invoice: <?php echo e($transaksi['kode']); ?><br>
                Tanggal: <?php echo e($transaksi['created_at'] ?? now()->format('Y-m-d H:i:s')); ?><br>
                Member: <?php echo e($printData['member']); ?>

            </p>
            <br>
        </div>

        <!-- Garis Dashed -->
        <div class="dashed-line"></div>

        <!-- Detail Barang -->
        <table>
            <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td colspan="3"><?php echo e($index + 1); ?>. <?php echo e($detail['produk']); ?></td>
            </tr>
            <tr>
                <td><?php echo e($detail['jumlah']); ?></td>
                <td>x Rp <?php echo e(number_format($detail['harga'], 0, ',', '.')); ?></td>
                <td style="text-align: right;">Rp <?php echo e(number_format($detail['subtotal'], 0, ',', '.')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>

        <!-- Garis Dashed -->
        <div class="dashed-line"></div>

        <!-- Total -->
        <table>
            <br>
            <tr class="total-line">
                <td>Total:</td>
                <td style="text-align: right;">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td>Bayar:</td>
                <td style="text-align: right;">Rp <?php echo e(number_format($bayar, 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td>Kembali:</td>
                <td style="text-align: right;">Rp <?php echo e(number_format($kembalian, 0, ',', '.')); ?></td>
            </tr>
        </table>

        <!-- Garis Dashed -->
        <div class="dashed-line"></div>

        <!-- Footer -->
        <div style="font-size:10px;" class="centered">
            <br>
            <p>Terimakasih Telah Berbelanja</p>
            <p>Untuk kritik saran dan Delivery</p>
            <p>Bisa Menghubungi Kami di <?php echo e($toko['no_hp']); ?></p>
           
        </div>
    </div>

    <button id="btnPrint" class="hidden-print">Print</button>
    <script>
        const $btnPrint = document.querySelector("#btnPrint");
        $btnPrint.addEventListener("click", () => {
            window.print();
        });
    </script>
     <button class="hidden-print"> <a href="<?php echo e(route('transaksi')); ?>" >Kembali </a></button>
   
</body>

</html>
<?php /**PATH C:\laragon\www\kasirl11\resources\views/livewire/print-struk.blade.php ENDPATH**/ ?>