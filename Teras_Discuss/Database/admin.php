<?php
// Memulai sesi untuk autentikasi admin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// MEMPERBAIKI PATH JALUR KONEKSI (Menyesuaikan posisi di dalam folder Database)
if (file_exists('koneksi.php')) {
    require_once 'koneksi.php';
} else {
    require_once '../database/koneksi.php';
}

// Memastikan hanya admin terautentikasi yang bisa memanipulasi data
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Penanganan fungsi log out aman
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: login.php');
    exit;
}

$message = '';
$msg_type = 'success';

// ==========================================
// PROSES MENAMBAH DAN MERUBAH DATA LIVE STOK
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_varian   = trim($_POST['nama_varian']);
    $jenis         = trim($_POST['jenis']);
    $ukuran        = trim($_POST['ukuran']);
    $stok          = intval($_POST['stok']);
    $posisi_gambar = trim($_POST['posisi_gambar']);
    $foto_lama     = isset($_POST['foto_lama']) ? trim($_POST['foto_lama']) : '';
    $nama_file_baru = $foto_lama; // Default menggunakan foto lama jika tidak upload baru

    // Validasi & Proses Upload Foto Ikan
    if (isset($_FILES['foto_ikan']) && $_FILES['foto_ikan']['error'] === UPLOAD_ERR_OK) {
        $file_tmp  = $_FILES['foto_ikan']['tmp_name'];
        $file_name = $_FILES['foto_ikan']['name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($file_ext, $ekstensi_diizinkan)) {
            // Membuat nama file unik agar tidak bentrok
            $nama_file_baru = 'discus_' . time() . '_' . rand(100, 999) . '.' . $file_ext;
            
            // Jalur folder upload (keluar dari folder Database, lalu masuk ke folder uploads di root project)
            $folder_tujuan  = '../uploads/' . $nama_file_baru; 

            // Buat folder uploads otomatis di root project jika belum ada
            if (!is_dir('../uploads')) {
                mkdir('../uploads', 0755, true);
            }

            if (move_uploaded_file($file_tmp, $folder_tujuan)) {
                // Hapus foto lama dari server jika sedang melakukan edit data
                if (!empty($foto_lama) && file_exists('../uploads/' . $foto_lama)) {
                    unlink('../uploads/' . $foto_lama);
                }
            } else {
                $message = 'Gagal mengunggah foto ke folder tujuan server.';
                $msg_type = 'danger';
            }
        } else {
            $message = 'Ekstensi tidak diizinkan! Gunakan format JPG, JPEG, PNG, atau WEBP.';
            $msg_type = 'danger';
        }
    }

    if ($msg_type !== 'danger') {
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            // PERINTAH UPDATE DATA (U)
            $id = intval($_POST['id']);
            try {
                $stmt = $pdo->prepare("UPDATE ikan_discus SET nama_varian = ?, jenis = ?, ukuran = ?, stok = ?, posisi_gambar = ?, foto = ? WHERE id = ?");
                $stmt->execute([$nama_varian, $jenis, $ukuran, $stok, $posisi_gambar, $nama_file_baru, $id]);
                $message = 'Detail informasi varian berhasil diperbarui!';
                header("Location: admin.php?msg=" . urlencode($message) . "&type=success");
                exit;
            } catch (PDOException $e) {
                $message = 'Kesalahan database saat memperbarui data: ' . $e->getMessage();
                $msg_type = 'danger';
            }
        } else {
            // PERINTAH TAMBAH VARIETAS BARU (C)
            try {
                $stmt = $pdo->prepare("INSERT INTO ikan_discus (nama_varian, jenis, ukuran, stok, posisi_gambar, foto) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nama_varian, $jenis, $ukuran, $stok, $posisi_gambar, $nama_file_baru]);
                $message = 'Strain varian discus baru sukses dicatat ke database!';
                header("Location: admin.php?msg=" . urlencode($message) . "&type=success");
                exit;
            } catch (PDOException $e) {
                $message = 'Kesalahan database saat menyimpan data baru: ' . $e->getMessage();
                $msg_type = 'danger';
            }
        }
    }
}

// Handler pesan setelah redirect
if (isset($_GET['msg']) && isset($_GET['type'])) {
    $message = $_GET['msg'];
    $msg_type = $_GET['type'];
}

