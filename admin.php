<?php
// ================== FUNCTION ==================

// Fungsi buat ambil data dari file JSON
function readData()
{
    // Variabel $file ini isinya nama file yang kita pakai sebagai "database sederhana"
    $file = "inventory.json"; 

    // file_exists() = ngecek apakah file itu ada di folder atau belum
    if (!file_exists($file)) {

        // Kalau file belum ada → kita bikin file baru

        // file_put_contents() = fungsi buat nulis ke file
        // json_encode([]) = ubah array kosong jadi format JSON → hasilnya: []
        file_put_contents($file, json_encode([])); 

        // "kalau database belum ada, bikin dulu database kosong"
    }

    // file_get_contents() = ambil isi file (bentuknya masih teks JSON)
    $data = file_get_contents($file);

    // json_decode() = ubah teks JSON jadi array PHP
    // true = supaya hasilnya array (bukan object)
    return json_decode($data, true);

    // Jadi output fungsi ini = array data project
}



// Fungsi buat simpan data ke file JSON
function saveData($data)
{
    // file_put_contents = simpan / timpa isi file
    file_put_contents(

        "inventory.json", // file tujuan

        // json_encode = ubah array jadi JSON
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)

        // JSON_PRETTY_PRINT → biar enak dibaca (rapi, ada enter)
        // JSON_UNESCAPED_SLASHES → biar URL ga jadi kacau (////)
    );
}



// ================== LOGIC ==================

// Ini array kosong buat nampung error
// nanti kalau ada kesalahan input, kita masukin ke sini
$errors = [];



// ================== TAMBAH DATA ==================

// isset($_POST["tambah"]) artinya:
// "cek apakah tombol submit (name='tambah') ditekan"
if (isset($_POST["tambah"])) {

    // Ambil semua input dari form
    $nama = $_POST["nama"];           
    // ini ambil value dari input name="nama"

    $foto = $_POST["foto"];           
    // ini ambil link gambar

    $kategori = $_POST["kategori"];   
    // ini ambil pilihan dropdown

    $deskripsi = $_POST["deskripsi"]; 
    // ini ambil isi textarea



    // ================== VALIDASI ==================

    // VALIDASI 1: nama tidak boleh kosong
    if ($nama == "") {

        // kalau kosong → masukkan pesan error ke array
        $errors[] = "Judul wajib diisi."; 

        // tanda [] artinya "nambah isi ke array"
    }



    // VALIDASI 2: foto
    if ($foto == "") {

        // kalau kosong
        $errors[] = "URL foto wajib diisi.";
    } 

    // kalau tidak kosong → lanjut cek berikutnya
    elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {

        // filter_var + FILTER_VALIDATE_URL
        // = ngecek apakah string itu URL valid atau bukan

        $errors[] = "Format URL tidak valid.";
    } 

    else {

        // VALIDASI 3: ekstensi file

        // Kita cuma mau izinkan format jpg
        $allowedExtensions = ["jpg"];

        // parse_url() = ambil bagian URL (path saja)
        // pathinfo() = ambil info dari path (termasuk ekstensi)
        // strtolower() = ubah jadi huruf kecil semua

        $ext = strtolower(
            pathinfo(parse_url($foto, PHP_URL_PATH), PATHINFO_EXTENSION)
        );

        // contoh:
        // https://gambar.com/foto.JPG → jadi "jpg"

        // in_array() = cek apakah $ext ada di list allowedExtensions
        if (!in_array($ext, $allowedExtensions)) {

            $errors[] = "Gambar harus format .jpg";
        }
    }



    // ================== SIMPAN DATA ==================

    // empty($errors) = cek apakah array error kosong
    if (empty($errors)) {

        // Ambil data lama dari file
        $data = readData();

        // Tambahkan data baru ke array
        $data[] = [

            "id" => time(), 
            // time() = waktu sekarang dalam detik
            // dipakai sebagai ID unik (biar ga tabrakan)

            "nama" => $nama,
            "foto" => $foto,
            "kategori" => $kategori,
            "deskripsi" => $deskripsi
        ];

        // Simpan kembali ke file JSON
        saveData($data);

        // header() = redirect halaman
        header("Location: index.php");

        // exit = stop semua proses setelah redirect
        exit;
    }
}



// Ambil data (sebenarnya belum dipakai di halaman ini)
$data = readData();
?>



<!DOCTYPE html>
<html lang="id">
<head>

<!-- ================== META ================== -->

<meta charset="UTF-8">
<!-- biar support semua karakter -->

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- biar responsive di HP -->

<title>Admin Dashboard</title>



<!-- ================== BOOTSTRAP ================== -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">



<style>
/* Background halaman */
body { 
    background:#eef1f7; 
    /* warna abu-abu lembut */
}

/* Card styling */
.card { 
    border-radius:15px; 
    /* sudut jadi bulat */
}
</style>

</head>

<body>



<!-- ================== NAVBAR ================== -->
<nav class="navbar navbar-expand-lg bg-light shadow-sm sticky-top">

    <div class="container">

        <!-- Nama brand -->
        <a class="navbar-brand" href="#">Porto.Folio</a>

        <!-- tombol menu mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- isi menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">

            <div class="navbar-nav">

                <a class="nav-link active" href="index.php">Home</a>
                <a class="nav-link" href="index.php#portofolio">Portofolio</a>
                <a class="nav-link" href="admin.php">Admin Dashboard</a>

            </div>
        </div>
    </div>
</nav>

<!-- ================== FORM ADMIN ================== -->
<div class="d-flex justify-content-center align-items-center"
     style="min-height:100vh; background:#eef1f7;" id="admin">

    <!-- Card -->
    <div class="card shadow border-0 p-4"
         style="max-width:450px; width:100%; border-radius:15px;">

        <div class="card-body">

            <!-- Judul -->
            <h4 class="fw-bold mb-2">Manage Portofolio</h4>

            <!-- Deskripsi -->
            <p class="text-muted small mb-4">
                Tambahkan data proyek baru untuk ditampilkan di galeri publik.
            </p>



            <!-- ================== ERROR ================== -->
            <?php if (!empty($errors)) : ?>

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        <?php foreach ($errors as $error) : ?>

                            <!-- tampilkan error satu per satu -->
                            <li><?= $error ?></li>

                        <?php endforeach; ?>

                    </ul>
                </div>

            <?php endif; ?>



            <!-- ================== FORM ================== -->
            <form method="POST">

                <!-- Input nama -->
                <input type="text" name="nama"
                    class="form-control mb-2"
                    placeholder="Nama Proyek">

                <!-- Input foto -->
                <input type="text" name="foto"
                    class="form-control mb-2"
                    placeholder="Link gambar .jpg">

                <!-- Dropdown kategori -->
                <select name="kategori" class="form-select mb-2">

                    <option value="Web">Web</option>
                    <option value="Mobile">Mobile</option>
                    <option value="IoT">IoT</option>

                </select>

                <!-- Textarea deskripsi -->
                <textarea name="deskripsi"
                    class="form-control mb-2"
                    rows="3"
                    placeholder="Deskripsi singkat proyek ..."></textarea>

                <!-- Tombol submit -->
                <button name="tambah"
                    class="btn btn-primary w-100">

                    Publish Project

                </button>

            </form>
        </div>
    </div>
</div>

</body>
</html>