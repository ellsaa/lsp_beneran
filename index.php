<?php

// =======================
// FUNGSI AMBIL DATA
// =======================

// Fungsi ini tugasnya buat "ngambil data" dari file JSON
function readData()
{
    // Ini nama file tempat kita nyimpen data project
    $file = "inventory.json";

    // Cek dulu: file ini ada ga?
    // Kalau BELUM ADA → kita bikin file baru
    if(!file_exists($file)) {

        // file_put_contents = buat nulis / bikin file
        // json_encode([]) = ubah array kosong jadi format JSON
        file_put_contents($file, json_encode([])); 

        // Jadi intinya: kalau belum ada, kita bikin file kosong dulu
    }

    // Ambil isi file (isinya masih teks JSON ya, belum array)
    $data = file_get_contents($file);

    // json_decode = ubah JSON jadi array PHP
    // true = biar hasilnya array, bukan object
    return json_decode($data, true);
}



// =======================
// FUNGSI SIMPAN DATA
// =======================

// Fungsi ini kebalikan dari readData → buat nyimpan data
function saveData ($data)
{
    // file_put_contents = simpan data ke file
    file_put_contents(
        "inventory.json",

        // json_encode = ubah array jadi JSON
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)

        // JSON_PRETTY_PRINT = biar tampilannya rapi (ada enter)
        // JSON_UNESCAPED_SLASHES = biar link ga jadi aneh (\/\/\/)
    );
}



// =======================
// LOGIC HAPUS DATA
// =======================

// isset($_GET["hapus"]) = cek apakah di URL ada ?hapus=...
// contoh: index.php?hapus=123
if (isset($_GET["hapus"])) {

    // Ambil ID dari URL
    $id = $_GET["hapus"];

    // Ambil semua data dari file
    $data = readData();

    // array_filter = nyaring data
    // kita buang item yang id nya sama
    $data = array_filter($data, function ($item) use ($id) {

        // Kalau id item TIDAK SAMA → tetap disimpan
        // Kalau sama → hilang (kehapus)
        return $item["id"] != $id;
    });

    // array_values = reset index array
    // karena setelah filter biasanya index jadi acak (misal 0,2,5)
    saveData(array_values($data)); 

    // Redirect ke halaman utama
    header("Location: index.php");

    // exit = hentikan semua proses
    exit;
}



// =======================
// AMBIL DATA UNTUK DITAMPILKAN
// =======================

// Data ini nanti dipakai di bagian HTML (buat ditampilkan)
$data = readData();
?>



<!DOCTYPE html>
<html lang="en">
<head>

    <style>
        /* =======================
           STYLE (TAMPILAN)
           ======================= */

        .hero {
            min-height: 95vh; 
            /* tinggi minimal hampir 1 layar penuh */

            background: linear-gradient(135deg, #0b1c2e, #192e55);
            /* warna background gradasi (biru tua → biru terang) */

            background-size: cover;
            /* biar background nutup semua area */

            background-position: center;
            /* posisi di tengah */
        }

        .form-control, .form-select {
            border-radius: 10px;
            /* biar input jadi agak bulat */

            padding: 10px;
            /* kasih jarak di dalam input */
        }

        body {
            margin: 0; 
            /* hapus margin default dari browser */
        }
    </style>

    <!-- Setting dasar -->
    <meta charset="UTF-8">

    <!-- Supaya responsive di HP -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Porto.Folio</title>

    <!-- Import Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>



    <!-- =======================
         NAVBAR (MENU ATAS)
         ======================= -->
    <nav class="navbar navbar-expand-lg bg-light shadow-sm sticky-top">

        <div class="container">

            <!-- Nama brand -->
            <a class="navbar-brand" href="#">Porto.Folio</a>

            <!-- Tombol hamburger (kalau di HP) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- Menu yang bisa di-collapse -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">

                <div class="navbar-nav">

                    <!-- Scroll ke bagian hero -->
                    <a class="nav-link active" href="#hero">Home</a>

                    <!-- Scroll ke bagian blog -->
                    <a class="nav-link" href="#portofolio">Portofolio</a>

                    <!-- Ke halaman admin -->
                    <a class="nav-link" href="admin.php">Admin Dashboard</a>

                </div>

            </div>
        </div>
    </nav>



    <!-- =======================
         HERO SECTION
         ======================= -->
    <section class="hero d-flex align-items-center text-center text-white" id="hero">

        <div class="container">

            <!-- Foto profil -->
            <img src="profil.jpg" class="rounded-circle mb-4"
                style="width:120px; height:120px; object-fit:cover; border:4px solid #4e8cff;">

            <!-- Nama -->
            <h1 class="fw-bold">Halo, Saya Elsa Surya Saputri</h1>

            <!-- Deskripsi -->
            <p class="mb-1">Junior Developer | SMKS ISFI Banjarmasin</p>

            <!-- Quote -->
            <p class="fst-italic">
                "Membangun solusi digital melalui kode yang bersih dan efisien."
            </p>

        </div>
    </section>



    <!-- =======================
         LIST PROJECT
         ======================= -->
    <div class="container py-5" id="portofolio">

        <!-- Judul -->
        <h1 class="mb-4 text-center fw-bold">My Recent Projects</h1>



        <!-- =======================
             FILTER BUTTON
             ======================= -->
        <div class="mb-4 text-center">

            <!-- Tombol ini punya data-filter -->
            <!-- nanti dipakai JS buat nyaring -->

            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="Semua">All Projects</button>
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="Web">Web</button>
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="Mobile">Mobile</button>
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="IoT">IoT</button>
        </div>



        <!-- =======================
             CARD CONTAINER
             ======================= -->
        <div class="row">

        <!-- Loop data -->
        <?php foreach ($data as $item) : ?>

            <!-- 1 CARD -->
            <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

                <div class="card h-100 border-0 shadow-sm"
                     style="border-radius:15px; overflow:hidden;">

                    <!-- Gambar -->
                    <img src="<?= $item["foto"] ?>" class="card-img-top"
                        style="height:200px; object-fit:cover;">

                    <!-- Kategori -->
                    <span class="badge bg-light text-primary mb-2"
                          style="border-radius:10px;">
                        <?= $item["kategori"] ?>
                    </span>

                    <div class="card-body">

                        <!-- Nama -->
                        <h6 class="card-title fw-bold"><?= $item["nama"] ?></h6>

                        <!-- Deskripsi -->
                        <p class="text-muted small"><?= $item["deskripsi"] ?></p>

                        <!-- Tombol hapus -->
                        <a href="?hapus=<?= $item['id'] ?>"
                           class="text-danger small text-decoration-none fw-semibold"

                           onclick="return confirm('Yakin ingin menghapus?')">

                           Hapus Proyek
                        </a>

                        <!-- confirm = popup konfirmasi -->
                    </div>
                </div>
            </div>

        <?php endforeach; ?>

        </div>
    </div>



    <!-- =======================
         JAVASCRIPT
         ======================= -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script filter -->
    <script>

        // Ambil semua tombol filter
        document.querySelectorAll(".filter-btn").forEach((button) => {

            // Kalau tombol diklik
            button.addEventListener("click", function() {

                // Ambil kategori dari tombol
                let kategori = this.dataset.filter;

                // Ambil semua card
                document.querySelectorAll(".card-item").forEach((card) => {

                    // Kalau "Semua" atau kategori cocok
                    if (kategori === "Semua" || card.dataset.kategori === kategori) {

                        card.style.display = "block"; // tampil

                    } else {

                        card.style.display = "none"; // sembunyi
                    }

                });
            });
        });

    </script>

</body>
</html>