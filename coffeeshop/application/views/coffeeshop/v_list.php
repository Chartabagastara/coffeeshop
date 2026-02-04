<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <style>
        /* Global Styles */
        .content {
            background-color: #f8f9fa;
            padding: 20px;
        }

        .card-primary {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .card-header {
            background: linear-gradient(45deg,rgb(6, 73, 87) 0%,rgb(0, 2, 5) 100%);
            color: white !important;
        }

        .box-title {
            color: white; /* Mengubah warna teks menjadi putih */
        }

        .card-title {
            display: flex;
            align-items: center;
        }

        .card-title i {
            margin-right: 10px;
        }

        /* Tabel Styles */
        .table {
            background-color: white; /* Warna latar belakang tabel */
        }

        .table th {
            background-color: #f1f1f1; /* Warna latar belakang header tabel */
            color: #333; /* Warna teks header tabel */
        }

        .table td {
            background-color: white; /* Warna latar belakang sel tabel */
            color: #333; /* Warna teks sel tabel */
        }

        .table tr:hover {
            background-color: #f8f9fa; /* Warna latar belakang saat hover */
        }

        /* Form Input Styles */
        .form-group label {
            color:rgb(5, 0, 9);
            font-weight: 600;
        }

        .form-control {
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color:rgb(8, 1, 15);
            box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.25);
        }

        /* Button Styles */
        .btn {
            display: inline-block;
            padding: 5px 10px; /* Padding yang lebih kecil */
            border-radius: 5px; /* Sudut membulat */
            color: white; /* Warna teks */
            text-decoration: none; /* Menghilangkan garis bawah */
            text-align: center; /* Pusatkan teks */
            transition: background-color 0.3s, transform 0.2s; /* Transisi halus */
            margin: 5px; /* Jarak antar tombol */
            font-size: 12px; /* Ukuran font yang lebih kecil */
        }

        .btn-edit {
            background-color: #28a745; /* Warna hijau */
        }

        .btn-edit:hover {
            background-color: #218838; /* Warna hijau lebih gelap saat hover */
        }

        .btn-danger {
            background-color: #dc3545; /* Warna merah */
        }

        .btn-danger:hover {
            background-color: #c82333; /* Warna merah lebih gelap saat hover */
        }

        .btn-info {
            background-color: #17a2b8; /* Warna biru */
        }

        .btn-info:hover {
            background-color: #138496; /* Warna biru lebih gelap saat hover */
        }

        /* Validation Error Styles */
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            border-radius: 8px;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .row {
                flex-direction: column-reverse;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .card-body {
            animation: fadeIn 0.5s ease-in-out;
        }
    </style>
</head>
<body>
<div class="box">
    <div class="box-header">
        <h3 class="box-title">Data Coffee Shop</h3>
        <?php if ($this->session->userdata('is_admin')): ?>
        <div class="box-tools">
            <a href="<?= site_url('coffeeshop/add') ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Tambah Coffee Shop</a>
        </div>
        <?php endif; ?>
    </div>
    <!-- /.box-header -->
    <div class="box-body">

	<?php
    $flash_messages = $this->session->flashdata();
    if (!empty($flash_messages)) {
        foreach ($flash_messages as $key => $value) {
            echo "<div class='alert alert-info'>$key: $value</div>";
        }
    }
    ?>
        <?php if ($this->session->flashdata('pesan')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> Sukses!</h4>
                <?= $this->session->flashdata('pesan'); ?>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-ban"></i> Error!</h4>
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Coffee Shop</th>
                    <th>Alamat</th>
                    <th>Nomor Telepon</th>
                    <th>Email</th>
                    <th>Jam Operasional</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($coffee_shops as $coffee_shop): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $coffee_shop->nama_coffee_shop; ?></td>
                        <td><?= $coffee_shop->alamat; ?></td>
                        <td><?= $coffee_shop->nomor_telepon; ?></td>
                        <td><?= $coffee_shop->email; ?></td>
                        <td><?= $coffee_shop->jam_operasional; ?></td>
                        <td>
                            <?php if ($this->session->userdata('is_admin')): ?>
                                <a href="<?= site_url('coffeeshop/edit/' . $coffee_shop->id); ?>" class="btn btn-edit"><i class="fa fa-pencil"></i> Edit</a>
                                <a href="<?= site_url('coffeeshop/delete/' . $coffee_shop->id); ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');"><i class="fa fa-trash"></i> Hapus</a>
                            <?php endif; ?>
                            <a href="<?= site_url('coffeeshop/detail/' . $coffee_shop->id); ?>" class="btn btn-info"><i class="fa fa-eye"></i> Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.box-body -->
</div>
<!-- /.box -->
</body>
</html>
