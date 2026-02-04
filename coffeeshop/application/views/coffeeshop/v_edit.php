<div class="content">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Edit Data Coffee Shop</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <?php echo form_open_multipart('coffeeshop/edit/' . $coffee_shop->id); ?>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-7">
                    <!-- Peta -->
                    <div id="map" style="width: 100%; height: 600px;"></div>
                    <!-- End Peta -->
                </div>

                <div class="col-sm-5">
                    <!-- Notifikasi pesan validasi -->
                    <?php
                    echo validation_errors('<div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="icon fas fa-ban"></i> ', '</div>');

                    // Notifikasi gagal upload
                    if (isset($error_upload)) {
                        echo '<div class="alert alert-warning alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="icon fas fa-exclamation-triangle"></i> ' . $error_upload . '</div>';
                    }

                    // Notifikasi sukses simpan data
                    if ($this->session->flashdata('sukses')) {
                        echo '<div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="icon fas fa-check"></i> ';
                        echo $this->session->flashdata('sukses');
                        echo '</div>';
                    }
                    ?>

                    <div class="form-group">
                        <label>Nama Coffee Shop</label>
                        <input type="text" name="nama_coffee_shop" value="<?= set_value('nama_coffee_shop', $coffee_shop->nama_coffee_shop) ?>" class="form-control" placeholder="Nama Coffee Shop">
                        <input type="hidden" name="denah_geojson" id="denah_geojson" value='<?= $coffee_shop->denah_geojson; ?>'>
                    </div>
                    <div class="form-group">
                        <label>Alamat Coffee Shop</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= set_value('alamat', $coffee_shop->alamat) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" class="form-control" placeholder="Nomor Telepon" value="<?= set_value('nomor_telepon', $coffee_shop->nomor_telepon) ?>">
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Email" value="<?= set_value('email', $coffee_shop->email) ?>">
                    </div>

                    <div class="form-group">
                        <label>Jam Operasional</label>
                        <input type="text" name="jam_operasional" class="form-control" placeholder="Contoh: 08:00-22:00" value="<?= set_value('jam_operasional', $coffee_shop->jam_operasional) ?>">
                    </div>

                    <div class="form-group">
                        <label>Nama Pemilik</label>
                        <input type="text" name="pemilik_coffee_shop" class="form-control" placeholder="Nama Pemilik" value="<?= set_value('pemilik_coffee_shop', $coffee_shop->pemilik_coffee_shop) ?>">
                    </div>

                    <div class="form-group">
                        <label>Menu Tersedia</label>
                        <div>
                            <label>
                                <input type="checkbox" name="menu[]" value="minuman coffee" <?= in_array('minuman coffee', explode(',', $coffee_shop->menu)) ? 'checked' : '' ?>>
                                Minuman Coffee
                            </label>
                        </div>
                        <div>
                            <label>
                                <input type="checkbox" name="menu[]" value="minuman non coffee" <?= in_array('minuman non coffee', explode(',', $coffee_shop->menu)) ? 'checked' : '' ?>>
                                Minuman Non Coffee
                            </label>
                        </div>
                        <div>
                            <label>
                                <input type="checkbox" name="menu[]" value="makanan ringan" <?= in_array('makanan ringan', explode(',', $coffee_shop->menu)) ? 'checked' : '' ?>>
                                Makanan Ringan
                            </label>
                        </div>
                        <div>
                            <label>
                                <input type="checkbox" name="menu[]" value="makanan berat" <?= in_array('makanan berat', explode(',', $coffee_shop->menu)) ? 'checked' : '' ?>>
                                Makanan Berat
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Warna Denah</label>
                        <div class="input-group my-colorpicker2">
                            <input type="text" name="warna" class="form-control" value="<?= set_value('warna', $coffee_shop->warna) ?>">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-square"></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Ganti Gambar</label>
                        <input type="file" name="gambar" class="form-control">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="reset" class="btn btn-warning">Reset</button>
                    </div>
                    <div class="form-group">
                        <label>Latitude</label>
                        <input type="text" name="latitude" id="latitude" class="form-control" placeholder="Latitude" value="<?= set_value('latitude', $coffee_shop->latitude) ?>" required readonly>
                    </div>

                    <div class="form-group">
                        <label>Longitude</label>
                        <input type="text" name="longitude" id="longitude" class="form-control" placeholder="Longitude" value="<?= set_value('longitude', $coffee_shop->longitude) ?>" required readonly>
                    </div>
                </div>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>

