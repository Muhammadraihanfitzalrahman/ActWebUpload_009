<?php
$target_dir = "uploads/";

// Membuat folder uploads otomatis jika belum ada
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// --- FITUR: API UNTUK MENGAMBIL DAFTAR FILE ---
if (isset($_GET['action']) && $_GET['action'] === 'list') {
    $files = array_diff(scandir($target_dir), array('.', '..'));
    // Mengembalikan data berupa JSON array agar bisa dibaca oleh index.html
    header('Content-Type: application/json');
    echo json_encode(array_values($files));
    exit;
}

// --- FITUR: API UNTUK MENGHAPUS FILE ---
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['file'])) {
    $file_to_delete = $target_dir . basename($_GET['file']);
    if (file_exists($file_to_delete)) {
        if (unlink($file_to_delete)) {
            echo "success";
        } else {
            echo "error";
        }
    } else {
        echo "not_found";
    }
    exit;
}

// --- LOGIKA UTAMA: PROSES UNGHAH FILE ---
if (isset($_POST["submit"])) {
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $errorMsg = "";

    // Periksa apakah berkas sudah ada
    if (file_exists($target_file)) {
        $errorMsg = "Maaf, berkas sudah ada.";
        $uploadOk = 0;
    }

    // Periksa ukuran berkas (Maks 500KB)
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        $errorMsg = "Maaf, berkas Anda terlalu besar (Maks. 500KB).";
        $uploadOk = 0;
    }

    // Hanya izinkan format berkas tertentu
    if($fileType != "jpg" && $fileType != "png" && $fileType != "jpeg" && $fileType != "gif" ) {
        $errorMsg = "Maaf, hanya berkas JPG, JPEG, PNG & GIF yang diperbolehkan.";
        $uploadOk = 0;
    }

    // Eksekusi pemindahan file
    if ($uploadOk == 0) {
        // Alihkan kembali ke index.html dengan pesan error
        header("Location: index.html?status=error&msg=" . urlencode($errorMsg));
        exit;
    } else {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            // Alihkan kembali ke index.html dengan status sukses
            header("Location: index.html?status=success&file=" . urlencode(basename($_FILES["fileToUpload"]["name"])));
            exit;
        } else {
            header("Location: index.html?status=error&msg=" . urlencode("Maaf, terjadi kesalahan saat mengunggah berkas."));
            exit;
        }
    }
}
?>