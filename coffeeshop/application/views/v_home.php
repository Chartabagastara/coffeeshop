<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Leaflet</title>
    
    <!-- Load Leaflet CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/leaflet/leaflet.css') ?>">
    
	<style>
    /* Global Styles */
    html, body {
        height: 100%; /* Pastikan html dan body mengisi seluruh tinggi */
        margin: 0; /* Hapus margin default */
        padding: 0; /* Hapus padding default */
    }

    body {
        font-family: 'Arial', sans-serif;
        background-color: #f8f9fa; /* Warna latar belakang */
        color: #333; /* Warna teks umum */
    }

    header {
        text-align: center;
        margin-bottom: 20px;
        background: linear-gradient(to right, rgb(6, 73, 87), rgb(0, 3, 3)); /* Gradasi dari warna pertama ke warna kedua */
        color: white; /* Warna teks header */
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    h1 {
        margin: 0;
        font-size: 2.5em;
    }

    h2 {
        margin: 10px 0 0;
        font-size: 1.5em;
    }

    /* Ubah tinggi peta di sini */
    #map {
        height: 500px; /* Atur tinggi peta sesuai kebutuhan */
        width: 100%;
        margin-bottom: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .coffee-shop-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        padding: 20px;
    }

    .coffee-shop-card {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        padding: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .coffee-shop-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .coffee-shop-card h3 {
        margin-top: 0;
        color: rgb(6, 73, 87); /* Warna judul coffee shop */
        font-size: 1.2em;
    }

    .coffee-shop-card p {
        color: #666;
        margin-bottom: 10px;
    }

    .detail-button {
        display: inline-block;
        background-color: #28a745; /* Warna hijau */
        color: white;
        padding: 8px 12px;
        border-radius: 5px; /* Sudut membulat */
        text-decoration: none;
        transition: background-color 0.3s ease;
    }

    .detail-button:hover {
        background-color: #218838; /* Warna hijau lebih gelap saat hover */
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .coffee-shop-list {
            grid-template-columns: 1fr; /* Satu kolom pada layar kecil */
        }
    }
</style>
</head>
<body>
    <header>
        <h1>Coffee Shop Payakumbuh</h1>
        <h2><?= $title ?></h2>
    </header>
    <main>
        <div id="map"></div>
        <div class="coffee-shop-list">
            <?php foreach ($coffee_shops as $shop): ?>
                <div class="coffee-shop-card">
                    <h3><?= $shop->nama_coffee_shop ?></h3>
                    <p><?= $shop->alamat ?></p>
                    <a href="<?= site_url('coffeeshop/detail/'.$shop->id) ?>" class="detail-button">Lihat Detail</a>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- Load Leaflet JS -->
    <script src="<?= base_url('assets/leaflet/leaflet.js') ?>"></script>
    <script>
    // Inisialisasi peta
    const map = L.map('map').setView([-0.22406487388201618, 100.63163639621656], 13);

    // Tambahkan tile layer (peta dasar)
    L.tileLayer(' https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Data coffee shops dari PHP
    const coffeeShops = <?= json_encode($coffee_shops); ?>;

    coffeeShops.forEach(shop => {
        // Asumsikan data memiliki properti latitude dan longitude
        const marker = L.marker([shop.latitude, shop.longitude]).addTo(map);
        marker.bindPopup(`
            <strong>${shop.nama_coffee_shop}</strong><br>
            ${shop.alamat}<br>
            <a href ="<?= site_url('coffeeshop/detail/') ?>${shop.id}">Lihat Detail</a>
        `).openPopup();
    });

    // Tambahkan event listener untuk klik pada peta
    map.on('click', (e) => {
        const { lat, lng } = e.latlng;
        L.popup()
            .setLatLng([lat, lng])
            .setContent(`Anda mengklik di: ${lat.toFixed(4)}, ${lng.toFixed(4)}`)
            .openOn(map);
    });
    </script>

</body>
</html>
