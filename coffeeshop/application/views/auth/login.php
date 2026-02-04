<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right,rgb(6, 63, 69),rgb(0, 3, 5));
            min-height: 100vh; 
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Roboto', sans-serif;
        }

        .card {
            width: 100%; 
            max-width: 600px; 
            border: none;
            border-radius: 20px; 
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2); 
            opacity: 0.95; 
        }

        .card-header {
            background-color:rgb(0, 60, 69); 
            color: white;
            font-size: 2rem; 
            text-align: center;
            padding: 1.5rem;
            border-top-left-radius: 20px; 
            border-top-right-radius: 20px; 
        }

        .form-control {
            border-radius: 10px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            padding-left: 40px; /* Space for icon */
        }

        .form-control:focus {
            border-color: #667eea; 
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.5);
        }

        .form-group {
            position: relative;
        }

        .form-group i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
        }

        .btn-primary {
            background-color:rgb(0, 77, 76); 
            border-radius: 10px;
            padding: 15px; 
            font-size: 1.2rem; 
            transition: transform 0.2s ease, background-color 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px); 
            background-color:rgb(0, 0, 0); 
        }

        .alert {
            margin-bottom: 1rem; 
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
            color:rgb(255, 255, 255); 
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">Selamat Datang!</div>
                    <div class="card-body">
                        <?php if($this->session->flashdata('login_error')): ?>
                            <div class="alert alert-danger"><?= $this->session->flashdata('login_error') ?></div>
                        <?php endif; ?>


						    <!-- Menambahkan gambar di sini -->
						   <div class="text-center mb-3">
					        <img src="<?= base_url('assets/images/login-images-1.png') ?>" alt="Login Image" class="img-fluid" style="border-radius: 10px; max-height: 150px;">
						    </div>

                        <?= form_open('auth/login') ?>
                            <div class="form-group">
                                <i class="fas fa-user"></i>
                                <label for="username">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
                            </div>
                            <div class="form-group">
                                <i class="fas fa-lock"></i>
                                <label for="password">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                        <?= form_close() ?>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <a href="#!" class="text-muted">Lupa Password?</a>
                </div>
                <div class="footer-text">
                    &copy; <?= date("Y") ?> Charta Studio & coffee
                </div>
            </div>
        </div>
    </div>

    <!-- Script Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
