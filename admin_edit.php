<?php
session_start();
if ($_SESSION['role'] != 'admin') { header('location:login.php'); exit; }
include 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'"));

if (!$data) {
    header('location:admin_dashboard.php');
    exit;
}

if (isset($_POST['update'])) {
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $jumlah  = intval($_POST['jumlah']);
    $kondisi = mysqli_real_escape_string($koneksi, $_POST['kondisi_barang']);

    $update = mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', jumlah='$jumlah', kondisi_barang='$kondisi' WHERE id_barang='$id'");
    if ($update) {
        header('location:admin_dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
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
            --danger: #fb6f6f;
            --border: rgba(255, 255, 255, 0.12);
            --shadow: rgba(0, 0, 0, 0.3);
        }

        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; font-family: 'Inter', 'Segoe UI', sans-serif; background: radial-gradient(circle at top left, rgba(125, 185, 255, 0.14), transparent 28%), linear-gradient(180deg, #09101b 0%, #0b1321 40%, #0a111d 100%); color: var(--text); }
        body { padding: 1.5rem; }

        .page { min-height: calc(100vh - 3rem); display: grid; place-items: center; }
        .card { width: min(560px, 100%); background: var(--surface); border: 1px solid var(--border); border-radius: 28px; padding: 2rem; backdrop-filter: blur(18px); box-shadow: 0 32px 70px var(--shadow); }

        .card h1 { margin: 0 0 0.5rem; font-size: clamp(1.9rem, 2.6vw, 2.4rem); }
        .card p { margin: 0 0 1.8rem; color: var(--muted); line-height: 1.75; }

        form { display: grid; gap: 1.2rem; }
        label { display: grid; gap: 0.5rem; font-size: 0.95rem; color: var(--muted); }
        input, select { width: 100%; padding: 1rem 1.1rem; border-radius: 16px; border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.05); color: var(--text); font-size: 1rem; outline: none; }
        input:focus, select:focus { border-color: rgba(87, 163, 255, 0.85); box-shadow: 0 0 0 8px rgba(87, 163, 255, 0.12); }

        .actions { display: flex; flex-wrap: wrap; gap: 0.85rem; justify-content: flex-end; margin-top: 0.5rem; }
        .btn-primary { background: linear-gradient(135deg, var(--accent-strong), var(--accent)); color: #081326; border: none; border-radius: 999px; padding: 0.95rem 1.5rem; font-weight: 700; cursor: pointer; box-shadow: 0 14px 32px rgba(75, 124, 255, 0.22); transition: transform 0.18s ease, filter 0.18s ease; }
        .btn-primary:hover { transform: translateY(-1px); filter: brightness(1.05); }
        .btn-secondary { display: inline-flex; align-items: center; justify-content: center; padding: 0.95rem 1.5rem; border-radius: 999px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); color: var(--text); text-decoration: none; transition: transform 0.18s ease, filter 0.18s ease; }
        .btn-secondary:hover { transform: translateY(-1px); filter: brightness(1.05); }

        @media (max-width: 540px) { body { padding: 1rem; } .card { padding: 1.5rem; } .actions { justify-content: stretch; } .btn-secondary, .btn-primary { width: 100%; }
        }
    </style>
</head>
<body>
    <main class="page">
        <article class="card">
            <h1>Edit Data Barang</h1>
            <p>Perbarui informasi barang dengan desain yang elegan dan antarmuka mudah dibaca.</p>
            <form method="POST">
                <label>
                    Nama Barang
                    <input type="text" name="nama_barang" value="<?= htmlspecialchars($data['nama_barang']); ?>" required>
                </label>
                <label>
                    Jumlah
                    <input type="number" name="jumlah" value="<?= htmlspecialchars($data['jumlah']); ?>" required>
                </label>
                <label>
                    Kondisi Barang
                    <select name="kondisi_barang" required>
                        <option value="Baik" <?= $data['kondisi_barang'] == 'Baik' ? 'selected' : ''; ?>>Baik</option>
                        <option value="Rusak" <?= $data['kondisi_barang'] == 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
                    </select>
                </label>
                <div class="actions">
                    <a href="admin_dashboard.php" class="btn-secondary">Kembali</a>
                    <button type="submit" name="update" class="btn-primary">Update</button>
                </div>
            </form>
        </article>
    </main>
</body>
</html>
