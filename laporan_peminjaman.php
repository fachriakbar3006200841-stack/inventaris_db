<?php
session_start();
if($_SESSION['role'] != 'admin') { header("location:login.php"); }
include 'koneksi.php';
// Cek apakah tabel `barang` memiliki kolom harga_satuan
$hasHarga = false;
$check = mysqli_query($koneksi, "SHOW COLUMNS FROM barang LIKE 'harga_satuan'");
if ($check && mysqli_num_rows($check) > 0) { $hasHarga = true; }

// Proses pengembalian jika tombol diklik
if (isset($_GET['aksi']) && $_GET['aksi'] == 'kembali') {
    $id_pinjam = $_GET['id'];
    mysqli_query($koneksi, "CALL kembalikan_barang('$id_pinjam')");
    header("location:laporan_peminjaman.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #070b16;
            --surface: rgba(255, 255, 255, 0.08);
            --surface-strong: rgba(255, 255, 255, 0.12);
            --text: #e8edf8;
            --muted: #9aa6c0;
            --accent: #7db9ff;
            --accent-strong: #57a3ff;
            --success: #4fd18d;
            --warning: #f9c74f;
            --danger: #ff6b6b;
            --border: rgba(255, 255, 255, 0.14);
        }

        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; font-family: 'Inter', 'Segoe UI', sans-serif; background: linear-gradient(180deg, #090d18 0%, #0d1222 40%, #09101b 100%); color: var(--text); }
        body { padding: 1.5rem; }

        .page { max-width: 1180px; margin: 0 auto; display: grid; gap: 1.25rem; }
        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 28px; padding: 1.8rem; backdrop-filter: blur(18px); box-shadow: 0 24px 56px rgba(0, 0, 0, 0.3); }
        .header { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem; align-items: center; }
        .header-info h1 { margin: 0; font-size: clamp(1.8rem, 2.4vw, 2.8rem); }
        .header-info p { margin: 0.65rem 0 0; color: var(--muted); line-height: 1.6; }

        .toolbar { display: flex; flex-wrap: wrap; gap: 0.85rem; align-items: center; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.95rem 1.35rem; border-radius: 999px; text-decoration: none; font-weight: 700; transition: transform 0.18s ease, filter 0.18s ease; cursor: pointer; border: 1px solid transparent; }
        .btn:hover { transform: translateY(-1px); filter: brightness(1.05); }
        .btn-primary { background: linear-gradient(135deg, var(--accent-strong), var(--accent)); color: #081326; }
        .btn-secondary { background: rgba(255, 255, 255, 0.08); color: var(--text); border-color: rgba(255,255,255,0.14); }
        .btn-danger { background: var(--danger); color: #111; }

        .label { display: inline-flex; align-items: center; gap: 0.5rem; color: var(--muted); font-size: 0.95rem; }
        .label span { display: inline-flex; width: 0.75rem; height: 0.75rem; border-radius: 50%; background: var(--accent); }

        .table-card { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0 0.72rem; min-width: 760px; }
        th, td { padding: 1rem 1.1rem; text-align: left; vertical-align: middle; }
        th { color: var(--muted); font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.14em; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.08); }
        tr { background: rgba(255, 255, 255, 0.04); border-radius: 20px; transition: transform 0.2s ease, background 0.2s ease; }
        tr:hover { transform: translateY(-1px); background: rgba(255, 255, 255, 0.08); }
        td { font-size: 0.96rem; }
        td:first-child { font-weight: 700; color: var(--accent); }
        .status-pill { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.45rem 0.75rem; border-radius: 999px; font-size: 0.88rem; font-weight: 700; }
        .status-Dipinjam { background: rgba(251, 192, 60, 0.16); color: #fff4b3; }
        .status-Selesai { background: rgba(75, 209, 160, 0.16); color: #d8ffeb; }

        .table-actions { display: flex; flex-wrap: wrap; gap: 0.5rem; }
        .note { color: var(--muted); margin-top: 0.75rem; font-size: 0.95rem; }

        @media (max-width: 900px) { .table-card table { min-width: 640px; } }
        @media (max-width: 640px) {
            body { padding: 1rem; }
            .panel { padding: 1.25rem; }
            .toolbar { width: 100%; }
            .btn { width: 100%; justify-content: center; }
            th, td { padding: 0.85rem 0.9rem; }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="panel">
            <div class="header">
                <div class="header-info">
                    <h1>Laporan Peminjaman</h1>
                    <p>Monitor aktivitas peminjaman dan kelola pengembalian barang dengan cepat lewat tampilan yang jelas dan profesional.</p>
                </div>
                <div class="toolbar">
                    <button class="btn btn-primary no-print" onclick="window.print()">Cetak Laporan</button>
                    <a href="admin_dashboard.php" class="btn btn-secondary no-print">Kembali ke Dashboard</a>
                </div>
            </div>
            <p class="note">* Klik tombol Selesai untuk menandai pengembalian barang yang masih dipinjam.</p>
        </section>

        <section class="panel table-card">
            <h2>Riwayat Peminjaman</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jumlah</th>
                    <?php if ($hasHarga) { echo '<th>Harga Satuan</th><th>Subtotal</th>'; } ?>
                    <th>Durasi (hari)</th>
                    <th>Estimasi Kembali</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th class="no-print">Aksi</th>
                </tr>
                <?php
                $no = 1;
                $totalUang = 0;
                $sql = "SELECT p.*, u.nama, b.nama_barang, b.id_barang FROM peminjaman p 
                        JOIN user u ON p.id_user = u.id_user 
                        JOIN barang b ON p.id_barang = b.id_barang 
                        ORDER BY p.tanggal_pinjam DESC, p.id_pinjam DESC";
                $query = mysqli_query($koneksi, $sql);
                while ($d = mysqli_fetch_array($query)) {
                    $status = $d['status_kembali'];
                    $statusClass = $status === 'Dipinjam' ? 'status-Dipinjam' : 'status-Selesai';
                    $harga = 0;
                    if ($hasHarga) {
                        $res = mysqli_query($koneksi, "SELECT harga_satuan FROM barang WHERE id_barang='".intval($d['id_barang'])."'");
                        if ($res && $rowh = mysqli_fetch_array($res)) { $harga = floatval($rowh['harga_satuan']); }
                    }
                    $subtotal = $harga * floatval($d['jumlah_pinjam']);
                    $totalUang += $subtotal;
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($d['nama']); ?></td>
                    <td><a href="admin_edit.php?id=<?= urlencode($d['id_barang']); ?>" style="color: var(--accent); text-decoration: none;"><?= htmlspecialchars($d['nama_barang']); ?></a></td>
                    <td><?= isset($d['tanggal_pinjam']) ? htmlspecialchars($d['tanggal_pinjam']) : '-'; ?></td>
                    <td><?= htmlspecialchars($d['jumlah_pinjam']); ?></td>
                    <?php if ($hasHarga) { ?>
                        <td><?= $harga ? 'Rp ' . number_format($harga, 0, ',', '.') : '-'; ?></td>
                        <td><?= $subtotal ? 'Rp ' . number_format($subtotal, 0, ',', '.') : '-'; ?></td>
                    <?php } ?>
                    <td><?= htmlspecialchars($d['lama_pinjam']); ?></td>
                    <td><?= htmlspecialchars($d['tanggal_estimasi_kembali']); ?></td>
                    <td><?= $d['tanggal_kembali'] ? htmlspecialchars($d['tanggal_kembali']) : '-'; ?></td>
                    <td><span class="status-pill <?= $statusClass; ?>"><?= htmlspecialchars($status); ?></span></td>
                    <td class="table-actions no-print">
                        <?php if ($status === 'Dipinjam') { ?>
                            <a href="laporan_peminjaman.php?aksi=kembali&id=<?= urlencode($d['id_pinjam']); ?>" class="btn btn-danger" onclick="return confirm('Konfirmasi pengembalian barang?')">Selesai / Kembalikan</a>
                        <?php } else { ?>
                            <span class="btn btn-secondary" style="cursor: default;">Selesai</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
            <?php if ($hasHarga) { ?>
                <div style="margin-top:1rem; font-weight:700;">
                    Total Nilai Peminjaman: <?= 'Rp ' . number_format($totalUang, 0, ',', '.'); ?>
                </div>
            <?php } else { ?>
                <div class="note">Harga satuan belum diset pada tabel `barang`. Tambahkan kolom `harga_satuan` untuk laporan uang.</div>
            <?php } ?>
        </section>
    </main>
</body>
</html>
