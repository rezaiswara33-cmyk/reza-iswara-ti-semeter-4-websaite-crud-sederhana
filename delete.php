<?php
session_start();
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'ID buku tidak valid.';
    header('Location: index.php');
    exit;
}

$checkQuery = "SELECT judul FROM books WHERE id = $id";
$checkResult = $conn->query($checkQuery);

if ($checkResult->num_rows === 0) {
    $_SESSION['error'] = 'Buku tidak ditemukan.';
    header('Location: index.php');
    exit;
}

$query = "DELETE FROM books WHERE id = $id";

if ($conn->query($query)) {
    $_SESSION['success'] = 'Buku berhasil dihapus.';
} else {
    $_SESSION['error'] = 'Gagal menghapus buku: ' . $conn->error;
}

header('Location: index.php');
exit;
