<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container">
            <a href="<?= base_url() ?>" class="navbar-brand">
                <img src="<?= base_url() ?>template/dist/img/coffee.png" 
                     alt="coffee shop" 
                     class="brand-image img-circle elevation-3">
                <span class="brand-text font-weight-light">Coffee Shop Payakumbuh</span>
            </a>
			<li class="nav-item">
			<?php if(!$this->session->userdata('logged_in')): ?>
    <a href="<?= site_url('auth/login') ?>" class="nav-link btn btn-primary btn-sm text-white" onclick="return confirm('Apakah Anda yakin ingin login?');">
        <i class="fas fa-sign-in-alt"></i> Login
    </a>
<?php else: ?>
    <a href="<?= site_url('auth/logout') ?>" class="nav-link btn btn-danger btn-sm text-white" onclick="return confirm('Apakah Anda yakin ingin logout?');">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
<?php endif; ?>
      </li>
        </div>
    </nav>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar bg-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="<?= base_url() ?>" class="nav-link text-dark">Home</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('coffeeshop/add') ?>" class="nav-link text-dark">Input Data Coffee Shop</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('coffeeshop') ?>" class="nav-link text-dark">Data Coffee Shop</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('coffeeshop/galeri') ?>" class="nav-link text-dark">Galeri Coffee Shop</a>
                </li>
            </ul>
        </div>

        <!-- Content Area -->
        <div class="content flex-grow-1">
            <div class="map-wrapper">
                <!-- Konten lainnya akan ditambahkan di sini -->
