<?php
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM books WHERE id = $id";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    $_SESSION['error'] = 'Buku tidak ditemukan.';
    header('Location: index.php');
    exit;
}

$book = $result->fetch_assoc();
include_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Edit Buku</h2>
        <a href="index.php" class="btn btn-primary">Kembali</a>
    </div>

    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= $book['id'] ?>">

        <div class="form-row">
            <div class="form-group">
                <label for="isbn">ISBN *</label>
                <input type="text" name="isbn" id="isbn" class="form-control" required maxlength="30" value="<?= htmlspecialchars($book['isbn']) ?>">
            </div>
            <div class="form-group">
                <label for="judul">Judul Buku *</label>
                <input type="text" name="judul" id="judul" class="form-control" required maxlength="255" value="<?= htmlspecialchars($book['judul']) ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="penulis">Penulis *</label>
                <input type="text" name="penulis" id="penulis" class="form-control" required maxlength="255" value="<?= htmlspecialchars($book['penulis']) ?>">
            </div>
            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit *</label>
                <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" required min="1000" max="<?= date('Y') ?>" value="<?= $book['tahun_terbit'] ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="jumlah_halaman">Jumlah Halaman *</label>
                <input type="number" name="jumlah_halaman" id="jumlah_halaman" class="form-control" required min="1" value="<?= $book['jumlah_halaman'] ?>">
            </div>
            <div class="form-group">
                <label for="rating">Rating *</label>
                <input type="number" name="rating" id="rating" class="form-control" required min="0" max="5" step="0.1" value="<?= $book['rating'] ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="status">Status *</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="Tersedia" <?= $book['status'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="Dipinjam" <?= $book['status'] == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="sinopsis">Sinopsis</label>
            <textarea name="sinopsis" id="sinopsis" class="form-control"><?= htmlspecialchars($book['sinopsis']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>

<?php include_once '../includes/footer.php'; ?>
