<!DOCTYPE html>
<html>
<head>
    <title>Coffee_Shop</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">
</head>
<body class="hold-transition layout-top-nav">
    <div class="wrapper">
        <!-- Navbar -->
        <?php $this->load->view('layout/navbar'); ?>
        
        <!-- Konten -->
        <?php $this->load->view($content); ?>
        
        <!-- Footer -->
        <?php $this->load->view('layout/footer'); ?>
    </div>

    <script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
</body>
</html>


<head>
    <!-- CSS Lain -->
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
    
    <!-- Tambahkan custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">
</head>