// ==========================================
// PROSES PENGHAPUSAN VARIETAS (D)
// ==========================================
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id_delete = intval($_GET['id']);
    try {
        // Ambil info nama file gambar sebelum data baris dihapus dari database
        $stmt_img = $pdo->prepare("SELECT foto FROM ikan_discus WHERE id = ?");
        $stmt_img->execute([$id_delete]);
        $img_data = $stmt_img->fetch();
        
        if (!empty($img_data['foto']) && file_exists('../uploads/' . $img_data['foto'])) {
            unlink('../uploads/' . $img_data['foto']);
        }

        $stmt = $pdo->prepare("DELETE FROM ikan_discus WHERE id = ?");
        $stmt->execute([$id_delete]);
        $message = 'Varietas ikan discus berhasil dihapus dari sistem!';
        header("Location: admin.php?msg=" . urlencode($message) . "&type=success");
        exit;
    } catch (PDOException $e) {
        $message = 'Gagal menghapus varian discus: ' . $e->getMessage();
        $msg_type = 'danger';
    }
}

// MENYIAPKAN DATA KHUSUS YANG INGIN DI-EDIT (R - Form Populate)
$edit_item = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id_edit = intval($_GET['id']);
    $stmt_edit = $pdo->prepare("SELECT * FROM ikan_discus WHERE id = ?");
    $stmt_edit->execute([$id_edit]);
    $edit_item = $stmt_edit->fetch();
}

// ==========================================
// LOGIKA SEARCH, FILTER & PAGINATION (R - Read Data)
// ==========================================
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_jenis = isset($_GET['filter_jenis']) ? trim($_GET['filter_jenis']) : '';
$filter_ukuran = isset($_GET['filter_ukuran']) ? trim($_GET['filter_ukuran']) : '';

$where_clauses = [];
$params = [];

if ($search !== '') {
    $where_clauses[] = "(nama_varian LIKE ? OR jenis LIKE ? OR posisi_gambar LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($filter_jenis !== '') {
    $where_clauses[] = "jenis = ?";
    $params[] = $filter_jenis;
}

if ($filter_ukuran !== '') {
    $where_clauses[] = "ukuran = ?";
    $params[] = $filter_ukuran;
}

$where_sql = '';
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(' AND ', $where_clauses);
}

// Hitung total baris untuk pagination halaman
$sql_count = "SELECT COUNT(*) FROM ikan_discus $where_sql";
$stmt_count = $pdo->prepare($sql_count);
$stmt_count->execute($params);
$total_rows = $stmt_count->fetchColumn();

// Batasan halaman pagination
$limit = 5; // Menampilkan 5 baris data per halaman
$total_pages = ceil($total_rows / $limit);
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
if ($page > $total_pages && $total_pages > 0) $page = $total_pages;
$offset = ($page - 1) * $limit;

// Ambil data dengan klausa LIMIT & OFFSET
$sql_select = "SELECT * FROM ikan_discus $where_sql ORDER BY id DESC LIMIT $limit OFFSET $offset";
$stmt_select = $pdo->prepare($sql_select);
$stmt_select->execute($params);
$daftar_ikan = $stmt_select->fetchAll();

