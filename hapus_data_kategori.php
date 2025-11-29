<?php 
    require("function.php");

    $id = $_GET['id'];

    // jika query hapus data yang ada di fungsi hapus_data() di function.php bernilai true (berhasil dihapus)
    // maka tampilkan alert bahwa data berhasil dihapus
    if(hapus_data_kategori($id) > 0){
        echo "
            <script>
                alert('Data berhasil dihapus dari database!');
                document.location.href = 'kategori.php';
            </script>
        "; 
    }else{
        echo "
            <script>
                alert('Data gagal dihapus dari database!');
                document.location.href = 'kategori.php';
            </script>
        ";
    }
?>