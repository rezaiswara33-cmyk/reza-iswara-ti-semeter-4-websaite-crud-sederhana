<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$isbn = trim($_POST['isbn']);
$judul = trim($_POST['judul']);
$penulis = trim($_POST['penulis']);
$tahun_terbit = trim($_POST['tahun_terbit']);
$jumlah_halaman = trim($_POST['jumlah_halaman']);
$sinopsis = trim($_POST['sinopsis']);
$rating = trim($_POST['rating']);
$status = trim($_POST['status']);

$errors = [];

if ($isbn === '') $errors[] = 'ISBN tidak boleh kosong.';
if ($judul === '') $errors[] = 'Judul tidak boleh kosong.';
if ($penulis === '') $errors[] = 'Penulis tidak boleh kosong.';
if ($tahun_terbit === '') $errors[] = 'Tahun terbit tidak boleh kosong.';
if ($jumlah_halaman === '') $errors[] = 'Jumlah halaman tidak boleh kosong.';
if ($rating === '') $errors[] = 'Rating tidak boleh kosong.';
if ($status === '') $errors[] = 'Status tidak boleh kosong.';

if ($jumlah_halaman !== '' && (!is_numeric($jumlah_halaman) || $jumlah_halaman < 1)) {
    $errors[] = 'Jumlah halaman harus berupa angka positif.';
}

if ($rating !== '') {
    if (!is_numeric($rating) || $rating < 0 || $rating > 5) {
        $errors[] = 'Rating harus antara 0 sampai 5.';
    }
}

if (!empty($errors)) {
    $_SESSION['error'] = implode(' ', $errors);
    header('Location: create.php');
    exit;
}

$checkQuery = "SELECT id FROM books WHERE isbn = '" . $conn->real_escape_string($isbn) . "'";
$checkResult = $conn->query($checkQuery);
if ($checkResult->num_rows > 0) {
    $_SESSION['error'] = 'ISBN sudah terdaftar.';
    header('Location: create.php');
    exit;
}

$query = "INSERT INTO books (isbn, judul, penulis, tahun_terbit, jumlah_halaman, sinopsis, rating, status) VALUES (
    '" . $conn->real_escape_string($isbn) . "',
    '" . $conn->real_escape_string($judul) . "',
    '" . $conn->real_escape_string($penulis) . "',
    '" . $conn->real_escape_string($tahun_terbit) . "',
    '" . $conn->real_escape_string($jumlah_halaman) . "',
    '" . $conn->real_escape_string($sinopsis) . "',
    '" . $conn->real_escape_string($rating) . "',
    '" . $conn->real_escape_string($status) . "'
)";

if ($conn->query($query)) {
    $_SESSION['success'] = 'Buku berhasil ditambahkan.';
    header('Location: index.php');
} else {
    $_SESSION['error'] = 'Gagal menambahkan buku: ' . $conn->error;
    header('Location: create.php');
}
exit;
