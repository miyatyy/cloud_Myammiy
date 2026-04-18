<?php
// Tentukan folder penyimpanan
$uploadDir = "uploads/";

// Buat folder jika belum ada
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['fileToUpload'])) {
    $file = $_FILES['fileToUpload'];
    $fileName = basename($file['name']);
    $targetFilePath = $uploadDir . $fileName;

    // Cek apakah ada error saat upload
    if ($file['error'] === 0) {
        // Pindahkan file dari folder sementara ke folder uploads
        if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
            // Jika berhasil, balik ke index dengan status sukses
            header("Location: index.php?status=upload_success");
            exit;
        } else {
            // Jika gagal memindahkan file
            header("Location: index.php?status=error");
            exit;
        }
    } else {
        // Jika ada error pada file (misal: ukuran terlalu besar)
        header("Location: index.php?status=error");
        exit;
    }
} else {
    // Jika diakses tanpa submit form
    header("Location: index.php");
    exit;
}
?>