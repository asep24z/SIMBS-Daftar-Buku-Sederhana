<?php

session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

     require("function.php");
    // $buku = query("SELECT * FROM buku");

  
//INI YANG DI PAKE BUAT KATEGORI
    // $query = query(
    //     "SELECT
    //     buku.*,
    //     kategori.kategori
    //     FROM buku
    //     INNER JOIN kategori ON buku.id_kategori = kategori.id_kategori
    //     ORDER BY produk.tanggal_input DESC
    //     ");

    $query = query("SELECT * FROM kategori");
    $kategori = $query;

        // untuk search
    if(isset($_POST['tombol_search'])){
        
        $kategori = search_kategori($_POST['keyword']);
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

<!-- CONTENT SECTION START -->

<section class="p-3">
    <div class="container">
        <div class="welcome-box">
    <h1>Hallo, Selamat Datang <span><?= $_SESSION['username'] ?></span> </h1>
</div>


   <div class="judul-section">
    <div class="judul-box">
        Kategori Buku
    </div>
</div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="tambah_data_kategori.php">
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
        <th>Id Kategori</th>
        <th>Kategori Buku</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php foreach ($kategori as $data): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $data['id_kategori']; ?></td>
        <td><?= $data['kategori_buku']; ?></td>
        <td><?= $data['tanggal']; ?></td>
        <td>
        <a href="ubah_data_kategori.php?id=<?= $data['id_kategori'] ?>">
         <button class="btn-sm btn-success">Edit</button>
        </a>
                            
        <a href="hapus_data_kategori.php?id=<?= $data['id_kategori'] ?>">
          <button class="btn-sm btn-danger">Hapus</button>
        </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>



        </div>
    </section>
     <!-- CONTENT SECTION END -->

    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>