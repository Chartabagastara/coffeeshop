<div class="content">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Input Data Coffee Shop</h3>
        </div>

        <?php echo form_open_multipart('coffeeshop/add', ['method' => 'post']); ?>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-7">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Lokasi Coffee Shop</h3>
                        </div>
                        <div class="card-body">
                            <div id="map" style="width: 100%; height: 600px;"></div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-5">
                    <div class="form-group">
                        <label>Nama Coffee Shop</label>
                        <input type="text" name="nama_coffee_shop" class="form-control" placeholder="Nama Coffee Shop" value="<?= set_value('nama_coffee_shop') ?>" required>
                        <input type="hidden" name="denah_geojson" id="denah_geojson">
                    </div>
					<div class="form-group">
					<input type="hidden" name="latitude" id="latitude" class="form-control" placeholder="Latitude" value="<?= set_value('latitude') ?>" required readonly>
					</div>

					<div class="form-group">
						<input type="hidden" name="longitude" id="longitude" class="form-control" placeholder="Longitude" value="<?= set_value('longitude') ?>" required readonly>
					</div>

                    <div class="form-group">
                        <label>Alamat Coffee Shop</label>
                        <textarea name="alamat" class="form-control" rows="3" required><?= set_value('alamat') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Menu Tersedia</label>
                        <div>
                            <label>
                                <input type="checkbox" name="menu[]" value="minuman coffee">
                                Minuman Coffee
                            </label>
                        </div>
                        <div>
                            <label>
                                <input type="checkbox" name="menu[]" value="minuman non coffee">
                                Minuman Non Coffee
                            </label>
                        </div>
                        <div>
                            <label>
                                <input type="checkbox" name="menu[]" value="makanan ringan">
                                Makanan Ringan
                            </label>
                        </div>
                        <div>
                            <label>
                                <input type="checkbox" name="menu[]" value="makanan berat">
                                Makanan Berat
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" class="form-control" placeholder="Nomor Telepon" value="<?= set_value('nomor_telepon') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Email" value="<?= set_value('email') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Jam Operasional</label>
                        <input type="text" name="jam_operasional" class="form-control" placeholder="Contoh: 08:00-22:00" value="<?= set_value('jam_operasional') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Pemilik</label>
                        <input type="text" name="pemilik_coffee_shop" class="form-control" placeholder="Nama Pemilik" value="<?= set_value('pemilik_coffee_shop') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Warna Denah</label>
                        <div class="input-group my-colorpicker2">
                            <input type="text" name="warna" class="form-control">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-square"></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Gambar Coffee Shop</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>

                    <?php if (validation_errors()): ?>
                        <div class="alert alert-danger">
                            <?php echo validation_errors(); ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="reset" class="btn btn-warning">Reset</button>
                    </div>
                </div>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<!-- (Sisipkan script Leaflet dan colorpicker dari versi sebelumnya) -->
<!-- Tambahkan CSS untuk Leaflet dan Draw plugin -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

