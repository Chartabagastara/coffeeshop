<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Coffee Shop</title>

    <!-- Tambahkan CSS Global -->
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

    <!-- Tambahkan CSS untuk Leaflet dan Draw plugin -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
</head>
<body>

<div class="content">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Detail Coffee Shop</h3>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-sm-7">
                    <!-- Peta -->
                    <div class="card">
                        <div class="card-header">
                    		Lokasi Coffee Shop</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="map" style="width: 100%; height: 600px;"></div>
                        </div>
                    </div>
                    <!-- End Peta -->
                </div>

                <div class="col-sm-5">
                    <!-- Coffee Shop Details -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?= $coffee_shop->nama_coffee_shop; ?></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <td>Nama Coffee Shop</td>
                                    <td>:</td>
                                    <td><?= $coffee_shop->nama_coffee_shop; ?></td>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                    <td>:</td>
                                    <td><?= $coffee_shop->alamat; ?></td>
                                </tr>
                                <tr>
                                    <td>Nomor Telepon</td>
                                    <td>:</td>
                                    <td><?= $coffee_shop->nomor_telepon; ?></td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>:</td>
                                    <td><?= $coffee_shop->email; ?></td>
                                </tr>
                                <tr>
                                    <td>Jam Operasional</td>
                                    <td>:</td>
                                    <td><?= $coffee_shop->jam_operasional; ?></td>
                                </tr>
                                <tr>
                                    <td>Nama Pemilik</td>
                                    <td>:</td>
                                    <td><?= $coffee_shop->pemilik_coffee_shop; ?></td>
                                </tr>
                                <tr>
                                    <td>Menu Tersedia</td>
                                    <td>:</td>
                                    <td>
                                        <ul>
                                            <?php if (!empty($coffee_shop->menu)): ?>
                                                <?php foreach (explode(',', $coffee_shop->menu) as $menu_item): ?>
                                                    <li><?= htmlspecialchars($menu_item); ?></li>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <li>Tidak ada menu tersedia</li>
                                            <?php endif; ?>
                                        </ul>
                                    </td>
                                </tr>
                            </table>
                            <div class="form-group">
                                <label>Gambar Coffee Shop</label><br>
                                <?php if (!empty($coffee_shop->gambar)): ?>
                                    <img src="<?= base_url('uploads/' . $coffee_shop->gambar); ?>" alt="Gambar Coffee Shop" style="max-width: 50%; height: auto;">
                                <?php else: ?>
                                    <p>Tidak ada gambar tersedia</p>
                                <?php endif; ?>
                            </div>
                            <a href="<?= site_url('coffeeshop/edit/' . $coffee_shop->id); ?>" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i> Edit</a>
                        </div>
                    </div>
                    <!-- End Coffee Shop Details -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan JavaScript untuk Leaflet dan Draw plugin -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

<script>
    var gruplahan = L.layerGroup();
    var peta1 = L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
        attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
            '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
        id: 'mapbox/streets-v11'
    });

    var peta2 = L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
        attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
            '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
        id: 'mapbox/satellite-v9'
    });

    var peta3 = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    });

    var map = L.map('map', {
        center: [-1.974050, 100.888755], // Adjust this to the coffee shop's coordinates
        zoom: 15,
        layers: [peta3, gruplahan]
    });

    var baseLayers = {
        "Grayscale": peta1,
        "Satellite": peta2,
        "Streets": peta3
    };

    var overlays = {
        "Lahan": gruplahan,
    };

    L.control.layers(baseLayers, overlays).addTo(map);

    var lahan = L.geoJSON(<?= $coffee_shop->denah_geojson; ?>, {
        style: {
            color: 'white',
            dashArray: '3',
            lineCap: 'butt',
            lineJoin: 'miter',
            fillColor: '<?= $coffee_shop->warna ?>',
            fillOpacity: 1.0,
        },
    }).addTo(gruplahan);
    
    lahan.eachLayer(function(layer) {
        layer.bindPopup("Nama Coffee Shop: <?= $coffee_shop->nama_coffee_shop; ?></br>");
    });

    map.fitBounds(lahan.getBounds());
</script>
</body>
</html>
