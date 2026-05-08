<?php include "koneksi.php"; ?>



<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>Gallery - RuangPandang</title>

    <!-- CSS SAMA SEPERTI INDEX -->
    <link rel="stylesheet" href="bootstrap-4.6.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>

<body>

<!-- ================= NAVBAR (SAMA PERSIS DENGAN INDEX) ================= -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom">
    <a class="navbar-brand brand-logo" href="index.php#hero">
                <img src="img/rp2.png" alt="RuangPandang Logo">
                <span>RuangPandang</span>
            </a>

    <button class="navbar-toggler" data-toggle="collapse" data-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item active"><a class="nav-link" href="gallery.php">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="statistik.php">Statistik</a></li>
            <li class="nav-item"><a class="nav-link" href="unggah.php">Upload</a></li>
        </ul>
    </div>
</nav>


 
<!-- ================= GALERI ================= -->
<section class="gallery-layout">

    <!-- SIDEBAR / STICKY -->
    <div class="gallery-sidebar">

        <h1 class="gallery-title">
            Album
        </h1>

        <p class="gallery-subtitle">
            Jelajahi koleksi visual terbaik dari RuangPandang.
        </p>

        <!-- FILTER -->
        <div class="filter-buttons">

            <button class="filter-btn active" data-filter="all">
                All
            </button>

            <button class="filter-btn" data-filter="1">
                Alam
            </button>

            <button class="filter-btn" data-filter="2">
                Budaya
            </button>

            <button class="filter-btn" data-filter="3">
                Flora & Fauna
            </button>

            <button class="filter-btn" data-filter="4">
                People
            </button>

        </div>

    </div>

    <!-- GALLERY -->
    <div class="gallery-content">

        <div class="masonry-grid">

            <?php
            $queryFoto = mysqli_query($conn, "SELECT * FROM foto");

            while($foto = mysqli_fetch_assoc($queryFoto)) :
            ?>

            <img src="uploads/<?php echo $foto['file_gambar']; ?>"
                 class="masonry-item"
                 data-category="<?php echo $foto['kategori_id']; ?>">

            <?php endwhile; ?>

        </div>

    </div>

</section>

<!-- ================= FILTER SCRIPT ================= -->
<script>
const buttons = document.querySelectorAll(".filter-btn");
const items = document.querySelectorAll(".masonry-item");

buttons.forEach(btn => {
    btn.addEventListener("click", () => {

        buttons.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        let filter = btn.getAttribute("data-filter");

        items.forEach(img => {

            if(filter === "all"){
                img.style.display = "block";
            } else {
                if(img.dataset.category == filter){
                    img.style.display = "block";
                } else {
                    img.style.display = "none";
                }
            }

        });

    });
});
</script>

<script src="script.js"></script>

</body>
</html>