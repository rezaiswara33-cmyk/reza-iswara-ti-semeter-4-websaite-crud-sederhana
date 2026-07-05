<?php
session_start();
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

$historyQuery = "SELECT * FROM borrow_history WHERE book_id = $id ORDER BY tanggal_pinjam DESC";
$historyResult = $conn->query($historyQuery);

include_once '../includes/header.php';
?>

<a href="index.php" class="btn-back">Kembali ke daftar buku</a>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Detail Buku</h2>
        <div class="btn-group">
            <a href="edit.php?id=<?= $book['id'] ?>" class="btn btn-warning">Edit</a>
            <a href="delete.php?id=<?= $book['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-item">
            <div class="label">ISBN</div>
            <div class="value"><?= htmlspecialchars($book['isbn']) ?></div>
        </div>
        <div class="detail-item">
            <div class="label">Judul</div>
            <div class="value"><?= htmlspecialchars($book['judul']) ?></div>
        </div>
        <div class="detail-item">
            <div class="label">Penulis</div>
            <div class="value"><?= htmlspecialchars($book['penulis']) ?></div>
        </div>
        <div class="detail-item">
            <div class="label">Tahun Terbit</div>
            <div class="value"><?= $book['tahun_terbit'] ?></div>
        </div>
        <div class="detail-item">
            <div class="label">Jumlah Halaman</div>
            <div class="value"><?= $book['jumlah_halaman'] ?> halaman</div>
        </div>
        <div class="detail-item">
            <div class="label">Rating</div>
            <div class="value"><?= $book['rating'] ?> / 5.0</div>
        </div>
        <div class="detail-item">
            <div class="label">Status</div>
            <div class="value">
                <span class="status-badge status-<?= strtolower($book['status']) ?>">
                    <?= $book['status'] ?>
                </span>
            </div>
        </div>
        <div class="detail-item">
            <div class="label">Terakhir Diperbarui</div>
            <div class="value"><?= date('d/m/Y H:i', strtotime($book['updated_at'])) ?></div>
        </div>
        <div class="detail-item detail-full">
            <div class="label">Sinopsis</div>
            <div class="value" style="text-align: justify; line-height: 1.6;"><?= nl2br(htmlspecialchars($book['sinopsis'] ?: '-')) ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Riwayat Peminjaman</h2>
        <a href="../history/create.php?book_id=<?= $book['id'] ?>" class="btn btn-primary">+ Tambah Riwayat Pinjam</a>
    </div>

    <?php if ($historyResult->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php while ($history = $historyResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($history['nama_peminjam']) ?></td>
                            <td><?= date('d/m/Y', strtotime($history['tanggal_pinjam'])) ?></td>
                            <td>
                                <?= $history['tanggal_kembali'] ? date('d/m/Y', strtotime($history['tanggal_kembali'])) : '<span style="color: #92400e; font-weight: 500;">Belum Kembali</span>' ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="../history/edit.php?id=<?= $history['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="../history/delete.php?id=<?= $history['id'] ?>&book_id=<?= $book['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus riwayat ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p style="text-align: center; padding: 20px 0; color: #94a3b8;">Belum ada riwayat peminjaman.</p>
    <?php endif; ?>
</div>

<?php include_once '../includes/footer.php'; ?>
