<?php
// Memuat file konfigurasi koneksi database (menggunakan PDO)
require __DIR__ . "/../config/koneksi.php";

// =========================================================================
// BAGIAN 1: FUNGSI VALIDASI INPUT FORM
// =========================================================================

/**
 * Validasi input nama lengkap: wajib diisi, hanya huruf/spasi, panjang 6-100 karakter.
 */
function nama_lengkap(&$errors, $field_list, $field_name){
    $pola = "/^[a-zA-Z\s]+$/"; // Regex: hanya huruf kecil, huruf besar, dan spasi

    if(!isset($field_list[$field_name]) || empty($field_list[$field_name])){
        $errors[$field_name] = "Nama lengkap harus diisi";
    }else if(!preg_match($pola, $field_list[$field_name])){
        $errors[$field_name] = "Nama lengkap hanya boleh berisi huruf";
    }else if(strlen($field_list[$field_name]) < 6 || strlen($field_list[$field_name]) > 100){
        $errors[$field_name] = "Nama lengkap harus terdiri dari 6-100 karakter";
    }
}

/**
 * Validasi input email: wajib diisi dan harus sesuai format standar email.
 */
function email(&$errors, $field_list, $field_name){
    if(!isset($field_list[$field_name]) || empty($field_list[$field_name])){
        $errors[$field_name] = "Email harus diisi";
    }else if(!filter_var($field_list[$field_name], FILTER_VALIDATE_EMAIL)){
        $errors[$field_name] = "Format email tidak valid";
    }
}

/**
 * Validasi nomor telepon: wajib diisi, hanya angka, panjang 10-13 digit.
 */
function no_telepon(&$errors, $field_list, $field_name){
    $pola = "/^[0-9]+$/"; // Regex: hanya angka 0-9

    if(!isset($field_list[$field_name]) || empty($field_list[$field_name])){
        $errors[$field_name] = "Nomor telepon harus diisi";
    }else if(!preg_match($pola, $field_list[$field_name])){
        $errors[$field_name] = "Nomor telepon hanya boleh berisi angka";
    }else if(strlen($field_list[$field_name]) < 10 || strlen($field_list[$field_name]) > 13){
        $errors[$field_name] = "Nomor telepon harus terdiri dari 10-13 digit";
    }
}

/**
 * Validasi username: wajib diisi, alfanumerik + underscore, panjang 5-20 karakter.
 */
function username(&$errors, $field_list, $field_name){
    $pola = "/^[a-zA-Z0-9_]+$/"; // Regex: huruf, angka, dan garis bawah (_)

    if(!isset($field_list[$field_name]) || empty($field_list[$field_name])){
        $errors[$field_name] = "Username harus diisi";
    }else if(!preg_match($pola, $field_list[$field_name])){
        $errors[$field_name] = "Username hanya boleh berisi huruf, angka, dan underscore";
    }else if(strlen($field_list[$field_name]) < 5 || strlen($field_list[$field_name]) > 20){
        $errors[$field_name] = "Username harus terdiri dari 5-20 karakter";
    }
}

/**
 * Validasi password: wajib diisi, hanya huruf dan angka, minimal 8 karakter.
 */
function password(&$errors, $field_list, $field_name){
    $pola = "/^[a-zA-Z0-9]+$/"; // Regex: hanya alfanumerik (tanpa simbol)

    if(!isset($field_list[$field_name]) || empty($field_list[$field_name])){
        $errors[$field_name] = "Password harus diisi";
    }else if(!preg_match($pola, $field_list[$field_name])){
        $errors[$field_name] = "Password hanya boleh berisi huruf dan angka";
    }else if(strlen($field_list[$field_name]) < 8){
        $errors[$field_name] = "Password minimal terdiri dari 8 karakter";
    }
}

/**
 * Validasi pilihan role/jenis akun: hanya boleh bernilai 'expert' atau 'client'.
 */
function role(&$errors, $field_list, $field_name){
    if(!isset($field_list[$field_name]) || !in_array($field_list[$field_name], ['expert', 'client'])){
        $errors[$field_name] = "Silakan pilih jenis akun";
    }
}

/**
 * Validasi alamat: memastikan kolom alamat tidak kosong.
 */
function alamat(&$errors, $field_list, $field_name){
    if(!isset($field_list[$field_name]) || empty($field_list[$field_name])){
        $errors[$field_name] = "Alamat harus diisi";
    }
}

/**
 * Validasi isi tanggapan/respon: tidak boleh kosong atau hanya berisi spasi.
 */
function validateTanggapan(&$error, $tanggapan){
    global $dbc;
    if(!isset($tanggapan) || empty(trim($tanggapan))){
        $error['isi_respon'] = "Tanggapan harus diisi";
    }
}

// =========================================================================
// BAGIAN 2: FUNGSI MENGAMBIL DATA (READ / SELECT)
// =========================================================================

/**
 * Mengambil seluruh data pengguna dari tabel user.
 */
