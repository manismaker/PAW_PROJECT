<?php

    // Memulai session untuk menyimpan informasi pengguna.
    session_start();

    // Menghubungkan program dengan database dan memanggil fungsi validasi input.
    include "config/koneksi.php";
    include "validasi/validasi_inputan.php";

    // Mengecek apakah pengguna sudah login.
    // Jika sudah, pengguna langsung diarahkan ke dashboard sesuai status akunnya.
    if(isset($_SESSION['login'])) {
        if($_SESSION['status'] === 'expert'){
            header("location: expert/dashboard.php");
            exit();
        } elseif($_SESSION['status'] === 'client'){
            header("location: client/dashboard.php");
            exit();
        }
    }

    // Menyiapkan variabel untuk menyimpan pesan error dan hasil validasi.
    $error1 = "";
    $error = [];

    // Mengecek apakah form dikirim menggunakan metode POST.
    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        // Mengambil semua data yang dikirim dari form pendaftaran.
        // Jika data tidak tersedia, maka nilainya menjadi string kosong.
        $nama_lengkap = $_POST['nama_lengkap'] ?? '';
        $email = $_POST['email'] ?? '';
        $telepon = $_POST['no_telepon'] ?? '';
        $username = $_POST['username'] ?? '';
        $passwd = $_POST['password'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $role = $_POST['role'] ?? '';

        // Memeriksa setiap input menggunakan fungsi validasi.
        // Jika input tidak sesuai aturan, error akan disimpan ke array $error.
        nama_lengkap($error, $_POST, 'nama_lengkap');
        email($error, $_POST, 'email');
        no_telepon($error, $_POST, 'no_telepon');
        username($error, $_POST, 'username');
        password($error, $_POST, 'password');
        role($error, $_POST, 'role');
        alamat($error, $_POST, 'alamat');

        // Jika terdapat error validasi, pendaftaran tidak dilanjutkan.
        if(!empty($error)){
            $error1 = "Daftar gagal, input dengan benar";

        // Jika semua input valid, lanjutkan proses menyimpan data.
        }else{

            // Mengubah password menjadi hash SHA-256 sebelum disimpan ke database.
            $hashPW = hash('sha256', $passwd);

            // try digunakan untuk menjalankan proses yang berpotensi mengalami error.
            try{

                // Menyiapkan query SQL untuk memasukkan data pengguna baru ke tabel user.
                $statement = $dbc->prepare("INSERT INTO user (nama, email, password, status, alamat, no_telepon, nama_lengkap) VALUES (:nama, :email, :password, :status, :alamat, :no_telepon, :nama_lengkap)");

                // Mengisi setiap placeholder query dengan data dari form.
                $statement->bindValue(':nama_lengkap', $nama_lengkap);
                $statement->bindValue(':nama', $username);
                $statement->bindValue(':email', $email);
                $statement->bindValue(':no_telepon', $telepon);
                $statement->bindValue(':password', $hashPW);
                $statement->bindValue(':status', $role);
                $statement->bindValue(':alamat', $alamat);

                // Menjalankan query untuk menyimpan data pengguna ke database.
                $statement->execute();

                // Jika pendaftaran berhasil, pengguna diarahkan ke halaman login.
                header("location: login.php");
                exit;

            // Menangani error jika proses penyimpanan ke database gagal.
            }catch(PDOException $ex){

                // Kode 23000 biasanya menandakan data melanggar aturan database,
                // misalnya username atau email yang sudah digunakan.
                if($ex->getCode() == 23000){
                    $error1 = "Email atau username sudah digunakan.";
                }else{
                    // Menampilkan pesan umum jika terjadi error lainnya.
                    $error1 = "Terjadi kesalahan sistem. Silakan coba beberapa saat lagi.";
                }

                // Menyimpan detail error ke log untuk diperiksa oleh programmer.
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
    <title>Daftar - Aspirasi Daerah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- Memanggil file header dan navbar -->   
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="content">
    <h2>Daftar Akun</h2>
    <p>Buat akun untuk bergabung dalam forum Aspirasi Daerah.</p>

    <span class="profil-error"><?= $error1?></span>
    <!-- Form pendaftaran akun pengguna -->
    <div class="form-daftar">
        <form method="POST" action="register.php">
            <table>            
                <tr>
                    <td>Nama Lengkap</td>
                    <td>
                        <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" value="<?= htmlspecialchars($nama_lengkap ?? '') ?>">
                        <br>
                        <span><?= $error['nama_lengkap'] ?? '' ?></span>
                    </td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td>
                        <input type="text" name="username" placeholder="Buat username" value="<?= htmlspecialchars($username ?? '') ?>">
                        <br>
                        <span><?= $error['username'] ?? '' ?></span>
                    </td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>
                        <input type="text" name="email" placeholder="Masukkan email" value="<?= htmlspecialchars($email ?? '') ?>">
                        <br>
                        <span><?= $error['email'] ?? '' ?></span>
                    </td>
                </tr>
                <tr>
                    <td>Nomor Telepon</td>
                    <td>
                        <input type="text" name="no_telepon" placeholder="Masukkan nomor telepon" value="<?= htmlspecialchars($telepon ?? '') ?>">
                        <br>
                        <span><?= $error['no_telepon'] ?? '' ?></span>
                    </td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td>
                        <input type="password" name="password" placeholder="Buat password">
                        <br>
                        <span><?= $error['password'] ?? '' ?></span>
                    </td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>
                        <textarea name="alamat" placeholder="Masukkan alamat"><?= htmlspecialchars($alamat ?? '') ?></textarea>
                        <br>
                        <span><?= $error['alamat'] ?? '' ?></span>
                    </td>
                </tr>
                <tr>
                    <td>Jenis Akun</td>
                    <td>
                        <select name="role">
                            <option value="">Pilih jenis akun</option>
                            <option value="client" <?= (isset($role) && $role == 'client') ? 'selected' : '' ?>>Client</option>
                            <option value="expert" <?= (isset($role) && $role == 'expert') ? 'selected' : '' ?>>Expert</option>
                        </select>
                        <br>
                        <span><?= $error['role'] ?? '' ?></span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit" name="daftar">Daftar</button>
                    </td>
                </tr>
            </table>
        </form>
        <!-- Menyediakan tautan menuju halaman login bagi pengguna yang sudah memiliki akun -->
        <p>Sudah memiliki akun?
            <a href="login.php">Login sekarang</a>
        </p>
    </div>
</div>
<!-- Memanggil file footer -->
<?php include 'includes/footer.php'; ?>

</body>
</html>