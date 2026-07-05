<?php
include_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Tambah Buku</h2>
        <a href="index.php" class="btn btn-primary">Kembali</a>
    </div>

    <form action="store.php" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="isbn">ISBN *</label>
                <input type="text" name="isbn" id="isbn" class="form-control" required maxlength="30" placeholder="978-602-8519-93-9">
            </div>
            <div class="form-group">
                <label for="judul">Judul Buku *</label>
                <input type="text" name="judul" id="judul" class="form-control" required maxlength="255" placeholder="Judul buku">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="penulis">Penulis *</label>
                <input type="text" name="penulis" id="penulis" class="form-control" required maxlength="255" placeholder="Nama penulis">
            </div>
            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit *</label>
                <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" required min="1000" max="<?= date('Y') ?>" placeholder="2024">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="jumlah_halaman">Jumlah Halaman *</label>
                <input type="number" name="jumlah_halaman" id="jumlah_halaman" class="form-control" required min="1" placeholder="200">
            </div>
            <div class="form-group">
                <label for="rating">Rating *</label>
                <input type="number" name="rating" id="rating" class="form-control" required min="0" max="5" step="0.1" placeholder="0.0 - 5.0">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="status">Status *</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="">Pilih Status</option>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Dipinjam">Dipinjam</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="sinopsis">Sinopsis</label>
            <textarea name="sinopsis" id="sinopsis" class="form-control" placeholder="Sinopsis buku..."></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>

<?php include_once '../includes/footer.php'; ?>
