<?php

include "koneksi.php";

/* ================= PROSES CONTACT ================= */

if(isset($_POST['kirim'])){

    // ambil data & amankan
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subjek = mysqli_real_escape_string($conn, $_POST['subjek']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    // validasi sederhana
    if(
        empty($nama) ||
        empty($email) ||
        empty($pesan)
    ){

        echo "
        <script>
            alert('Nama, email, dan pesan wajib diisi!');
        </script>
        ";

    } else {

        // query insert
        $query = "
            INSERT INTO contact
            (nama, email, subjek, telepon, pesan)

            VALUES

            ('$nama', '$email', '$subjek', '$telepon', '$pesan')
        ";

        // eksekusi
        if(mysqli_query($conn, $query)){

            echo "
            <script>
                alert('Pesan berhasil dikirim!');
                window.location='contact.php';
            </script>
            ";

        } else {

            echo "
            <script>
                alert('Pesan gagal dikirim!');
            </script>
            ";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Contact - RuangPandang</title>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="bootstrap-4.6.2-dist/css/bootstrap.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- ICON -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom">

    <!-- LOGO -->
    <a class="navbar-brand brand-logo" href="index.php#hero">

        <img src="img/rp2.png" alt="RuangPandang Logo">

        <span>RuangPandang</span>

    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#navMenu">

        <span class="navbar-toggler-icon"></span>

    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="navMenu">

        <ul class="navbar-nav ml-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    Home
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="gallery.php">
                    Gallery
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="unggah.php">
                    Upload
                </a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="contact.php">
                    Contact
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="index.php#about">
                    About
                </a>
            </li>

        </ul>

    </div>

</nav>


<!-- ================= CONTACT ================= -->
<section id="contact" class="contact-section">

    <div class="contact-container">

        <!-- TITLE -->
        <div class="contact-title">

            <span>RuangPandang</span>

            <h2>
                Mari berbincang <br>
                bersama kami
            </h2>

        </div>

        <!-- FORM -->
        <form method="POST" class="contact-form">

            <!-- ROW -->
            <div class="contact-row">

                <input type="text"
                       name="nama"
                       placeholder="Nama kamu">

                <input type="email"
                       name="email"
                       placeholder="Email">

            </div>

            <!-- ROW -->
            <div class="contact-row">

                <input type="text"
                       name="subjek"
                       placeholder="Subjek">

                <input type="text"
                       name="telepon"
                       placeholder="Nomor Telepon">

            </div>

            <!-- MESSAGE -->
            <textarea name="pesan"
                      placeholder="Tulis pesanmu di sini"></textarea>

            <!-- BUTTON -->
            <button type="submit" name="kirim">

                Kirim Pesan

            </button>

        </form>

    </div>

</section>

<!-- ================= BOOTSTRAP JS ================= -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>