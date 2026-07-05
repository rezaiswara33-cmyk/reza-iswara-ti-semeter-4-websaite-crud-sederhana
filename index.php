<?php
require_once '../config/database.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status = isset($_GET['status']) ? trim($_GET['status']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "judul LIKE '%" . $conn->real_escape_string($search) . "%'";
}

if ($status !== '') {
    $where[] = "status = '" . $conn->real_escape_string($status) . "'";
}

$whereClause = '';
if (!empty($where)) {
    $whereClause = 'WHERE ' . implode(' AND ', $where);
}

$countQuery = "SELECT COUNT(*) as total FROM books $whereClause";
$countResult = $conn->query($countQuery);
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

$query = "SELECT * FROM books $whereClause ORDER BY updated_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($query);

include_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Daftar Buku</h2>
        <a href="create.php" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <div class="action-bar">
        <form method="GET" action="" class="filter-section" id="filterForm">
            <div class="search-box">
                <input type="text" name="search" class="form-control" placeholder="Cari judul buku..." value="<?= htmlspecialchars($search) ?>" id="searchInput" autocomplete="off">
            </div>
            <div class="filter-box">
                <select name="status" class="form-control" id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" <?= $status == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="Dipinjam" <?= $status == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                </select>
            </div>
        </form>
        <div class="data-count">Total: <?= $totalRows ?> buku</div>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($book = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($book['isbn']) ?></td>
                            <td><strong><?= htmlspecialchars($book['judul']) ?></strong></td>
                            <td><?= htmlspecialchars($book['penulis']) ?></td>
                            <td><?= $book['tahun_terbit'] ?></td>
                            <td>
                                <span class="status-badge status-<?= strtolower($book['status']) ?>">
                                    <?= $book['status'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="detail.php?id=<?= $book['id'] ?>" class="btn btn-success btn-sm">Detail</a>
                                    <a href="edit.php?id=<?= $book['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete.php?id=<?= $book['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">Prev</a>
                <?php else: ?>
                    <span class="disabled">Prev</span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">Next</a>
                <?php else: ?>
                    <span class="disabled">Next</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <p style="text-align: center; padding: 40px 0; color: #94a3b8;">Tidak ada data buku.</p>
    <?php endif; ?>
</div>

<script>
let searchTimeout;
document.getElementById('searchInput').addEventListener('keyup', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.getElementById('filterForm').submit();
    }, 500);
});

document.getElementById('statusFilter').addEventListener('change', function() {
    document.getElementById('filterForm').submit();
});
</script>

<?php include_once '../includes/footer.php'; ?>
