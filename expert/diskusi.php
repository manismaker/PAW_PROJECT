<?php
include "../validasi/permission.php";
include "../config/koneksi.php";
include "../validasi/validasi_inputan.php";
// Mengambil seluruh data diskusi, tanggapan, dan tanggapan milik Expert yang sedang login
$semua_diskusi = selectAlldiskusi();
$semua_respon = selectAllrespon();
$id_user_login = $_SESSION['id'] ?? ($_SESSION['user_id'] ?? ($_SESSION['id_user'] ?? 0));
// Ambil khusus diskusi milik user yang sedang login untuk tabel bawah
$respon_saya = getResponByUser($id_user_login);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Diskusi - Aspirasi Daerah</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<div class="menu">
    <a href="dashboard.php">Dashboard</a>
    <a href="diskusi.php">Diskusi</a>
    <a href="profil.php">Profil</a>
    <a href="../logout.php">Logout</a>
</div>
<!-- Bagian utama halaman daftar diskusi dan tanggapan Expert -->
<div class="content">

    <h2>Daftar Diskusi</h2>
    <p>Lihat berbagai topik aspirasi masyarakat dan berikan tanggapan yang bermanfaat.</p>
    <!-- Menampilkan seluruh diskusi masyarakat beserta tanggapan yang diberikan Expert -->
    <div class="tabel-diskusi">
            <table>
            <tr>
                <th>No</th>
                <th>Judul Diskusi & Isi Diskusi</th>
                <th>Kategori</th>
                <th>Pengirim</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
            <?php
            $no = 1;
            if (!empty($semua_diskusi)):
                foreach ($semua_diskusi as $row):
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>
                    <!-- Aspirasi Client -->
                    <strong><?php echo htmlspecialchars($row['judul']); ?></strong>
                    <p>
                        <?php echo htmlspecialchars($row['isi_aspirasi']); ?>
                    </p>
                    <hr>
                        <?php foreach ($semua_respon as $row1): ?>
                            <?php if ($row1['id_diskusi'] == $row['id_diskusi']): ?>
                                <div>
                                    <strong>Tanggapan (<?php echo htmlspecialchars($row1['nama']); ?>):</strong>
                                    <!-- expert yang login doang yang bisa edit responnya sendiri -->
                                    <p>      
                                        <?= htmlspecialchars($row1['isi_respon']); ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    
                </td>
                <td><?php echo htmlspecialchars($row['nama_topik']); ?></td>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                <td>
                    <a href="tambah_respon.php?id_diskusi=<?= $row['id_diskusi'] ?>">Berikan Tanggapan</a>
                </td>
            </tr>
            <?php 
                endforeach; 
            else : 
            ?>
            <tr class="tengah">
                <td colspan="6" >Belum ada diskusi.</td>
            </tr>
            <?php endif; ?>
        </table>
    </div>

    <hr>
    <!-- Bagian daftar tanggapan yang telah dibuat oleh Expert yang sedang login -->
    <h2>Respon Saya</h2>
    <p>Daftar respon diskusi yang telah Anda buat.</p>
    <!-- Menampilkan tabel tanggapan milik Expert beserta tombol edit -->
    <div class="tabel-diskusi">
        <table>
            <tr>
                <th>No</th>
                <th>Tentang</th>
                <th>Isi Respon</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
            <?php 
            $no = 1;
            if (!empty($respon_saya)) :
                foreach ($respon_saya as $row) : 
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['judul']); ?></td>
                <td><?php echo htmlspecialchars($row['isi_respon']); ?></td>
                <td><?php echo htmlspecialchars($row['tgl_respon']); ?></td>
                <td>
                    <a href="edit_respon.php?id_respon=<?php echo $row['id_respon'] ?>">Edit</a>
                </td>
            </tr>
            <?php 
                endforeach; 
            else : 
            ?>
            <tr class="tengah">
                <td colspan="5">Belum ada respon.</td>
            </tr>
            <?php endif; ?>

        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>