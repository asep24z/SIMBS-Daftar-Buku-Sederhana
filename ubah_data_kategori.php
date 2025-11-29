<?php 

session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    $id_kategori = $_GET['id'];

    $query = query("SELECT * FROM kategori WHERE id_kategori = $id_kategori")[0];
    // echo "<pre>";
    // var_dump($query);
    // echo "</pre>";
    $kategori = $query;

    
    if(isset($_POST['tombol_submit'])){
        
        // jika query hapus data yang ada di fungsi hapus_data() di function.php bernilai true (berhasil dihapus)
        // maka tampilkan alert bahwa data berhasil dihapus
        if(ubah_data_kategori($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil diubah di database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal diubah di database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }

    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

/* Navbar modern */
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
    color: #f8cf00ff !important;
    transform: translateY(-2px);
}

/* Header */
.page-header {
    background: linear-gradient(90deg, #0a1a2f, #0d2742);
    padding: 20px 25px;
    border-radius: 12px;
    color: white;
    margin-bottom: 20px;
}

/* Card Form */
.form-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

/* Inputs */
.form-control, .form-select {
    border-radius: 10px;
    padding: 10px 14px;
}

/* Button */
.btn-primary {
    background: #0d2742;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
}
.btn-primary:hover {
    background: #163d66;
}

.btn-link-custom {
    color: #0d2742;
    font-weight: bold;
}
.btn-link-custom:hover {
    color: #163d66;
}

.btn-kembali {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    background: white;
    border: 2px solid #0d6efd;
    color: #0d6efd !important;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.btn-kembali .arrow {
    font-size: 18px;
    transition: 0.3s;
}

.btn-kembali:hover {
    background: #0b459bff;
    color: white !important;
}

.btn-kembali:hover .arrow {
    transform: translateX(-4px);
}
.btn-kembali {
    display: inline-block;
    padding: 8px 16px;
    background: linear-gradient(90deg, #0a1a2f, #0d2742);
    color: #fff !important;
    text-decoration: none;
    font-weight: 600;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    transition: all .3s ease;
    margin-bottom: 15px;
}

.btn-kembali:hover {
    background: linear-gradient(90deg, #0d2742, #163d66);
    color: #ffdd57 !important;
    transform: translateY(-2px);
    text-decoration: none;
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
                <li class="nav-item"><a href="logout.php" class="nav-link text-warning">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- NAVBAR SECTION END  -->
   
   
    <div class="p-4 container">
        <div class="row">
            <h1 class="mb-2">Ubah Data Kategori Buku</h1>
            <a href="kategori.php" class="btn-kembali">← Kembali</a>
            <div class="col-md-6">
                <!-- <form action="" method="POST" enctype="multipart/form-data"> -->
                <form action="" method="POST">
                    <!-- input text bayangan -->
                   <div class="mb-3">
                        <label class="form-label fw-bold">id_kategori</label>
                        <input type="text" class="form-control" name="id_kategori" id="id_kategori" value="<?= $kategori['id_kategori'] ?>" placeholder="id_kategori" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">kategori_buku</label>
                        <input type="text" class="form-control" name="kategori_buku" id="kategori_buku" value="<?= $kategori['kategori_buku'] ?>" placeholder="kategori_buku" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="tombol_submit" class="btn-sm btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>