<!-- Tambahkan JavaScript untuk Leaflet dan Draw plugin -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
    // Inisialisasi peta
    var map = L.map('map').setView([-0.2594623472407534, 100.62801418157335], 15);

    // Base layers
    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var satellite = L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
        id: 'mapbox/satellite-v9',
        attribution: '© Mapbox'
    });

    // Layer group untuk menyimpan gambar
    var drawnItems = new L.FeatureGroup().addTo(map);

    // Opsi untuk kontrol gambar
    var drawOptions = {
        position: 'topleft',
        draw: {
            polyline: {
                shapeOptions: {
                    color: '#f357a1',
                    weight: 3
                }
            },
            polygon: {
                allowIntersection: false,
                drawError: {
                    color: '#e1e100',
                    message: '<strong>Error:</strong> Bentuk polygon tidak boleh berpotongan!'
                },
                shapeOptions: {
                    color: '#bada55'
                }
            },
            circle: false,
            rectangle: {
                shapeOptions: {
                    clickable: false
                }
            },
            marker: {
                icon: new L.Icon.Default()
            }
        },
        edit: {
            featureGroup: drawnItems,
            remove: true
        }
    };

    // Tambahkan kontrol gambar ke peta
    var drawControl = new L.Control.Draw(drawOptions);
    map.addControl(drawControl);

    // Event handler untuk gambar yang dibuat
    map.on('draw:created', function(e) {
        var layer = e.layer;
        drawnItems.addLayer(layer);
        updateGeoJSON();

        if (layer instanceof L.Polygon || layer instanceof L.Rectangle) {
            var area = L.GeometryUtil.geodesicArea(layer.getLatLngs()[0]);
            var readableArea = L.GeometryUtil.readableArea(area, true);
            layer.bindPopup(`Area: ${readableArea}`).openPopup();
        }
    });

    // Event handler untuk edit
    map.on('draw:edited', function(e) {
        updateGeoJSON();
        e.layers.eachLayer(function(layer) {
            if (layer instanceof L.Polygon) {
                var area = L.GeometryUtil.geodesicArea(layer.getLatLngs()[0]);
                var readableArea = L.GeometryUtil.readableArea(area, true);
                layer.bindPopup(`Area: ${readableArea}`).openPopup();
            }
        });
    });

    // Event handler untuk hapus
    map.on('draw:deleted', function() {
        updateGeoJSON();
    });

    // Fungsi untuk update GeoJSON
    function updateGeoJSON() {
        var geoData = drawnItems.toGeoJSON();
        document.getElementById('denah_geojson').value = JSON.stringify(geoData);
    }

    // Tambahkan kontrol pencarian lokasi
    var geocoder = L.Control.geocoder({
        defaultMarkGeocode: false
    }).on('markgeocode', function(e) {
        var latlng = e.geocode.center;
        L.marker(latlng).addTo(map).bindPopup(e.geocode.name).openPopup();
        map.setView(latlng, 16);
    }).addTo(map);

    // Lokasi pengguna
    map.locate({ setView: true, maxZoom: 16 });

    function onLocationFound(e) {
        var radius = e.accuracy;
        L.marker(e.latlng).addTo(map).bindPopup("Lokasi Anda").openPopup();
        L.circle(e.latlng, radius).addTo(map);
    }

    function onLocationError(e) {
        console.log(e.message);
    }

    map.on('locationfound', onLocationFound);
    map.on('locationerror', onLocationError);

    // Tambahkan skala
    L.control.scale({ imperial: false }).addTo(map);

</script>

<!-- Tambahkan untuk colorpicker dan input lainnya -->
<script>
    // Inisialisasi colorpicker
    $('.my-colorpicker2').colorpicker();

    // Update warna icon saat colorpicker berubah
    $('.my-colorpicker2').on('colorpickerChange', function(event) {
        var color = event.color.toString();
        $('.my-colorpicker2 .fa-square').css('color', color);
        drawOptions.draw.polygon.shapeOptions.color = color;
        drawOptions.draw.rectangle.shapeOptions.color = color;
        drawOptions.draw.polyline.shapeOptions.color = color;
    });
</script>
<script>
    // Event untuk menangkap klik pada peta
    map.on('click', function(e) {
        // Hapus marker yang ada sebelumnya
        drawnItems.clearLayers();
        
        // Tambahkan marker baru
        var marker = L.marker(e.latlng).addTo(drawnItems);
        
        // Update nilai input latitude dan longitude
        document.getElementById('latitude').value = e.latlng.lat.toFixed(8);
        document.getElementById('longitude').value = e.latlng.lng.toFixed(8);
        
        // Tambahkan popup ke marker
        marker.bindPopup("Lokasi Coffee Shop").openPopup();
    });
</script>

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

    .card-title {
        display: flex;
        align-items: center;
    }

    .card-title i {
        margin-right: 10px;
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

    /* Checkbox Styles */
    .form-group div label {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        font-weight: normal;
        color: #495057;
    }

    .form-group div label input[type="checkbox"] {
        margin-right: 10px;
        accent-color:rgb(11, 0, 22);
    }

    /* Color Picker Styles */
    .my-colorpicker2 .input-group-text {
        background-color: #f1f3f5;
        border-left: none;
    }

    .my-colorpicker2 .fas {
        color:rgb(5, 1, 9);
    }

    /* File Input Styles */
    .custom-file-input:lang(en)::after {
        content: "Pilih Gambar";
    }

    .custom-file-input:lang(en)::before {
        content: "Jelajahi";
    }

    /* Button Styles */
    .btn-primary {
        background-color:rgb(2, 54, 55);
        border-color:rgb(2, 61, 64);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color:rgb(10, 1, 18);
        border-color:rgb(4, 0, 7);
    }

    .btn-warning {
        background-color:rgb(255, 7, 7);
        border-color:rgb(255, 7, 7);
        color: white;
    }

    .btn-warning:hover {
        background-color: #e0a800;
        border-color: #e0a800;
    }

    /* Map Styles */
    #map {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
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

        #map {
            height: 300px !important;
        }
    }

    /* Hover Effects */
    input[type="file"]:hover,
    .form-control:hover,
    .btn:hover {
        transform: translateY(-2px);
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