<!-- CSS for Leaflet and Draw plugin -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

<!-- JavaScript for Leaflet and Draw plugin -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
    // Inisialisasi peta
    var map = L.map('map').setView([-0.2594623472407534, 100.62801418157335], 15);

    // Layer dasar
    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Layer untuk menyimpan hasil gambar
    var drawnItems = new L.FeatureGroup().addTo(map);

    // Tambahkan polygon atau geoJSON yang sudah ada
    var geojsonData = <?= $coffee_shop->denah_geojson ? $coffee_shop->denah_geojson : '{}' ?>;
    if (geojsonData && Object.keys(geojsonData).length > 0) {
        L.geoJSON(geojsonData, {
            style: function (feature) {
                return { color: '<?= $coffee_shop->warna ?? "#bada55" ?>' };
            },
            onEachFeature: function (feature, layer) {
                drawnItems.addLayer(layer);
            }
        });

        // Sesuaikan tampilan peta ke area polygon yang ada
        map.fitBounds(drawnItems.getBounds());
    }

    // Kontrol untuk menggambar dan mengedit
    var drawOptions = {
        position: 'topleft',
        draw: {
            polyline: false,
            marker: false,
            circle: false,
            circlemarker: false,
            polygon: {
                allowIntersection: false,
                shapeOptions: {
                    color: '<?= $coffee_shop->warna ?? "#bada55" ?>',
                    weight: 3
                }
            },
            rectangle: {
                shapeOptions: {
                    color: '<?= $coffee_shop->warna ?? "#bada55" ?>'
                }
            }
        },
        edit: {
            featureGroup: drawnItems,
            remove: true
        }
    };

    var drawControl = new L.Control.Draw(drawOptions);
    map.addControl(drawControl);

    // Event handler ketika bentuk dibuat
    map.on('draw:created', function (e) {
        var layer = e.layer;
        drawnItems.addLayer(layer);
        updateGeoJSON();
    });

    // Event handler ketika bentuk diedit
    map.on('draw:edited', function (e) {
        updateGeoJSON();
    });

    // Event handler ketika bentuk dihapus
    map.on('draw:deleted', function () {
        updateGeoJSON();
    });

    // Fungsi untuk memperbarui GeoJSON
    function updateGeoJSON() {
        var geoData = drawnItems.toGeoJSON();
        document.getElementById('denah_geojson').value = JSON.stringify(geoData);
    }

    // Tambahkan skala ke peta
    L.control.scale({ imperial: false }).addTo(map);

    // Colorpicker untuk mengganti warna denah
    $(function () {
        $('.my-colorpicker2').colorpicker();

        $('.my-colorpicker2').on('colorpickerChange', function (event) {
            var color = event.color.toString();
            $('.my-colorpicker2 .fa-square').css('color', color);

            // Perbarui opsi warna pada kontrol gambar
            drawOptions.draw.polygon.shapeOptions.color = color;
            drawOptions.draw.rectangle.shapeOptions.color = color;

            // Perbarui warna pada layer yang sudah ada
            drawnItems.eachLayer(function (layer) {
                if (layer.setStyle) {
                    layer.setStyle({color: color});
                }
            });

            // Refresh kontrol
            map.removeControl(drawControl);
            drawControl = new L.Control.Draw(drawOptions);
            map.addControl(drawControl);
        });
    });

    // Update GeoJSON saat halaman dimuat
    updateGeoJSON();
</script>

