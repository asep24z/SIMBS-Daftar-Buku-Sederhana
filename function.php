<?php 


// koneksi ke database
// var conn = fungsi koneksi("nama_host", "username", "password", "nama_db"); 
// cara cek username di db mysql dengan CMD --> select user();
$conn = mysqli_connect("localhost", "root", "", "simbs");

// fungsi untuk menampilkan data dari database
function query($query){
    global $conn;

	$result = mysqli_query($conn, $query);
	$rows = [];
	while( $row = mysqli_fetch_assoc($result) ) {
		$rows[] = $row;
	}
	return $rows;
}

// fungsi untuk menambahkan data ke database
function tambah_data_buku($data){
    global $conn;

    $Judul = $data['Judul'];
    $Deskripsi = $data['Deskripsi'];
    $Penerbit = $data['Penerbit'];
    $Penulis = $data['Penulis'];
    $Harga = $data['Harga'];
    $id_kategori = $data['id_kategori'];
    $gambar = $data['gambar'];

    // upload gambar
    $gambar = upload_gambar($Judul);  // outputnya adalah nim_nama.eksentsi
    if( !$gambar ) {
        return false;
    }


    $query = "INSERT INTO buku (Judul, Deskripsi, Penerbit, Penulis, Harga, id_kategori, Gambar)
                  VALUES ('$Judul', '$Deskripsi', '$Penerbit', '$Penulis', '$Harga', '$id_kategori', '$gambar')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// fungsi untuk menambahkan data kategori
function tambah_data_kategori($data){
    global $conn;

    $id_kategori = $data['id_kategori'];
    $kategori_buku = $data['kategori_buku']; // sesuaikan jika kolomnya kategori

    $query = "INSERT INTO kategori (id_kategori, kategori_buku)
              VALUES ('$id_kategori', '$kategori_buku')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi untuk menghapus data dari database
function hapus_data_buku($id_buku){
    global $conn;

    $query = "DELETE FROM buku WHERE id_buku = $id_buku";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// fungsi untuk menghapus data kategori
function hapus_data_kategori($id_kategori){
    global $conn;

    $query = "DELETE FROM kategori WHERE id_kategori = $id_kategori";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// fungsi untuk mengubah data dari database
function ubah_data_buku($data){
    global $conn;

    $id_buku = $data['id_buku'];
    $Judul = $data['Judul'];
    $Deskripsi = $data['Deskripsi'];
    $Penerbit = $data['Penerbit'];
    $Penulis = $data['Penulis'];
    $Harga = $data['Harga'];
    $id_kategori = $data['id_kategori'];
    // $gambar = $data['Gambar'];
    $gambarLama = $data['gambarLama'];

    if( $_FILES['gambar']['error'] === 4 ){
        $gambar = $gambarLama;
    }else{
        // upload gambar baru
        $gambar = upload_gambar($Judul);
        if(!$gambar){
            return false;
        }

        // hapus gambar lama
        if(file_exists('img/' . $gambarLama)){
            unlink('img/' . $gambarLama);}
        }

    $query = "UPDATE buku SET
                -- id_buku = '$id_buku',
                Judul = '$Judul',
                Deskripsi = '$Deskripsi',
                Penerbit = '$Penerbit',
                Penulis = '$Penulis',
                Harga = '$Harga',
                id_kategori = '$id_kategori',
                gambar = '$gambar'
              WHERE id_buku = $id_buku
             ";

     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn); 
}

// fungsi untuk mengubah data kategori
function ubah_data_kategori($data){
    global $conn;

    $id_kategori = $data['id_kategori'];
    $kategori_buku = $data['kategori_buku'];

  $query = "UPDATE kategori SET
            id_kategori = '$id_kategori',
            kategori_buku = '$kategori_buku'
          WHERE id_kategori = $id_kategori
         ";
     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn); 
}

// fungsi untuk mencari data
function search_buku($keyword){
    global $conn;

    $query = "
        SELECT buku.*, kategori.kategori_buku
        FROM buku
        INNER JOIN kategori 
        ON buku.id_kategori = kategori.id_kategori
        WHERE
            buku.Judul LIKE '%$keyword%' OR
            buku.Deskripsi LIKE '%$keyword%' OR
            buku.Penerbit LIKE '%$keyword%' OR
            buku.Penulis LIKE '%$keyword%' OR
            buku.Harga LIKE '%$keyword%' OR
            kategori.kategori_buku LIKE '%$keyword%'
    ";

    return query($query);
}


// fungsi untuk mencari data kategori
function search_kategori($keyword){
    global $conn;

    $query = "SELECT * FROM kategori
			  WHERE
			  id_kategori LIKE '%$keyword%' OR
			  kategori_buku LIKE '%$keyword%' 
			";
	return query($query);
}


function upload_gambar($Judul) {

    $namaFile   = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error      = $_FILES['gambar']['error'];
    $tmpName    = $_FILES['gambar']['tmp_name'];

    // Jika tidak ada gambar
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // Validasi ekstensi
    $ekstensiValid = ['jpg','jpeg','png'];
    $pecahNama = explode('.', $namaFile);
    $ekstensi = strtolower(end($pecahNama));

    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    // Validasi ukuran
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    // Buat nama file baru
    // Judul jadi aman (huruf kecil + ganti spasi dengan _)
    $slugJudul = strtolower(str_replace(' ', '_', $Judul));

    $namaFileBaru = $slugJudul . '_' . time() . '.' . $ekstensi;

    // Upload
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}


// function register($data_register){
//     global $conn;


//     // kita tampung dulu data-data yang dikirimkan dari file register.php melalui $data_register ke dalam variabel
   
//     $username = strtolower($data_register['username']);
//     $email = $data_register['email'];
//     $password = mysqli_real_escape_string($conn, $data_register['password']);
//     $confirm_password = mysqli_real_escape_string($conn, $data_register['confirm_password']);


//     // cek username sudah ada atau belum
//     $query = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");


//     $result = mysqli_fetch_assoc($query);


//     if($result != NULL){
//         return "Username sudah terdaftar di database!";
//     }


//     if($password !== $confirm_password){
//         return "Konfirmasi password tidak sesuai!";
//     }


//     // enkripsi password
//     $password = password_hash($password, PASSWORD_DEFAULT);


//     // tambahkan userbaru ke database
//     mysqli_query($conn, "INSERT INTO user (id, username, email, password) VALUES('', '$username', '$email', '$password')");
   
//     return true;

// }

function register($data_register){
    global $conn;

   // tampung data
    $username = $data_register['username'];
    $email    = $data_register['email'];
    $password = mysqli_real_escape_string($conn, $data_register['password']);

    // cek username sudah ada atau belum
    $query  = "SELECT * FROM user WHERE username = '$username' OR email = '$email'";
    $result = mysqli_query($conn, $query);

    // jika ada user dengan username atau email tersebut
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        // cek username duplikat
        if($row['username'] == $username){
            return "Username sudah terdaftar!";
        }
        // cek email duplikat
        if($row['email'] == $email){
            return "Email sudah terdaftar. Gunakan email lain!";
        }
    }

    // cek panjang password
    if(strlen($password) < 8){
        return "Password harus lebih atau sama dengan 8!";
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO user (id, username, email, password) VALUES('', '$username', '$email', '$password')");

    return true;
}

function login($data){
    global $conn;


    $username = $data['username'];
    $password = $data['password'];


    // cek username sudah ada atau belum
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);


    // var_dump($result);
    // die;


     // Cek user ada atau tidak
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);


        // var_dump($row);
        // die;


        // Verify password
        if(password_verify($password, $row["password"])) {
            $_SESSION['login']= true;
            $_SESSION['username']= $row['username'];

            // echo "masuk sini";
            return true;
        } else {
            // echo "tidak masuk";
            return "Password salah!";
        }


    } else {
        return "Username tidak ditemukan!"; // username tidak ditemukan
    }
   
}







?>