// Mengambil list kategori unik untuk memuat menu dropdown filter side-panel
$list_jenis = $pdo->query("SELECT DISTINCT jenis FROM ikan_discus ORDER BY jenis ASC")->fetchAll(PDO::FETCH_COLUMN);
$list_ukuran = $pdo->query("SELECT DISTINCT ukuran FROM ikan_discus ORDER BY ukuran ASC")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Stok | Teras Discus</title>
    <link rel="shortcut icon" href="../asset/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; }
        .admin-sidebar { background-color: #0f2c59; color: #ffffff; min-height: 100vh; }
        .card-panel { border: none; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .table th { background-color: #f8fafc; color: #64748b; font-weight: 700; }
        .img-preview { width: 60px; height: 60px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 admin-sidebar p-4 d-flex flex-column">
                <div class="d-flex align-items-center">
                    <h5 class="fw-bold mb-0 offset-0 text-white"><img src="../asset/Logo_update.png" style="width:100%;height:100%;" alt="Teras Discus" onerror="this.src='https://placehold.co/150x150?text=Logo'"> </h5>
                </div>
                <hr class="bg-secondary mb-4">
                <ul class="nav nav-pills flex-column mb-auto gap-2">
                    <li class="nav-item">
                        <a href="admin.php" class="nav-link text-dark bg-warning fw-bold active"><i class="fa-solid fa-sliders me-2"></i>Kontrol Stok</a>
                    </li>
                    <li class="nav-item">
                        <a href="../index.php" target="_blank" class="nav-link text-white"><i class="fa-solid fa-circle-play me-2"></i>Buka Website</a>
                    </li>
                </ul>
                <hr class="bg-secondary">
                <div class="pt-2">
                    <a href="admin.php?action=logout" class="btn btn-outline-danger btn-sm w-100 fw-bold"><i class="fa-solid fa-power-off me-2"></i>Log Out</a>
                </div>
            </div>

            <div class="col-md-9 col-lg-10 p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h2 class="fw-bold text-dark mb-0">Manajemen Database Discus</h2>
                        <p class="text-muted small mb-0">Tabel Aktif: <code>ikan_discus</code> | Total Data Ditemukan: <strong><?= $total_rows ?></strong></p>
                    </div>
                    <span class="badge bg-success px-3 py-2"><i class="fa-solid fa-user-shield me-2"></i>Sesi Aktif: Administrator</span>
                </div>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-info me-2"></i><?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card card-panel p-3 mb-4 bg-white">
                    <form action="admin.php" method="GET" class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari varian, jenis, atau rak..." value="<?= htmlspecialchars($search) ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="filter_jenis" class="form-select bg-light">
                                <option value="">-- Semua Kategori Jenis --</option>
                                <?php foreach($list_jenis as $j): ?>
                                    <option value="<?= htmlspecialchars($j) ?>" <?= $filter_jenis === $j ? 'selected' : '' ?>><?= htmlspecialchars($j) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="filter_ukuran" class="form-select bg-light">
                                <option value="">-- Semua Ukuran --</option>
                                <?php foreach($list_ukuran as $u): ?>
                                    <option value="<?= htmlspecialchars($u) ?>" <?= $filter_ukuran === $u ? 'selected' : '' ?>><?= htmlspecialchars($u) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-dark w-100 fw-bold">Filter</button>
                            <?php if($search !== '' || $filter_jenis !== '' || $filter_ukuran !== ''): ?>
                                <a href="admin.php" class="btn btn-outline-secondary" title="Reset Pencarian"><i class="fa-solid fa-rotate-left"></i></a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="row g-4">
                    <div class="col-xl-4">
                        <div class="card card-panel p-4 bg-white">
                            <h5 class="fw-bold mb-4 text-dark">
                                <?= $edit_item ? '<i class="fa-solid fa-file-pen text-warning me-2"></i>Edit Data Varian' : '<i class="fa-solid fa-plus-circle text-success me-2"></i>Tambahkan Varian Baru' ?>
                            </h5>
                            
                            <form action="admin.php" method="POST" enctype="multipart/form-data">
                                <?php if ($edit_item): ?>
                                    <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
                                    <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($edit_item['foto'] ?? '') ?>">
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Nama Varian Ikan</label>
                                    <input type="text" name="nama_varian" class="form-control" placeholder="Contoh: Leopard Snake Skin" required value="<?= $edit_item ? htmlspecialchars($edit_item['nama_varian']) : '' ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Jenis / Kategori</label>
                                    <input type="text" name="jenis" class="form-control" required value="<?= $edit_item ? htmlspecialchars($edit_item['jenis']) : 'Discus' ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Ukuran Dimensi</label>
                                    <input type="text" name="ukuran" class="form-control" placeholder="Contoh: 3.5 Inch" required value="<?= $edit_item ? htmlspecialchars($edit_item['ukuran']) : '3 Inch' ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Jumlah Stok (Ekor)</label>
                                    <input type="number" name="stok" class="form-control" required min="0" value="<?= $edit_item ? intval($edit_item['stok']) : '0' ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Posisi Letak Gambar / Rak</label>
                                    <input type="text" name="posisi_gambar" class="form-control" placeholder="Contoh: Baris 1 - Kolom 1" required value="<?= $edit_item ? htmlspecialchars($edit_item['posisi_gambar']) : '' ?>">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary">Upload Foto Ikan Asli</label>
                                    <input type="file" name="foto_ikan" class="form-control" accept="image/*">
                                    <?php if ($edit_item && !empty($edit_item['foto'])): ?>
                                        <div class="mt-2 text-center p-2 border rounded-3 bg-light">
                                            <small class="d-block text-muted mb-1">Foto Terpasang Saat Ini:</small>
                                            <img src="../uploads/<?= htmlspecialchars($edit_item['foto']) ?>" class="img-fluid rounded-2" style="max-height: 100px;">
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-dark flex-grow-1 fw-bold"><?= $edit_item ? 'Simpan Perubahan' : 'Catat Data Baru' ?></button>
                                    <?php if ($edit_item): ?>
                                        <a href="admin.php" class="btn btn-outline-secondary">Batal</a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-xl-8">
                        <div class="card card-panel p-4 bg-white">
                            <h5 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-list-check text-primary me-2"></i>Live Stock Database</h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Foto</th>
                                            <th>Varian Strain</th>
                                            <th>Ukuran</th>
                                            <th>Stok</th>
                                            <th>Letak Fisik</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($daftar_ikan)): ?>
                                            <?php foreach($daftar_ikan as $row): ?>
                                                <tr>
                                                    <td>
                                                        <?php if(!empty($row['foto']) && file_exists('../uploads/' . $row['foto'])): ?>
                                                            <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>" class="img-preview" alt="Foto">
                                                        <?php else: ?>
                                                            <div class="img-preview bg-secondary d-flex align-items-center justify-content-center text-white-50" style="font-size:0.75rem;">No Img</div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold text-dark d-block"><?= htmlspecialchars($row['nama_varian']) ?></span>
                                                        <small class="text-muted text-uppercase" style="font-size:0.65rem;"><?= htmlspecialchars($row['jenis']) ?></small>
                                                    </td>
                                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['ukuran']) ?></span></td>
                                                    <td>
                                                        <?php if ($row['stok'] > 10): ?>
                                                            <span class="badge bg-success-subtle text-success"><?= $row['stok'] ?> Ekor</span>
                                                        <?php elseif ($row['stok'] > 0): ?>
                                                            <span class="badge bg-warning-subtle text-warning"><?= $row['stok'] ?> Ekor</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger-subtle text-danger">Habis</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><span class="text-secondary small fw-medium"><i class="fa-solid fa-box-archive me-1"></i> <?= htmlspecialchars($row['posisi_gambar']) ?></span></td>
                                                    <td class="text-center">
                                                        <a href="admin.php?action=edit&id=<?= $row['id'] ?>&search=<?= urlencode($search) ?>&filter_jenis=<?= urlencode($filter_jenis) ?>&filter_ukuran=<?= urlencode($filter_ukuran) ?>&page=<?= $page ?>" class="btn btn-sm btn-outline-warning text-dark me-1" title="Ubah Data"><i class="fa-solid fa-edit"></i></a>
                                                        <a href="admin.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus Data" onclick="return confirm('Apakah Anda yakin ingin menghapus varietas discus ini dari katalog?')"><i class="fa-solid fa-trash"></i></a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-5">
                                                    <i class="fa-solid fa-database display-4 d-block mb-2"></i> Tidak ada data kecocokan ikan discus ditemukan.
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <?php if ($total_pages > 1): ?>
                                <nav class="mt-4">
                                    <ul class="pagination pagination-sm justify-content-end mb-0">
                                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                            <a class="page-link" href="admin.php?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&filter_jenis=<?= urlencode($filter_jenis) ?>&filter_ukuran=<?= urlencode($filter_ukuran) ?>">Sebelumnya</a>
                                        </li>
                                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                            <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                                                <a class="page-link <?= $page == $i ? 'bg-dark border-dark' : '' ?>" href="admin.php?page=<?= $i ?>&search=<?= urlencode($search) ?>&filter_jenis=<?= urlencode($filter_jenis) ?>&filter_ukuran=<?= urlencode($filter_ukuran) ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                                            <a class="page-link" href="admin.php?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&filter_jenis=<?= urlencode($filter_jenis) ?>&filter_ukuran=<?= urlencode($filter_ukuran) ?>">Selanjutnya</a>
                                        </li>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>