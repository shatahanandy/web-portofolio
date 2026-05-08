<?php
include "koneksi.php";

// ambil data dari database
$query = mysqli_query($conn, "
    SELECT kategori.nama_kategori, COUNT(foto.id) as jumlah
    FROM foto
    JOIN kategori ON foto.kategori_id = kategori.id
    GROUP BY kategori.id
");

$labels = [];
$data = [];

while($row = mysqli_fetch_assoc($query)){
    $labels[] = $row['nama_kategori'];
    $data[] = $row['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>Statistik - RuangPandang</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="bootstrap-4.6.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">

    <style>
        .chart-container {
            max-width: 100px !important;
            margin: auto;
        }

        canvas {
            background: #fff;
            padding: 8px;
            border-radius: 10px;
        }
    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <a class="navbar-brand brand-logo" href="index.php#hero">
                <img src="img/rp2.png" alt="RuangPandang Logo">
                <span>RuangPandang</span>
            </a>

    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
            <li class="nav-item active"><a class="nav-link" href="statistik.php">Statistik</a></li>
            <li class="nav-item"><a class="nav-link" href="unggah.php">Upload</a></li>
        </ul>
    </div>
</nav>

<!-- ================= STATISTIK ================= -->
<section class="stats-section">

    <div class="stats-container">

        <!-- TITLE -->
        <div class="stats-header">

            <span>RuangPandang Analytics</span>

            <h1>
                Statistik Foto <br>
                Berdasarkan Kategori
            </h1>

            <p>
                Lihat distribusi karya yang telah diunggah
                oleh komunitas RuangPandang.
            </p>

        </div>

        <!-- CARD -->
        <div class="stats-card">

            <!-- LEFT -->
            <div class="stats-info">

                <div class="mini-stat">

                    <h3><?= array_sum($data); ?></h3>
                    <span>Total Foto</span>

                </div>

                <div class="mini-stat">

                    <h3><?= count($labels); ?></h3>
                    <span>Total Kategori</span>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="chart-box">
                <canvas id="myChart"></canvas>
            </div>

        </div>

    </div>

</section>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = <?php echo json_encode($labels); ?>;
const data = <?php echo json_encode($data); ?>;

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type: 'doughnut',

    data: {
        labels: labels,

        datasets: [{
            label: 'Jumlah Foto',
            data: data,

            borderWidth: 0,

            backgroundColor: [
                '#111111',
                '#444444',
                '#777777',
                '#AAAAAA',
                '#D6D6D6'
            ],

            hoverOffset: 12
        }]
    },

    options: {

        responsive: true,

        cutout: '60%',

        plugins: {

            legend: {
                position: 'bottom',

                labels: {
                    padding: 25,
                    font: {
                        size: 15
                    }
                }
            }

        }

    }

});
</script>

</body>
</html>