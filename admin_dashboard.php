<?php
session_start();
if ($_SESSION['role'] != 'admin') { header('location:login.php'); }
include 'koneksi.php';

function badgeClass($status) {
    $status = strtolower($status);
    if (strpos($status, 'habis') !== false || strpos($status, 'kosong') !== false || strpos($status, 'krit') !== false) {
        return 'badge badge-danger';
    }
    if (strpos($status, 'cukup') !== false || strpos($status, 'sedikit') !== false) {
        return 'badge badge-warning';
    }
    return 'badge badge-success';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #0a111d;
            --surface: rgba(255, 255, 255, 0.08);
            --surface-strong: rgba(255, 255, 255, 0.12);
            --text: #eef2ff;
            --muted: #bfc9dd;
            --accent: #7db9ff;
            --accent-strong: #57a3ff;
            --success: #36d37b;
            --warning: #f3c13a;
            --danger: #fb6f6f;
            --border: rgba(255, 255, 255, 0.12);
        }

        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; font-family: 'Inter', 'Segoe UI', sans-serif; color: var(--text); background: radial-gradient(circle at top left, rgba(125, 185, 255, 0.16), transparent 25%), radial-gradient(circle at bottom right, rgba(118, 90, 255, 0.12), transparent 20%), linear-gradient(180deg, #09101b 0%, #0b1321 38%, #0a111d 100%); }
        body { padding: 1.5rem; }

        .dashboard-shell { max-width: 1180px; margin: 0 auto; display: grid; gap: 1.25rem; }
        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 28px; padding: 1.8rem; backdrop-filter: blur(18px); box-shadow: 0 24px 56px rgba(0, 0, 0, 0.28); }
        .topbar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem; align-items: center; }
        .brand h1 { margin: 0; font-size: clamp(1.8rem, 2.4vw, 2.6rem); line-height: 1.05; }
        .brand p { margin: 0.55rem 0 0; color: var(--muted); font-size: 0.98rem; }

        .actions { display: flex; flex-wrap: wrap; gap: 0.85rem; align-items: center; }
        .btn { display: inline-flex; align-items: center; justify-content: center; text-decoration: none; font-weight: 700; border-radius: 999px; padding: 0.95rem 1.35rem; transition: transform 0.18s ease, filter 0.18s ease; cursor: pointer; }
        .btn:hover { transform: translateY(-1px); filter: brightness(1.05); }
        .btn-primary { background: linear-gradient(135deg, var(--accent-strong), var(--accent)); box-shadow: 0 12px 30px rgba(75, 124, 255, 0.22); color: #081326; }
        .btn-outline { background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.12); color: var(--text); }
        .btn-edit { background: #f7c948; color: #111; }
        .btn-delete { background: #fb6f6f; color: #111; }

        .table-card { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0 0.75rem; min-width: 720px; }
        th, td { padding: 1rem 1.1rem; text-align: left; vertical-align: middle; }
        th { color: var(--muted); font-size: 0.82rem; letter-spacing: 0.15em; text-transform: uppercase; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.08); }
        tr { background: rgba(255, 255, 255, 0.04); border-radius: 20px; transition: background 0.2s ease, transform 0.2s ease; }
        tr:hover { transform: translateY(-1px); background: rgba(255, 255, 255, 0.08); }
        td { font-size: 0.98rem; }
        td:first-child { font-weight: 700; color: var(--accent); }
        .table-actions { display: flex; flex-wrap: wrap; gap: 0.5rem; }
        .badge { display: inline-flex; align-items: center; padding: 0.45rem 0.8rem; border-radius: 999px; font-size: 0.88rem; font-weight: 700; letter-spacing: 0.01em; }
        .badge-success { background: rgba(56, 189, 85, 0.16); color: #c7f5d7; }
        .badge-warning { background: rgba(251, 192, 60, 0.16); color: #fff0b8; }
        .badge-danger { background: rgba(251, 111, 111, 0.18); color: #ffdede; }
        .meta { color: var(--muted); margin-top: 0.5rem; }

        @media (max-width: 900px) { .table-card table { min-width: 640px; } }
        @media (max-width: 640px) {
            body { padding: 1rem; }
            .panel { padding: 1.25rem; }
            .actions .btn { width: 100%; justify-content: center; }
            .table-card { overflow-x: scroll; }
            th, td { padding: 0.85rem 0.9rem; }
        }
    </style>
</head>
<body>
    <main class="dashboard-shell">
        <section class="panel topbar">
            <div class="brand">
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?>. Kelola barang inventaris dengan antarmuka yang bersih dan profesional.</p>
            </div>
            <div class="actions">
                <a href="admin_tambah.php" class="btn btn-primary">+ Tambah Barang</a>
                <a href="laporan_peminjaman.php" class="btn btn-outline">Lihat Laporan</a>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </section>

        <section class="panel">
            <div style="display:flex; flex-wrap:wrap; gap:1rem; justify-content:space-between; align-items:center;">
                <div>
                    <h2>Ringkasan Inventaris</h2>
                    <p class="meta">Semua barang ditampilkan dengan status terkini dan kontrol manajemen cepat.</p>
                </div>
                <div class="actions">
                    <a href="admin_tambah.php" class="btn btn-primary">Tambah Baru</a>
                </div>
            </div>
        </section>

        <section class="panel table-card">
            <h2>Daftar Inventaris Barang</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Stok</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT *, status_barang(jumlah) AS status FROM barang");
                while ($b = mysqli_fetch_array($query)) {
                    $statusText = htmlspecialchars($b['status']);
                    $badge = badgeClass($statusText);
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($b['nama_barang']); ?></td>
                    <td><?= htmlspecialchars($b['jumlah']); ?></td>
                    <td><?= htmlspecialchars($b['kondisi_barang']); ?></td>
                    <td><span class="<?= $badge; ?>"><?= $statusText; ?></span></td>
                    <td class="table-actions">
                        <a href="admin_edit.php?id=<?= urlencode($b['id_barang']); ?>" class="btn btn-edit">Edit</a>
                        <a href="admin_hapus.php?id=<?= urlencode($b['id_barang']); ?>" onclick="return confirm('Hapus barang ini?')" class="btn btn-delete">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </section>

        <section class="panel table-card">
            <h2>Riwayat Peminjaman Terbaru</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>
                <?php
                $pinjamQuery = mysqli_query($koneksi, "SELECT p.*, u.nama AS nama_peminjam, b.nama_barang FROM peminjaman p JOIN user u ON p.id_user = u.id_user JOIN barang b ON p.id_barang = b.id_barang ORDER BY p.tanggal_pinjam DESC, p.id_pinjam DESC LIMIT 8");
                $pinjamNo = 1;
                while ($pinjam = mysqli_fetch_array($pinjamQuery)) {
                    $pinjamStatus = $pinjam['status_kembali'];
                    $pinjamBadge = $pinjamStatus === 'Dipinjam' ? 'badge-warning' : 'badge-success';
                ?>
                <tr>
                    <td><?= $pinjamNo++; ?></td>
                    <td><?= htmlspecialchars($pinjam['nama_peminjam']); ?></td>
                    <td><?= htmlspecialchars($pinjam['nama_barang']); ?></td>
                    <td><?= htmlspecialchars($pinjam['jumlah_pinjam']); ?></td>
                    <td><?= htmlspecialchars($pinjam['tanggal_pinjam']); ?></td>
                    <td><span class="badge <?= $pinjamBadge; ?>"><?= htmlspecialchars($pinjamStatus); ?></span></td>
                </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>
