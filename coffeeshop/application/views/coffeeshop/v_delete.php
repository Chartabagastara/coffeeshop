<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Penghapusan Coffee Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f0f4f8; /* Warna latar belakang yang lebih cerah */
            font-family: 'Roboto', sans-serif;
            padding: 20px;
        }

        .card {
            border-radius: 15px; /* Sudut yang lebih halus */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); /* Bayangan lebih dalam */
            margin-bottom: 20px;
            transition: transform 0.2s; /* Efek transisi */
        }

        .card:hover {
            transform: scale(1.02); /* Efek zoom saat hover */
        }

        .card-header {
            background-color: #e63946; /* Warna merah yang lebih cerah */
            color: white; /* Teks putih untuk kontras */
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 15px; /* Padding yang lebih baik */
        }

        .card-title {
            font-size: 1.75rem; /* Ukuran font yang lebih besar */
        }

        .alert {
            border-radius: 5px; /* Sudut yang lebih halus untuk alert */
            background-color: #ffcc00; /* Warna kuning untuk peringatan */
            color: #333; /* Teks gelap untuk kontras */
            padding: 15px; /* Padding yang lebih baik */
        }

        .card-footer {
            background-color: #f1f1f1; /* Warna latar belakang footer */
            border-top: 1px solid #dee2e6; /* Garis pemisah */
            text-align: right; /* Rata kanan untuk tombol */
            padding: 15px; /* Padding yang lebih baik */
        }

        .btn-danger {
            background-color: #e63946; /* Warna merah untuk tombol hapus */
            border: none; /* Menghapus border */
            padding: 12px 25px; /* Padding yang lebih baik */
            border-radius: 5px; /* Sudut yang lebih halus */
            color: white; /* Teks putih */
            font-size: 1.1rem; /* Ukuran font yang lebih besar */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Bayangan lembut */
            transition: background-color 0.3s, transform 0.3s; /* Efek transisi */
        }

        .btn-danger:hover {
            background-color: #d62839; /* Warna lebih gelap saat hover */
            transform: scale(1.05); /* Efek zoom saat hover */
        }

        .btn-secondary {
            background-color: #6c757d; /* Warna abu-abu untuk tombol batal */
            border: none; /* Menghapus border */
            padding: 12px 25px; /* Padding yang lebih baik */
            border-radius: 5px; /* Sudut yang lebih halus */
            color: white; /* Teks putih */
            font-size: 1.1rem; /* Ukuran font yang lebih besar */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Bayangan lembut */
            transition: background-color 0.3s, transform 0.3s; /* Efek transisi */
        }

        .btn-secondary:hover {
            background-color: #5a6268; /* Warna lebih gelap saat hover */
            transform: scale(1.05); /* Efek zoom saat hover */
        }

        .img-fluid {
            max-width: 100%; /* Memastikan gambar responsif */
            height: auto; /* Menjaga rasio aspek */
            border-radius: 10px; /* Sudut yang lebih halus */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Bayangan lembut */
        }

        .badge {
            margin-right: 5px; /* Jarak antar badge */
            background-color: #007bff; /* Warna biru untuk badge */
            color: white; /* Teks putih */
        }

        .coffee-shop-name {
            font-size: 1.5rem; /* Ukuran font yang lebih besar */
            color: #fff; /* Teks putih */
            background-color: #e63946; /* Warna latar belakang */
            border-radius: 5px; /* Sudut yang lebih halus */
            padding: 10px; /* Padding yang lebih baik */
            display: inline-block; /* Agar padding berfungsi dengan baik */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Bayangan lembut */
        }
    </style>
</head>
<body>
    <div class="content">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">Konfirmasi Penghapusan Coffee Shop</h3>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="alert alert-warning">
                            <h5><i class="icon fas fa-exclamation-triangle"></i> Perhatian!</h5>
                            Apakah Anda yakin ingin menghapus data coffee shop berikut?
                        </div>

                        <div class="card card-primary card-outline mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>Nama Coffee Shop:</strong>
                                        <p class="coffee-shop-name">
                                            <i class="fas fa-coffee"></i> <?= htmlspecialchars($coffee_shop->nama_coffee_shop) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <form action="<?= site_url('coffeeshop/hapus/' . $coffee_shop->id) ?>" method="post">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                                <a href="<?= site_url('coffeeshop') ?>" class="btn btn-secondary ml-2">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
