<?php
// 1. Definisikan username dan password yang benar (string yang ditentukan)
$valid_username = "friskila24";
$valid_password = "pemweb_modul6";

// Inisialisasi variabel untuk pesan hasil
$message = "";

// Cek apakah data sudah dikirim dari formulir menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data yang dikirim dari formulir
    // Fungsi isset() memastikan variabel ada sebelum digunakan
    // Fungsi htmlspecialchars() membersihkan input untuk keamanan
    $username = isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '';
    $password = isset($_POST['password']) ? htmlspecialchars($_POST['password']) : '';

    // 2. Lakukan Validasi Input di Sisi Server (PHP)
    if ($username === $valid_username && $password === $valid_password) {
        $message = "<h2 style='color: green;'>Login Berhasil!</h2><p>Selamat datang, $username. Anda telah sukses masuk ke sistem.</p>";
    } else {
        $message = "<h2 style='color: red;'>Login Gagal!</h2><p>Username atau Password salah. Silakan coba lagi.</p>";
    }

} else {
    // Jika file ini diakses langsung tanpa melalui formulir POST
    $message = "<h2 style='color: orange;'>Akses Tidak Langsung</h2><p>Silakan login melalui halaman <a href='login.html'>login.html</a>.</p>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Login</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f9; text-align: center; }
        .result-container { background-color: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; }
    </style>
</head>
<body>

    <div class="result-container">
        <?php 
            // Menampilkan pesan hasil validasi
            echo $message;
        ?>
    </div>

</body>
</html>