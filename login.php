<?php

session_start();

include "config/koneksi.php";
include "validasi/validasi_inputan.php";

// TUJUAN SUPAYA KETIKA SUDAH LOGIN, TIDAK BISA MEMBUKA LOGIN DAN REGISTER LAGI
// pengecekan yang login expert atau client
if(isset($_SESSION['login']) && $_SESSION['login'] === true) {
    
    // expert yang login maka di arahin ke lokasi dashboard expert
    if($_SESSION['status'] === 'expert'){
        header("location: expert/dashboard.php");
        exit();

    // client yang login maka di arahin ke lokasi dashboard client
    } elseif($_SESSION['status'] === 'client'){
        header("location: client/dashboard.php");
        exit();
    }
}

$error1 = "";
$error = [];
$username = "";
$passwd = "";

// ketika sudah klik login
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'] ?? '';
    $passwd = $_POST['password'] ?? '';

    // validasi username & password
    username($error, $_POST, 'username');
    password($error, $_POST, 'password');

    // jika ada eror dari hasil validasi
    if(!empty($error)){
        $error1 = "Login gagal, input dengan benar";

    // eksekusi jika tidak ada error
    }else{
        $hashPW = hash('sha256', $passwd);

        try{
            // query untuk mengambil semua data dari tabel user jika yang di inputkan sesuai dengan yang ada di database
            $statement = $dbc->prepare("SELECT * FROM user WHERE nama = :username AND password = :password");
            
            // bindValue is SQLINJECTION
            $statement->bindValue(':username', $username);
            $statement->bindValue(':password', $hashPW);

            $statement->execute();

            // hasil query di simpan di variabel $user
            $user = $statement->fetch(PDO::FETCH_ASSOC);

            // jika data di $user ada dan sesuai dengan yang ada di database
            if($user){
                // Simpan sesi login
                $_SESSION['login'] = true;
                $_SESSION['id'] = $user['id_user'];
                $_SESSION['user_lengkap'] = $user['nama_lengkap'];
                $_SESSION['status'] = $user['status'];

                // ARAHKAN SESUAI JENIS AKUN
                //jika yang login expert
                if($user['status'] === 'expert'){
                    header("location: expert/dashboard.php");
                    exit();

                //jika yang login client
                } elseif($user['status'] === 'client'){
                    header("location: client/dashboard.php");
                    exit();

                //jika tidak expert dan client
                }else{
                    $error1 = "Jenis akun tidak valid.";
                    session_unset();
                }

            // jika pasword yang di inputkan tidak sesuai denganyang ada di database
            } else {
                $error1 = "Username atau password salah.";
            }
        // catch berjalan saat try eror, atau bisa, catch berjalan ketika terjadi kesalahan pada pengambilan database
        } catch(PDOException $ex) {
            $error1 = "Terjadi kesalahan sistem. Silakan coba beberapa saat lagi.";
            error_log($ex->getMessage());
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Aspirasi Daerah</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <!-- Memanggil file header dan navbar -->
        <?php include 'includes/header.php'; ?>
        <?php include 'includes/navbar.php'; ?>
        <!-- Menampilkan judul dan informasi halaman login -->
        <div class="content">
            <h2>Login Pengguna</h2>
            <p>Silakan login untuk masuk ke akun Aspirasi Daerah.</p>

            <div class="form-login">
                <!-- Menampilkan pesan error jika proses login gagal -->
                <span><?= $error1 ?></span>
                <!-- Form login untuk memasukkan username dan password pengguna -->
                <form method="POST" action="login.php">
                    <table>
                        <tr>
                            <td>Username</td>
                            <td>
                                <input type="text" name="username" placeholder="Masukkan username" value="<?= htmlspecialchars($username) ?>">
                                <br>
                            </td>
                        </tr>
                        <tr>
                            <td>Password</td>
                            <td>
                                <input type="password" name="password" placeholder="Masukkan password">
                                <br>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <br>
                                <button type="submit" name="login">Login</button>
                            </td>
                        </tr>
                    </table>
                </form>
                <!-- Menyediakan tautan menuju halaman registrasi akun -->
                <p>Belum memiliki akun?
                    <a href="register.php">Daftar sekarang</a>
                </p>
            </div>
        </div>
        <!-- Memanggil file footer -->
        <?php include 'includes/footer.php'; ?>

    </body>
</html>
