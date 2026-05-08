<?php include 'koneksi.php'; ?>

<?php
    $status = ""; // WAJIB ADA

        if(isset($_POST['submit_upload'])){

            $judul = $_POST['judul'];
            $kategori = $_POST['kategori'];

            $namaFile = $_FILES['foto']['name'];
            $tmp = $_FILES['foto']['tmp_name'];

            if(isset($_GET['status'])){
            if($_GET['status'] == "success"){
                $status = "<div class='alert alert-success'>Upload berhasil!</div>";
                }
            }

            if($namaFile){
                if(move_uploaded_file($tmp, "uploads/".$namaFile)){

                    $query = "INSERT INTO foto (judul, file_gambar, kategori_id)
                            VALUES ('$judul', '$namaFile', '$kategori')";

                    if(mysqli_query($conn, $query)){
                    header("Location: index.php?status=success");
                    exit;
                    } else {
                    $status = "<div class='alert alert-danger'>DB gagal!</div>";
                    }

                } else {
                    $status = "<div class='alert alert-danger'>Upload file gagal!</div>";
                }
            } else {
                $status = "<div class='alert alert-warning'>Pilih file dulu!</div>";
            }
        }
?>

<?php
    if(isset($_POST['kirim'])){
        $nama  = $_POST['nama'];
        $email = $_POST['email'];
        $pesan = $_POST['pesan'];

        mysqli_query($conn, "INSERT INTO contact (nama, email, pesan)
        VALUES ('$nama', '$email', '$pesan')");
    }
?>

<script src="script.js"></script>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>RuangPandang – Melihat Sisi Dunia</title>

        <!-- Bootstrap -->
        <link rel="stylesheet" href="bootstrap-4.6.2-dist/css/bootstrap.min.css">

        <!-- Icon -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <!-- CSS -->
        <link rel="stylesheet" href="style.css">

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>

    <body>

        <!-- ================= NAVBAR ================= -->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom">
            <a class="navbar-brand brand-logo" href="#hero">
                <img src="img/rp2.png" alt="RuangPandang Logo">
                <span>RuangPandang</span>
            </a>

            <button class="navbar-toggler" data-toggle="collapse" data-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#highlights">Highlights</a></li>
                    <li class="nav-item"><a class="nav-link" href="#eksplorasi">Eksplorasi & Kreasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </nav>

        <!-- ================= HERO ================= -->
        <section id="hero">
            <div class="hero-content">
                <h1 class="display-4 font-weight-bold">
                    A Visual Journey Across the Archipelago
                </h1>
                <p class="lead mb-4">
                    Mengabadikan alam, budaya, dan momen tak terlupakan dari seluruh Indonesia.
                </p>
            </div>
        </section>





        <!-- ================= HIGHLIGHTS ================= -->
        <section id="highlights" class="gallery-section py-5 bg-light">
            <div class="container text-center">

            <div style="margin-top:20px;"></div>

            <h2 class=" font-weight-bold">Highlights</h2>

            <div style="margin-top:20px;"></div>

                <div class="row justify-content-center">

                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM services");

                    while($row = mysqli_fetch_assoc($query)){
                    ?>

                        <div class="col-5-custom">
                            <div class="polaroid">

                                <!-- gambar dari database -->
                                <img src="<?= $row['gambar']; ?>" class="polaroid-img">

                                <!-- judul -->
                                <div class="caption"><?= $row['judul']; ?></div>

                            </div>
                        </div>

                    <?php } ?>

                </div>
            </div>  
        </section>

        <!-- LIGHTBOX -->
        <div id="lightbox">
            <img id="lightbox-img">
        </div>

        <!-- notifikasi -->
        <?php echo $status; ?>

        <!-- ================= EKSPLORASI & KREASI ================= -->
        <section id="eksplorasi" class="py-5">

            <div class="container text-center">

                <h2 class="font-weight-bold mb-4">Eksplorasi & Kreasi</h2>

                <div class="slider-wrapper">

                    <button class="nav left" onclick="slideLeft()">❮</button>

                    <!-- container biar ke-crop rapi -->
                    <div class="slider-container">
                        <div class="card-slider" id="slider">

                            <!-- UPLOAD -->
                            <div class="card-item">
                                <img src="https://picsum.photos/300/200?1">
                                <h5>Upload Foto</h5>
                                <a href="unggah.php" class="btn">Masuk</a>
                            </div>

                            <!-- GALERI -->
                            <div class="card-item">
                                <img src="https://picsum.photos/300/200?2">
                                <h5>Jelajahi Foto</h5>
                                <a href="gallery.php" class="btn">Lihat</a>
                            </div>

                            <!-- STATISTIK -->
                            <div class="card-item">
                                <img src="https://picsum.photos/300/200?3">
                                <h5>Statistik</h5>
                                <a href="statistik.php" class="btn">Buka</a>
                            </div>

                            <!-- KONTAK -->
                            <div class="card-item">
                                <img src="https://picsum.photos/300/200?4">
                                <h5>Kontak</h5>
                                <a href="contact.php" class="btn">Kirim</a>
                            </div>

                        </div>
                    </div>

                    <button class="nav right" onclick="slideRight()">❯</button>

                </div>

            </div>

        </section>

        <!-- ================= ABOUT ================= -->
        <section id="about"  class="py-5 bg-light">

            <div class="container">

                <!-- Judul -->
                <h2 class="text-center font-weight-bold mb-5">
                    Tentang RuangPandang
                </h2>

                <p>
                <p>

                <!-- ROW -->
                <div class="row align-items-center">

                    <!-- KIRI: DESKRIPSI -->
                    <div class="col-md-6">

                        <h4 class="font-weight-bold mb-3">
                            Apa itu RuangPandang?
                        </h4>

                        <p>
                            RuangPandang adalah platform galeri visual yang menampilkan
                            keindahan alam, budaya, dan kehidupan masyarakat Indonesia.
                        </p>

                        <p>
                            Website ini bertujuan untuk memberikan pengalaman visual yang
                            menarik sekaligus memperkenalkan kekayaan Nusantara kepada dunia.
                        </p>

                        <p>
                            Data yang ditampilkan pada grafik menunjukkan distribusi kategori
                            foto yang tersedia pada galeri website ini.
                        </p>

                    </div>

                    
                    <!-- KANAN: CHART -->
                    <div class="col-md-6 text-center">
                        <img src="img/rp1.png" class="img-fluid" alt="gambar">
                    </div>

                </div>

            </div>
        </section>

        <!-- ================= FOOTER ================= -->
        <footer class="footer">
            <div class="container">

                <h4 class="footer-brand">RuangPandang</h4>

                <ul class="footer-nav">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="statistik.php">Statistik</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>

                <div class="footer-contact">
                    <p>Email: ruangpandang@gmail.com</p>
                    <p>Instagram: @ruangpandang</p>
                </div>

                <p class="footer-copy">© 2026 RuangPandang. All rights reserved.</p>

            </div>
        </footer>


        <!-- ================= SCRIPT ================= -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {

                const slider = document.getElementById("slider");

                if (!slider) {
                    console.log("❌ slider tidak ditemukan");
                    return;
                }

                // BIKIN GLOBAL (INI KUNCI)
                window.slideLeft = function () {
                    console.log("⬅️ klik kiri");
                    slider.scrollBy({
                        left: -300,
                        behavior: "smooth"
                    });
                }

                window.slideRight = function () {
                    console.log("➡️ klik kanan");
                    slider.scrollBy({
                        left: 300,
                        behavior: "smooth"
                    });
                }

        });
        </script>

    </body>
</html>