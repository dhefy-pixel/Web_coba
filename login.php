<?php
// ===================== FILE LOGIN USER =====================

// session_start() = memulai session (penyimpanan data di server antar halaman)
// Wajib dipanggil di awal sebelum output apapun
session_start();

// Jika user sudah login (session 'user' ada), langsung redirect ke produk.php
if (isset($_SESSION['user'])) {
    header('Location: produk.php');
    exit;
}

// include_once = menyertakan file koneksi database ($dbh)
include_once 'koneksi.php';

// Variabel untuk menyimpan pesan error
$error = '';

// isset($_POST['login']) = mengecek apakah tombol "Login" ditekan
if (isset($_POST['login'])) {
    // htmlspecialchars() = mengubah karakter khusus HTML agar aman ditampilkan
    // strip_tags() = menghapus tag HTML dari input (keamanan)
    $email = strip_tags($_POST['email']);
    $sandi = $_POST['sandi']; // password tidak perlu strip_tags (akan di-hash)

    // Query untuk mencari user berdasarkan email
    // Prepared Statement: ? akan diisi dengan nilai email
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$email]);

    // fetch() = mengambil satu baris data hasil query
    // PDO::FETCH_ASSOC = hasil dalam bentuk array asosiatif (misal: $user['email'])
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Jika user ditemukan ($user bukan false)
    if ($user) {
        // password_verify() = membandingkan password input dengan hash di database
        // Parameter 1: password dari form ($sandi)
        // Parameter 2: hash yang tersimpan di database ($user['sandi'])
        if (password_verify($sandi, $user['sandi'])) {
            // Password cocok! Simpan data user ke session
            // $_SESSION bisa diakses di halaman manapun setelah session_start()
            $_SESSION['user'] = [
                'id'           => $user['id'],
                'nama_depan'   => $user['nama_depan'],
                'nama_belakang' => $user['nama_belakang'],
                'email'        => $user['email']
            ];

            // Redirect ke halaman produk.php
            header('Location: produk.php');
            exit;
        } else {
            // Password salah
            $error = "Password salah!";
        }
    } else {
        // Email tidak ditemukan di database
        $error = "Email tidak terdaftar!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h3 align="center">Login User</h3>

    <!-- Tampilkan pesan error jika ada -->
    <?php if (!empty($error)): ?>
        <p align="center" style="color: red; font-weight: bold;"><?= $error ?></p>
    <?php endif; ?>

    <!-- Form Login -->
    <!-- method="POST" = data dikirim secara tersembunyi -->
    <form method="POST" align="center">
        <table align="center" border="1" cellpadding="10" cellspacing="1">
            <tr>
                <td>Email</td>
                <td><input type="email" name="email" required></td>
                <!-- type="email" = validasi otomatis format email -->
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="sandi" required></td>
                <!-- type="password" = karakter yang diketik akan disembunyikan -->
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <button type="submit" name="login">Login</button>
                </td>
            </tr>
        </table>
    </form>

    <!-- Link ke halaman lain -->
    <p align="center">
        <a href="regis.php">Belum punya akun? Daftar di sini</a>
        <br>
        <a href="forgot.php">Lupa password?</a>
    </p>
</body>
</html>
