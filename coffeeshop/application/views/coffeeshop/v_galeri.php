<div class="content-gallery">
    <div class="card card-gallery animate__animated animate__fadeIn">
        <div class="card-header bg-gradient">
            <h3 class="card-title text-white">
                <i class="fas fa-images mr-2"></i>Galeri Coffee Shop
            </h3>
        </div>

        <div class="card-body">
            <div class="row gallery-grid">
                <?php if (!empty($gambar)): ?>
                    <?php foreach ($gambar as $item): ?>
                        <div class="col-sm-6 col-md-4 mb-4">
                            <div class="gallery-item card shadow-lg hover-effect">
                                <div class="image-container">
                                    <img src="<?= base_url('uploads/' . $item->gambar); ?>" 
                                         class="card-img-top gallery-image" 
                                         alt="Gambar Coffee Shop">
                                    <div class="image-overlay">
                                        <div class="overlay-content">
                                            <a href="<?= site_url('coffeeshop/edit/' . $item->id); ?>" 
                                               class="btn btn-light btn-edit">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title"><?= htmlspecialchars($item->nama_coffee_shop); ?></h5>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-elegant text-center">
                            <i class="fas fa-folder-open mr-2"></i>
                            Tidak ada gambar yang tersedia di galeri
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .content-gallery {
        background-color: #f8f9fa;
        padding: 20px;
    }

    .card-gallery {
        border-radius: 12px;
        overflow: hidden;
    }

    .bg-gradient {
        background: linear-gradient(45deg,rgb(0, 61, 71) 0%,rgb(0, 3, 7) 100%);
    }

    .card-title {
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .gallery-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .gallery-item {
        transition: all 0.3s ease;
        border-radius: 10px;
        overflow: hidden;
    }

    .image-container {
        position: relative;
        overflow: hidden;
    }

    .gallery-image {
        height: 250px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .image-container:hover .image-overlay {
        opacity: 1;
    }

    .image-container:hover .gallery-image {
        transform: scale(1.1);
    }

    .btn-edit {
        background-color: white;
        color:rgb(4, 101, 114);
        border-radius: 20px;
        padding: 8px 15px;
        font-weight: 600;
    }

    .alert-elegant {
        background-color: #f0f4ff;
        border: 1px solid #b3d0ff;
        color:rgb(1, 11, 5);
    }

    @media (max-width: 768px) {
        .gallery-image {
            height: 200px;
        }
    }

	.card-body {
    padding: 10px;
}

.card-title {
    font-size: 1.1rem; /* Ukuran font untuk nama coffee shop */
    margin: 0; /* Menghilangkan margin default */
}
</style>

<!-- Tambahkan library Font Awesome dan Animate.css di head -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
