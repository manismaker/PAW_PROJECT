<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Homepage - Aspirasi Daerah</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
    <!-- Memanggil file header dan navbar -->
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/navbar.php'; ?>
    <!-- Bagian banner halaman utama -->
    <div class="content">

        <div class="banner">
            <h2>Suarakan Aspirasi, Bangun Daerah!</h2>
            <p>Sampaikan pendapat, diskusikan permasalahan, dan berikan kontribusi untuk kemajuan daerah.</p>
            <a href="register.php" class="tombol">Mulai Berdiskusi</a>
        </div>

        
        <div class="informasi-home">
            <!-- Bagian informasi aplikasi dan kategori diskusi -->
            <div class="tentang">
                <h2>Tentang Aspirasi Daerah</h2>
                <p>Aspirasi Daerah merupakan platform forum diskusi yang memberikan ruang bagi masyarakat untuk menyampaikan aspirasi, bertukar pendapat, dan membahas berbagai permasalahan terkait kebijakan publik.</p>

                <p>Melalui platform ini, masyarakat dapat membuat topik diskusi dan mendapatkan tanggapan dari para Expert sehingga tercipta diskusi yang informatif dan bermanfaat.</p>
            </div>

            <div class="kategori-home">
                <h2>Kategori Diskusi</h2>
                <p>Bidang yang dapat menjadi bahan diskusi masyarakat:</p>

                <ul class="list-kategori">
                    <li>Pendidikan</li>
                    <li>Kesehatan</li>
                    <li>Infrastruktur</li>
                    <li>Ekonomi</li>
                </ul>

                <a href="kategori.php" class="link-kategori">Lihat Selengkapnya &rarr;</a>
            </div>

        </div>
        <!-- Bagian manfaat bergabung dengan forum Aspirasi Daerah -->
        <div class="diskusi-home">
            <h2>Mengapa Bergabung?</h2>

            <div class="manfaat">
                <div>
                    <h3>Berbagi Aspirasi</h3>
                    <p>Menyampaikan pendapat dan permasalahan yang terjadi di daerah.</p>
                </div>

                <div>
                    <h3>Bertukar Pendapat</h3>
                    <p>Berinteraksi dengan pengguna lain melalui forum diskusi.</p>
                </div>

                <div>
                    <h3>Mendapatkan Tanggapan</h3>
                    <p>Memperoleh tanggapan dan informasi dari Expert.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Memanggil file footer -->
    <?php include 'includes/footer.php'; ?>

    </body>
</html>