/* =========================
   JALANKAN SAAT HALAMAN SIAP
========================= */
document.addEventListener("DOMContentLoaded", function () {

    /* =========================
       1. NAVBAR SCROLL EFFECT
    ========================= */
    // Mengubah warna navbar saat di-scroll
    window.addEventListener("scroll", function(){
        const navbar = document.querySelector(".navbar-custom");

        if(window.scrollY > 90){
            navbar.classList.add("navbar-scrolled"); // tambah class
        } else {
            navbar.classList.remove("navbar-scrolled"); // hapus class
        }
    });


    /* =========================
       2. MENU ACTIVE + AUTO SCROLL
    ========================= */
    const navLinks = document.querySelectorAll(".nav-link");

    navLinks.forEach(link => {
        link.addEventListener("click", function(e){

            // Mencegah loncat langsung
            e.preventDefault();

            // Hapus active dari semua menu
            navLinks.forEach(l => l.classList.remove("active"));

            // Tambahkan active ke yang diklik
            this.classList.add("active");

            // Ambil target section dari href (#about, dll)
            const target = document.querySelector(this.getAttribute("href"));

            // Scroll halus ke section
            target.scrollIntoView({
                behavior: "smooth"
            });
        });
    });


    /* =========================
       3. FILTER GALLERY
    ========================= */
    const tombolFilter = document.querySelectorAll(".filter-btn");
    const gambarGaleri = document.querySelectorAll(".masonry-item");

    tombolFilter.forEach(tombol => {
        tombol.addEventListener("click", () => {

            // Reset active button
            tombolFilter.forEach(t => t.classList.remove("active"));
            tombol.classList.add("active");

            // Ambil kategori
            const kategori = tombol.dataset.filter;

            gambarGaleri.forEach(gambar => {

                if (kategori === "all" || gambar.dataset.category === kategori) {
                    // Tampilkan gambar
                    gambar.style.display = "block";
                    gambar.style.opacity = 1;
                    gambar.style.transform = "scale(1)";
                } else {
                    // Sembunyikan gambar
                    gambar.style.opacity = 0;
                    gambar.style.transform = "scale(0.9)";

                    setTimeout(() => {
                        gambar.style.display = "none";
                    }, 300);
                }

            });
        });
    });


    /* =========================
       4. LIGHTBOX (KLIK GAMBAR)
    ========================= */
    const lightbox = document.getElementById("lightbox");
    const lightboxImg = document.getElementById("lightbox-img");

    gambarGaleri.forEach(img => {
        img.addEventListener("click", function(){
            lightbox.style.display = "flex";
            lightboxImg.src = this.src;
        });
    });

    // Klik di luar gambar untuk menutup
    lightbox.addEventListener("click", function(){
        lightbox.style.display = "none";
    });


    /* =========================
       5. PREVIEW
    ========================= */
    document.getElementById("uploadInput").addEventListener("change", function(e){

    const file = e.target.files[0];

    if(file){
        const reader = new FileReader();

        reader.onload = function(event){

            const img = document.createElement("img");
            img.src = event.target.result;

            document.getElementById("previewContainer").appendChild(img);
        };

        reader.readAsDataURL(file);
    }

});


    /* =========================
       6. CHART.JS (GRAFIK)
    ========================= */
    const ctx = document.getElementById("myChart");

    // Cek dulu apakah canvas ada
    if (ctx) {
        new Chart(ctx, {
            type: "pie", // jenis grafik

            data: {
                labels: ["Alam", "Ocean", "Culture", "People", "Flora"],

                datasets: [{
                    label: "Jumlah Foto",
                    data: [2, 2, 5, 1, 10], // data statis

                    backgroundColor: [
                        "#4CAF50",
                        "#2196F3",
                        "#FF9800",
                        "#E91E63",
                        "#9C27B0"
                    ]
                }]
            },

            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

});