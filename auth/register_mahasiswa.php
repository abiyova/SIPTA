<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Menambahkan Font Awesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <style>
        /* Menambahkan gambar background */
        body {
            background-image: url('../dist/img/background.jpg'); /* Ganti dengan path yang sesuai jika perlu */
            background-size: cover; /* Agar gambar menutupi seluruh halaman */
            background-position: center; /* Memposisikan gambar di tengah */
            background-attachment: fixed; /* Agar gambar tetap di tempat saat di-scroll */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card mt-5">
                    <div class="card-header text-center">Registrasi Mahasiswa</div>
                    <div class="card-body">
                        <!-- Form Registrasi -->
                        <form action="proses_register.php" method="POST">
                            <div class="form-group mb-3">
                                <label for="nim">NIM</label>
                                <input type="text" class="form-control" id="nim" name="nim" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="nama">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="no_hp">No. HP</label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="password">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword" style="cursor: pointer;">
                                        <i class="fas fa-eye"></i> <!-- Ikon mata untuk password visibility -->
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Daftar</button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="login.php">Sudah punya akun? Login di sini</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.querySelector('#togglePassword');
        const passwordField = document.querySelector('#password');
        
        togglePassword.addEventListener('click', function () {
            // Toggle the type attribute
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            
            // Ubah ikon sesuai dengan keadaan password
            const icon = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash'; // Ikon mata terbuka dan tertutup
            this.innerHTML = `<i class="${icon}"></i>`; // Mengubah ikon
        });
    </script>
</body>
</html>