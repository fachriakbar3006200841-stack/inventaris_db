<?php
session_start();
if ($_SESSION['role'] != 'peminjam') { header('location:login.php'); exit; }
include 'koneksi.php';
// Cek apakah tabel `barang` memiliki kolom harga_satuan
$hasHarga = false;
$check = mysqli_query($koneksi, "SHOW COLUMNS FROM barang LIKE 'harga_satuan'");
if ($check && mysqli_num_rows($check) > 0) { $hasHarga = true; }

// Proses Peminjaman memanggil STORED PROCEDURE dan set flash message
if (isset($_POST['pinjam'])) {
    $id_user   = $_SESSION['id_user'];
    $id_barang = $_POST['id_barang'];
    $jumlah    = intval($_POST['jumlah_pinjam']);
    $lama_hari = max(1, intval($_POST['lama_pinjam']));

    // Cek stok dulu sebelum memanggil procedure
    $cek_stok = mysqli_fetch_array(mysqli_query($koneksi, "SELECT jumlah FROM barang WHERE id_barang='$id_barang'"));
    if ($cek_stok['jumlah'] < $jumlah) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Stok tidak mencukupi!'];
    } else {
        $query = mysqli_query($koneksi, "CALL pinjam_barang('$id_user', '$id_barang', '$jumlah', '$lama_hari')");
        if ($query) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Berhasil meminjam!'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal meminjam.'];
        }
    }
    header('Location: user_dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #0b1222;
            --surface: rgba(255, 255, 255, 0.08);
            --surface-strong: rgba(255, 255, 255, 0.14);
            --text: #e9eef8;
            --muted: #98a7c1;
            --accent: #6ea8ff;
            --accent-strong: #56a1ff;
            --success: #4ade80;
            --danger: #ff6b6b;
            --border: rgba(255, 255, 255, 0.12);
        }

        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; font-family: 'Inter', 'Segoe UI', sans-serif; background: radial-gradient(circle at top left, rgba(109, 169, 255, 0.16), transparent 28%), linear-gradient(180deg, #08101a 0%, #0b1222 48%, #0b1222 100%); color: var(--text); }
        body { padding: 1.5rem; }

        .container { max-width: 1180px; margin: 0 auto; display: grid; gap: 1.25rem; }
        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 28px; padding: 1.75rem; backdrop-filter: blur(18px); box-shadow: 0 22px 52px rgba(0, 0, 0, 0.28); }

        .topbar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem; align-items: center; }
        .topbar h1 { margin: 0; font-size: clamp(1.8rem, 2.6vw, 2.8rem); letter-spacing: -0.03em; }
        .topbar p { margin: 0.6rem 0 0; color: var(--muted); max-width: 720px; line-height: 1.7; }

        .button-group { display: flex; flex-wrap: wrap; gap: 0.85rem; }
        .btn { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; padding: 0.95rem 1.35rem; font-weight: 700; text-decoration: none; transition: transform 0.18s ease, filter 0.18s ease; cursor: pointer; border: 1px solid transparent; }
        .btn:hover { transform: translateY(-1px); filter: brightness(1.05); }
        .btn-primary { background: linear-gradient(135deg, var(--accent-strong), var(--accent)); color: #081426; }
        .btn-secondary { background: rgba(255, 255, 255, 0.08); border-color: rgba(255,255,255,0.14); color: var(--text); }

        .summary-card { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; margin-top: 1rem; }
        .card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 24px; padding: 1.35rem; }
        .card h3 { margin: 0 0 0.75rem; font-size: 1rem; color: var(--muted); }
        .card p { margin: 0; font-size: 1.55rem; font-weight: 700; }

        .table-card { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0 0.72rem; min-width: 760px; margin-top: 1rem; }
        th, td { padding: 1rem 1.1rem; text-align: left; vertical-align: middle; }
        th { color: var(--muted); font-size: 0.82rem; letter-spacing: 0.14em; text-transform: uppercase; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.08); }
        tr { background: rgba(255, 255, 255, 0.04); border-radius: 20px; transition: transform 0.2s ease, background 0.2s ease; }
        tr:hover { transform: translateY(-1px); background: rgba(255, 255, 255, 0.08); }
        td { font-size: 0.96rem; }
        td:first-child { font-weight: 700; color: var(--accent); }
        .input-number { width: 100px; padding: 0.6rem 0.8rem; border-radius: 14px; border: 1px solid rgba(255,255,255,0.13); background: rgba(255,255,255,0.06); color: var(--text); }
        .action-button { border-radius: 16px; padding: 0.65rem 1rem; background: var(--accent); color: #081426; border: none; font-weight: 700; cursor: pointer; transition: transform 0.18s ease, filter 0.18s ease; }
        .action-button:hover { transform: translateY(-1px); filter: brightness(1.05); }
        .status-pill { display: inline-flex; align-items: center; padding: 0.45rem 0.8rem; border-radius: 999px; background: rgba(110, 168, 255, 0.16); color: #dbe7ff; font-weight: 700; }

        .description { color: var(--muted); margin-top: 0.45rem; }

        .flash { padding: 0.85rem 1rem; border-radius: 12px; font-weight: 700; margin-bottom: 1rem; }
        .flash-success { background: rgba(76, 175, 80, 0.12); color: #bff1c6; border: 1px solid rgba(76,175,80,0.18); }
        .flash-error { background: rgba(244, 67, 54, 0.08); color: #ffd6d6; border: 1px solid rgba(244,67,54,0.12); }

        @media (max-width: 900px) { .summary-card { grid-template-columns: repeat(2, minmax(0, 1fr)); } .table-card table { min-width: 640px; } }
        @media (max-width: 640px) { body { padding: 1rem; } .panel { padding: 1.25rem; } .button-group { width: 100%; } .btn { width: 100%; justify-content: center; } table { min-width: 600px; } th, td { padding: 0.85rem 0.9rem; } }
    </style>
</head>
<body>
    <main class="container">
        <section class="panel">
            <div class="topbar">
                <div>
                    <h1>Dashboard Peminjam</h1>
                    <p class="description">Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?>. Pilih barang yang ingin dipinjam dan lihat status stok dengan cepat.</p>
                </div>
                <div class="button-group">
                    <a href="logout.php" class="btn btn-secondary">Logout</a>
                </div>
            </div>

                    <?php if (isset($_SESSION['flash'])): $f = $_SESSION['flash']; ?>
                        <div class="flash <?= $f['type'] === 'success' ? 'flash-success' : 'flash-error' ?>">
                            <?= htmlspecialchars($f['msg']); ?>
                        </div>
                    <?php unset($_SESSION['flash']); endif; ?>

                    <div class="summary-card">
                <div class="card">
                    <h3>Total Barang Tersedia</h3>
                    <p><?= mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM barang WHERE jumlah > 0 AND kondisi_barang='Baik'")); ?></p>
                </div>
                <div class="card">
                    <h3>Status Kategori</h3>
                    <p><span class="status-pill">Barang Baik</span></p>
                </div>
                <div class="card">
                    <h3>Pengalaman</h3>
                    <p>Antarmuka elegan</p>
                </div>
            </div>
        </section>

        <section class="panel table-card">
            <h2>Riwayat Peminjaman Saya</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jumlah</th>
                    <th>Durasi (hari)</th>
                    <th>Estimasi Kembali</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
                <?php
                $hno = 1;
                $his = mysqli_query($koneksi, "SELECT p.*, b.nama_barang FROM peminjaman p JOIN barang b ON p.id_barang = b.id_barang WHERE p.id_user = '".intval($_SESSION['id_user'])."' ORDER BY p.tanggal_pinjam DESC, p.id_pinjam DESC");
                while ($h = mysqli_fetch_array($his)) {
                    $status = $h['status_kembali'];
                    $statusClass = $status === 'Dipinjam' ? 'status-Dipinjam' : 'status-Selesai';
                ?>
                <tr>
                    <td><?= $hno++; ?></td>
                    <td><?= htmlspecialchars($h['nama_barang']); ?></td>
                    <td><?= isset($h['tanggal_pinjam']) ? htmlspecialchars($h['tanggal_pinjam']) : '-'; ?></td>
                    <td><?= htmlspecialchars($h['jumlah_pinjam']); ?></td>
                    <td><?= htmlspecialchars($h['lama_pinjam']); ?></td>
                    <td><?= htmlspecialchars($h['tanggal_estimasi_kembali']); ?></td>
                    <td><?= $h['tanggal_kembali'] ? htmlspecialchars($h['tanggal_kembali']) : '-'; ?></td>
                    <td><span class="status-pill <?= $statusClass; ?>"><?= htmlspecialchars($status); ?></span></td>
                </tr>
                <?php } ?>
            </table>
        </section>

        <section class="panel table-card">
            <h2>Daftar Barang Tersedia</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <?php if ($hasHarga) { echo '<th>Harga Satuan</th>'; } ?>
                    <th>Sisa Stok</th>
                    <th>Kondisi</th>
                    <th>Pinjam</th>
                </tr>
                <?php
                $no = 1;
                $barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE jumlah > 0 AND kondisi_barang='Baik'");
                while ($b = mysqli_fetch_array($barang)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($b['nama_barang']); ?></td>
                    <?php if ($hasHarga) { ?>
                        <td><?= isset($b['harga_satuan']) && $b['harga_satuan'] !== null ? 'Rp ' . number_format($b['harga_satuan'], 0, ',', '.') : '-'; ?></td>
                    <?php } ?>
                    <td><?= htmlspecialchars($b['jumlah']); ?></td>
                    <td><?= htmlspecialchars($b['kondisi_barang']); ?></td>
                        <td>
                        <form method="POST" style="display:flex; flex-wrap:wrap; gap:0.75rem; align-items:center;">
                            <input type="hidden" name="id_barang" value="<?= htmlspecialchars($b['id_barang']); ?>">
                            <input class="input-number" type="number" name="jumlah_pinjam" min="1" max="<?= htmlspecialchars($b['jumlah']); ?>" required placeholder="Jumlah">
                            <input class="input-number" type="number" name="lama_pinjam" min="1" value="1" required placeholder="Lama (hari)">
                            <button type="submit" name="pinjam" class="action-button">Pinjam</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>
