<?php

session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

     require("function.php");
    // $buku = query("SELECT * FROM buku");

  
//INI YANG DI PAKE BUAT KATEGORI
$jumlahDataPerHalaman = 5;
$jumlahData = count(query("SELECT * FROM buku"));
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
$halamanAktif = ( isset($_GET["halaman"]) ) ? $_GET["halaman"] : 1;
$awalData = ( $jumlahDataPerHalaman * $halamanAktif ) - $jumlahDataPerHalaman;

   $buku = query("SELECT * FROM buku LIMIT $awalData, $jumlahDataPerHalaman");


    $query = query(
        "SELECT
        buku.*,
        kategori.kategori_buku
        FROM buku
        INNER JOIN kategori ON buku.id_kategori = kategori.id_kategori
        ORDER BY buku.Tanggal_input DESC
        LIMIT $awalData, $jumlahDataPerHalaman
        ");

    // $query = query("SELECT * FROM buku");
    $buku = $query;

        // untuk search
    if(isset($_POST['tombol_search'])){
        
        $buku = search_buku($_POST['keyword']);
    }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<style>
    .judul-section {
    width: 100%;
    text-align: center;
    margin: 40px auto 30px;
}

.judul-box {
    display: inline-block;
    background: linear-gradient(90deg, #0a1a2f, #0d2742);
    padding: 15px 20px;
    border-radius: 20px;
    color: white;
    font-size: 28px;
    font-weight: 700;
    box-shadow: 0 5px 20px rgba(0,0,0,0.18);
    letter-spacing: 1px;
}

body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}


.page-header {
    background: linear-gradient(90deg, #0a1a2f, #0d2742);
    padding: 20px 25px;
    border-radius: 12px;
    color: white;
    margin-bottom: 20px;
}


.btn-primary {
    background: #0d2742;
    border: none;
    border-radius: 8px;
    padding: 7px 15px;
}
.btn-primary:hover {
    background: #163d66;
}

.btn-success, .btn-danger {
    border-radius: 8px;
    padding: 5px 10px;
}

.table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.table thead {
    background: #e8ecf2;
    font-weight: bold;
}


.input-group input {
    border-radius: 8px 0 0 8px;
}
.input-group button {
    border-radius: 0 8px 8px 0;
}

.pagination .page-item .page-link {
    border-radius: 6px;
}
.pagination .active .page-link {
    background: #0d2742;
    border-color: #0d2742;
}


.navbar-modern {
    background: linear-gradient(90deg, #0a1a2f, #0d2742);
    padding: 12px 0;
}
.navbar-modern .nav-link {
    color: #fff !important;
    margin-right: 15px;
    transition: .3s;
}
.navbar-modern .nav-link:hover {
    color: #ffcc00 !important;
    transform: translateY(-2px);
}
.welcome-box {
    background: linear-gradient(135deg, #0d1b2a, #1b263b);
    padding: 25px;
    border-radius: 16px;
    color: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    margin-bottom: 25px;
    animation: fadeInUp 0.8s ease;
}

.welcome-box h1 {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
}

.welcome-box span {
    color: #0a9bfbff; 
    font-weight: 800;
}

@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(15px); }
    100% { opacity: 1; transform: translateY(0); }
}
</style>


</head>

<body>

<!-- NAVBAR SECTION START  -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-modern shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"> SIMBS</a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="navMenu" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="index.php" class="nav-link">Data Buku</a></li>
                <li class="nav-item"><a href="kategori.php" class="nav-link">Kategori Buku</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link text-warning">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
<!-- NAVBAR SECTION END  -->



<section class="p-3">
    <div class="container">
        
  <div class="welcome-box">
    <h1>Hallo, Selamat Datang <span><?= $_SESSION['username'] ?></span> </h1>
</div>

   <div class="judul-section">
    <div class="judul-box">
        Data Buku
    </div>
</div>


            <div class="d-flex justify-content-between align-items-center">
                <a href="tambah_data_buku.php">
                    <button class="mb-2 btn-sm btn-primary">Tambah Data</button>
                </a>


    <form class="mb-2" action="" method="POST">
                    <div class="input-group">
                        <input type="text" class="form-control" name="keyword" placeholder="Cari produk..." autocomplete="off">
                        <button class="btn btn-primary" type="submit" name="tombol_search">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>

             <table class="table table-striped table-hover">
                <tr>
                    <th>No</th>
                    <th>Id Buku</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Penerbit</th>
                    <th>Penulis</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Tanggal Input</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
                <?php $no=1 ?>
                <?php foreach($buku as $data): ?>
                <tr>
                    <td> <?= $no ?> </td>
                    <td> <?= $data['id_buku'] ?> </td>
                    <td> <?= $data['Judul'] ?> </td>
                    <td> <?= $data['Deskripsi'] ?> </td>
                    <td> <?= $data['Penerbit'] ?> </td>
                    <td> <?= $data['Penulis'] ?> </td>
                    <td> <?= $data['Harga'] ?> </td>
                    <td> <?= $data['kategori_buku'] ?> </td>
                    <td> <?= $data['Tanggal_input'] ?> </td>
                    <td> 
                        <img src="img/<?= $data['gambar'] ?> " height="85" width="70" alt="">
                    </td>
                    <td>
                        <a href="ubah_data_buku.php?id=<?= $data['id_buku'] ?>">
                            <button class="btn-sm btn-success">Edit</button>
                        </a>
                        
                        <a href="hapus_data_buku.php?id=<?= $data['id_buku'] ?>">
                            <button class="btn-sm btn-danger">Hapus</button>
                        </a>
                    </td>
                </tr>
                <?php $no++; ?>
                <?php endforeach; ?>
            </table>

            <nav aria-label="Page navigation example" class="mt-3">
    <ul class="pagination justify-content-center">

        <!-- Tombol Previous -->
        <?php if ($halamanAktif > 1) : ?>
            <li class="page-item">
                <a class="page-link" href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
            </li>
        <?php endif; ?>

        <!-- Nomor Halaman -->
        <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
            <?php if ($i == $halamanAktif) : ?>
                <li class="page-item active">
                    <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                </li>
            <?php else : ?>
                <li class="page-item">
                    <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                </li>
            <?php endif; ?>
        <?php endfor; ?>

        <!-- Tombol Next -->
        <?php if ($halamanAktif < $jumlahHalaman) : ?>
            <li class="page-item">
                <a class="page-link" href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
            </li>
        <?php endif; ?>

    </ul>
</nav>



        </div>
    </section>
     <!-- CONTENT SECTION END -->

    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>