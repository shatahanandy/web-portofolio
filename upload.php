<?php

include "koneksi.php";

/* ================= CEGAH AKSES LANGSUNG ================= */

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: unggah.php");
    exit;
}

/* ================= AMBIL DATA ================= */

$judul = $_POST['judul'];
$kategori = $_POST['kategori'];

$namaFile = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];
$error = $_FILES['foto']['error'];
$size = $_FILES['foto']['size'];

/* ================= VALIDASI ================= */

if($error !== 0){
    die("Upload gagal!");
}

if(empty($namaFile)){
    die("File belum dipilih!");
}

$ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

$allowed = ['jpg', 'jpeg', 'png', 'webp'];

if(!in_array($ext, $allowed)){
    die("Format file tidak didukung!");
}

if($size > 5000000){
    die("Ukuran file terlalu besar!");
}

/* ================= NAMA UNIK ================= */

$namaBaru = time() . "_" . uniqid() . "." . $ext;

/* ================= CEK FOLDER ================= */

if(!is_dir("uploads")){
    mkdir("uploads", 0777, true);
}

/* ================= PATH ================= */

$folder = "uploads/" . $namaBaru;

/* ================= UPLOAD ================= */

if(move_uploaded_file($tmp, $folder)){

    $query = "
        INSERT INTO foto
        (judul, file_gambar, kategori_id)
        VALUES
        ('$judul', '$namaBaru', '$kategori')
    ";

    if(mysqli_query($conn, $query)){

        echo "
        <script>
            alert('Foto berhasil diupload!');
            window.location='gallery.php';
        </script>
        ";

    } else {

        echo 'Database gagal: ' . mysqli_error($conn);

    }

} else {

    echo "Gagal upload file!";

}

?>