<?php


$conn = mysqli_connect("localhost", "root", "", "simbs");

if ($conn) {
} else {
    echo "koneksi gagal";
}

// fungsi untuk menampilkan data  buku dari database
function query($query)
{
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// fungsi untuk menambahkan data buku ke database
function tambah_buku($data)
{
    global $conn;

    $nama_buku = $data['nama_buku'];
    $deskripsi = $data['deskripsi'];
    $stok = $data['stok'];
    $kategori = $data['id_kategori'];
    // upload gambar
    $gambar = upload_gambar($nama_buku, $kategori);  // outputnya adalah id_buku_nama.eksentsi
    if (!$gambar) {
        return false;
    }

    $query = "INSERT INTO buku ( nama_buku, deskripsi, stok, gambar, id_kategori)
                  VALUES ('$nama_buku', '$deskripsi', '$stok', '$gambar', '$kategori')";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

//hapus1.php
function hapus_buku($id)
{
    global $conn;
    $query = "DELETE FROM buku WHERE id_buku = $id";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

//fungsi ubah data buku
function ubah_buku($data)
{
    global $conn;

    // pastikan semua key ada
    if (!isset($data['id_buku']) || !isset($data['gambarLama'])) {
        return;
    }

    $id_buku     = $data['id_buku'];
    $nama_buku   = $data['nama_buku'];
    $deskripsi   = $data['deskripsi'];
    $stok        = $data['stok'];
    $id_kategori = $data['id_kategori'];
    $gambarLama  = $data['gambarLama'];

    // cek upload gambar
    if ($_FILES['gambar']['error'] === 4) {
        // tidak upload gambar → pakai gambar lama
        $gambar = $gambarLama;
    } else {
        // upload gambar baru
        $gambar = upload_gambar($nama_buku, $id_kategori);
        if (!$gambar) {
            return -1; // gagal upload
        }
    }

    $query = "UPDATE buku SET
                nama_buku   = '$nama_buku',
                deskripsi   = '$deskripsi',
                stok        = '$stok',
                gambar      = '$gambar',
                id_kategori = '$id_kategori'
              WHERE id_buku = $id_buku";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}



// fungsi untuk upload gambar
function upload_gambar($nama_buku, $kategori)
{


    // setting gambar
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];


    // cek apakah tidak ada gambar yang diupload
    if ($error === 4) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }


    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }


    // cek jika ukurannya terlalu besar
    // maks --> 2MB
    if ($ukuranFile > 2000000) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }


    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = $nama_buku . "_" . $kategori;
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;


    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);


    return $namaFileBaru;
}

// fungsi untuk mencari data Buku
function search_data($keyword)
{
    global $conn;

    $keyword = mysqli_real_escape_string($conn, $keyword);

    $query = "
        SELECT buku.*, kategori.nama_kategori
        FROM buku
        LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
        WHERE 
            buku.nama_buku LIKE '%$keyword%' OR
            buku.id_buku LIKE '%$keyword%' OR
            buku.deskripsi LIKE '%$keyword%' OR
            buku.stok LIKE '%$keyword%' OR
            kategori.nama_kategori LIKE '%$keyword%'
    ";

    return query($query);
}


// Search Kategori
function search_kategori($keyword)
{
    global $conn;

    $keyword = mysqli_real_escape_string($conn, $keyword);

    $query = "SELECT * FROM kategori 
              WHERE nama_kategori LIKE '%$keyword%'
              OR id_kategori LIKE '%$keyword%'
              ORDER BY tanggal_input DESC";

    return mysqli_query($conn, $query);
}



// fungsi untuk menambahkan data kategori
function tambah_kategori($data)
{
    global $conn;

    // ambil input kategori
    $nama = mysqli_real_escape_string($conn, $data['nama_kategori']);

    // validasi kosong
    if (trim($nama) === "") {
        echo "<script>alert('Nama kategori tidak boleh kosong!');</script>";
        return false;
    }

    // query insert
    $query = "INSERT INTO kategori (nama_kategori, tanggal_input)
              VALUES ('$nama', NOW())";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


//hapus kategori2
function hapus_kategori($id)
{
    global $conn;
    $id = intval($id);

    // cek apakah kategori sedang dipakai di tabel buku
    $cek = mysqli_query($conn, "SELECT * FROM buku WHERE id_kategori = $id");

    if (mysqli_num_rows($cek) > 0) {
        return -1; // kategori dipakai → tidak boleh dihapus
    }

    // jika tidak dipakai, hapus
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id");

    return mysqli_affected_rows($conn);
}

function edit_kategori($data)
{
    global $conn;

    $id = $data["id_kategori"];
    $nama = htmlspecialchars($data["nama_kategori"]);

    $query = "UPDATE kategori SET 
                nama_kategori = '$nama'
              WHERE id_kategori = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi untuk registrasi user
function register($data_register)
{
    global $conn;

    // ambil data
    $username = strtolower(trim($data_register['username']));
    $email = trim($data_register['email']);
    $password = mysqli_real_escape_string($conn, $data_register['password']);
    $confirm_password = mysqli_real_escape_string($conn, $data_register['confirm_password']);

    // validasi sederhana
    if ($username === "" || $email === "" || $password === "") {
        return "Semua field harus diisi!";
    }

    // cek username tidak boleh mengandung spasi
    if (strpos($username, " ") !== false) {
        return "Username tidak boleh mengandung spasi!";
    }

    // cek username sudah ada
    $query_username = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    if (mysqli_num_rows($query_username) > 0) {
        return "Username sudah terdaftar di database!";
    }

    // cek email sudah ada
    $query_email = mysqli_query($conn, "SELECT email FROM user WHERE email = '$email'");
    if (mysqli_num_rows($query_email) > 0) {
        return "Email sudah digunakan!";
    }

    // cek konfirmasi password
    if ($password !== $confirm_password) {
        return "Konfirmasi password tidak sesuai!";
    }

    // hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // simpan ke database
    $query = "INSERT INTO user (username, email, password)
              VALUES ('$username', '$email', '$password_hash')";

    if (mysqli_query($conn, $query)) {
        return true;
    } else {
        return "Gagal mendaftar!";
    }
}

// fungsi login
function login($data)
{
    global $conn;

    $username = trim($data['username']);
    $password = $data['password'];

    // cek username
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // cek password
        if (password_verify($password, $row["password"])) {

            // set session login
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];

            return true;
        } else {
            return "Password salah!";
        }
    } else {
        return "Username tidak ditemukan!";
    }
}