function selectAll() {
    global $dbc;
    $statement = "SELECT * FROM user";
    $result = $dbc->query($statement);

    $rows = [];
    if ($result) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Mengambil seluruh data respon beserta nama pengguna yang memberikan respon (JOIN).
 */
function selectAllrespon() {
    global $dbc;
    $statement = "SELECT respon.*, user.nama FROM respon JOIN user ON respon.id_user = user.id_user ";
    $result = $dbc->query($statement);

    $rows = [];
    if ($result) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Mengambil seluruh data diskusi beserta nama topik dan nama pembuat diskusi (JOIN).
 */
function selectAlldiskusi() {
    global $dbc;
    $statement = "SELECT diskusi.*, topik.nama_topik, user.nama
                  FROM diskusi 
                  JOIN topik ON diskusi.id_topik = topik.id_topik
                  JOIN user ON diskusi.id_user = user.id_user";
    
    $result = $dbc->query($statement);

    $rows = [];
    if ($result) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Mengambil daftar semua topik atau kategori diskusi.
 */
function getTopik() {
    global $dbc;
    $statement = "SELECT * FROM topik";
    $result = $dbc->query($statement);

    $rows = [];
    if ($result) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Mengambil seluruh data user (fungsi serupa dengan selectAll).
 */
function getUser() {
    global $dbc;
    $statement = "SELECT * FROM user";
    $result = $dbc->query($statement);

    $rows = [];
    if ($result) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Mengambil daftar diskusi spesifik yang dibuat oleh user tertentu.
 */
function getDiskusiByUser($id_user) {
    global $dbc;
    $statement = $dbc->prepare("SELECT diskusi.*, topik.nama_topik 
                                FROM diskusi 
                                JOIN topik ON diskusi.id_topik = topik.id_topik 
                                WHERE diskusi.id_user = :id_user");
    $statement->execute(['id_user' => $id_user]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Mengambil daftar respon yang dibuat oleh user tertentu beserta judul diskusinya.
 */
function getResponByUser($id_user) {
    global $dbc;
    $statement = $dbc->prepare("SELECT respon.*, diskusi.judul
                                FROM respon
                                JOIN diskusi ON respon.id_diskusi = diskusi.id_diskusi 
                                WHERE respon.id_user = :id_user");
    $statement->execute(['id_user' => $id_user]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

// =========================================================================
// BAGIAN 3: FUNGSI TAMBAH & UBAH DATA (CREATE & UPDATE)
// =========================================================================

/**
 * Menyimpan topik diskusi baru ke database menggunakan prepared statement.
 */
function tambah_diskusi($judul, $isi_aspirasi, $id_topik, $id_user){
    global $dbc;
    $statement = $dbc->prepare("INSERT INTO diskusi (judul, isi_aspirasi, id_topik, id_user, tanggal) 
                                VALUES (:judul, :isi_aspirasi, :id_topik, :id_user, NOW())");
    
    // Binding parameter untuk mencegah SQL Injection
    $statement->bindValue(':judul', $judul);
    $statement->bindValue(':isi_aspirasi', $isi_aspirasi);
    $statement->bindValue(':id_topik', $id_topik);
    $statement->bindValue(':id_user', $id_user);

    return $statement->execute();
}

/**
 * Menambahkan tanggapan/respon baru pada suatu diskusi.
 */
function tambah_respon($isi_respon, $id_diskusi, $id_user){
    global $dbc;
    $statement = $dbc->prepare("INSERT INTO respon (isi_respon, id_diskusi, id_user, tgl_respon) 
                                VALUES (:isi_respon, :id_diskusi, :id_user, NOW())");

    $statement->bindValue(':isi_respon', $isi_respon);
    $statement->bindValue(':id_diskusi', $id_diskusi);
    $statement->bindValue(':id_user', $id_user);

    $result = $statement->execute();

    return $result;
}

/**
 * Memperbarui isi respon yang sudah ada berdasarkan ID respon.
 */
function update_respon($isi_respon, $id_diskusi, $id_user, $id_respon){
    global $dbc;
    $statement = $dbc->prepare("UPDATE respon 
                                SET isi_respon = :isi_respon, id_diskusi = :id_diskusi, id_user = :id_user, tgl_respon = NOW() 
                                WHERE id_respon = :id_respon");

    $statement->bindValue(':isi_respon', $isi_respon);
    $statement->bindValue(':id_diskusi', $id_diskusi);
    $statement->bindValue(':id_user', $id_user);
    $statement->bindValue(':id_respon', $id_respon);

    $result = $statement->execute();

    return $result;
}

/**
 * Memperbarui data profil pengguna dan mengarahkan ulang ke halaman profil.
 */
function update_profil($id_user, $nama_lengkap, $username, $email, $no_telepon, $alamat){
    global $dbc;
    $statement = $dbc->prepare("UPDATE user 
                                SET nama_lengkap = :nama_lengkap, nama = :username, email = :email, no_telepon = :no_telepon, alamat = :alamat 
                                WHERE id_user = :id_user");
    
    $statement->bindValue(':nama_lengkap', $nama_lengkap);
    $statement->bindValue(':username', $username);
    $statement->bindValue(':email', $email);
    $statement->bindValue(':no_telepon', $no_telepon);
    $statement->bindValue(':alamat', $alamat);
    $statement->bindValue(':id_user', $id_user);

    // Catatan: Sebaiknya $statement->execute() dijalankan sebelum header() redirect
    header("Location: profil.php?status=sukses");
    return $statement->execute();
}

?>