<?php include "koneksi.php"; ?>


<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>Upload - RuangPandang</title>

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
            <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="statistik.php">Statistik</a></li>
            <li class="nav-item active"><a class="nav-link" href="unggah.php">Upload</a></li>
        </ul>
    </div>
</nav>

<!-- ================= UPLOAD FOTO ================= -->
<section class="upload-section">

    <div class="upload-container">

        <form action="upload.php"
                method="POST"
                enctype="multipart/form-data"
                class="upload-form"">

            <!-- KIRI -->
            <div class="left-upload">

                <label class="upload-box">

                    <input type="file"
                           name="foto"
                           id="fotoInput"
                           hidden>

                    <div class="upload-content">

                        <i class="bi bi-cloud-arrow-up"></i>

                        <h5>Pilih file atau seret ke sini</h5>

                        <p>
                            Gunakan file JPG / PNG berkualitas tinggi
                        </p>

                    </div>

                </label>

                <button type="button" class="url-btn">
                    Simpan dari URL
                </button>

            </div>

            <!-- KANAN -->
            <div class="right-form">

                <!-- JUDUL -->
                <div class="form-group-custom">

                    <label>Judul</label>

                    <input type="text"
                           name="judul"
                           class="custom-input"
                           placeholder="Tambahkan judul">

                </div>

                <!-- KATEGORI -->
                <div class="form-group-custom">

                    <label>Kategori</label>

                    <select name="kategori" class="custom-input">

                        <?php
                        $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                        while($k = mysqli_fetch_assoc($kategori)) :
                        ?>

                        <option value="<?= $k['id']; ?>">
                            <?= $k['nama_kategori']; ?>
                        </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <!-- BUTTON -->
                <button type="submit"
                        name="submit_upload"
                        class="upload-btn">

                    Upload Foto

                </button>

            </div>

        </form>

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

<script>
const fileInput = document.querySelector('input[type="file"]');
const uploadText = document.querySelector('.upload-box p');

fileInput.addEventListener("change", function () {

    if(this.files.length > 0){
        uploadText.textContent = this.files[0].name;
    }

});
</script>

</body>
</html>