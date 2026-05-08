<?php
include "koneksi.php";

$queryFoto = mysqli_query($conn, "SELECT * FROM foto");

while($foto = mysqli_fetch_assoc($queryFoto)) :
?>

<img src="uploads/<?php echo $foto['file_gambar']; ?>"
     class="masonry-item"
     data-category="<?php echo $foto['kategori_id']; ?>">

<?php endwhile; ?>