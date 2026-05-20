<?php
session_start();
if($_SESSION['role'] != 'admin') { header("location:login.php"); }
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi= $_POST['kondisi_barang'];

    $insert = mysqli_query($koneksi, "INSERT INTO barang VALUES(NULL, '$nama', '$jumlah', '$kondisi')");
    if($insert) { header("location:admin_dashboard.php"); }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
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
            --border: rgba(255, 255, 255, 0.12);
        }

        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; font-family: 'Inter', 'Segoe UI', sans-serif; background: radial-gradient(circle at top left, rgba(125, 185, 255, 0.16), transparent 25%), radial-gradient(circle at bottom right, rgba(118, 90, 255, 0.12), transparent 20%), linear-gradient(180deg, #09101b 0%, #0b1321 38%, #0a111d 100%); color: var(--text); }
        body { padding: 2rem; }

        .page { min-height: calc(100vh - 4rem); display: grid; place-items: center; }
        .card { width: min(520px, 100%); background: var(--surface); border: 1px solid var(--border); border-radius: 28px; padding: 2rem; backdrop-filter: blur(18px); box-shadow: 0 32px 70px rgba(0, 0, 0, 0.28); }
        .card h1 { margin: 0 0 0.5rem; font-size: 2rem; }
        .hint { margin: 0 0 1.5rem; color: var(--muted); line-height: 1.75; }

        form { display: grid; gap: 1.15rem; }
        label { display: grid; gap: 0.5rem; font-weight: 600; color: var(--muted); }
        input, select { width: 100%; padding: 0.95rem 1rem; border-radius: 16px; border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.05); color: var(--text); font-size: 1rem; outline: none; }
        input:focus, select:focus { border-color: rgba(87, 163, 255, 0.85); box-shadow: 0 0 0 8px rgba(87, 163, 255, 0.12); }

        .actions { display: flex; flex-wrap: wrap; gap: 0.85rem; justify-content: flex-end; margin-top: 0.5rem; }
        .btn-primary { background: linear-gradient(135deg, var(--accent-strong), var(--accent)); color: #081326; border: none; border-radius: 999px; padding: 0.95rem 1.5rem; font-weight: 700; cursor: pointer; box-shadow: 0 14px 32px rgba(75, 124, 255, 0.22); transition: transform 0.18s ease, filter 0.18s ease; }
        .btn-primary:hover { transform: translateY(-1px); filter: brightness(1.05); }
        .btn-link { display: inline-flex; align-items: center; justify-content: center; padding: 0.95rem 1.5rem; border-radius: 999px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); color: var(--text); text-decoration: none; transition: transform 0.18s ease, filter 0.18s ease; }
        .btn-link:hover { transform: translateY(-1px); filter: brightness(1.05); }

        @media (max-width: 540px) { body { padding: 1rem; } .card { padding: 1.5rem; } }
    </style>
</head>
<body>
    <main class="page">
        <article class="card">
            <h1>Tambah Barang Baru</h1>
            <p class="hint">Isi informasi barang inventaris baru dengan tampilan yang bersih dan rapi.</p>
            <form method="POST">
                <label>
                    Nama Barang
                    <input type="text" name="nama_barang" required>
                </label>
                <label>
                    Jumlah
                    <input type="number" name="jumlah" required>
                </label>
                <label>
                    Kondisi Barang
                    <select name="kondisi_barang">
                        <option value="Baik">Baik</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </label>
                <div class="actions">
                    <a href="admin_dashboard.php" class="btn-link">Kembali</a>
                    <button type="submit" name="simpan" class="btn-primary">Simpan</button>
                </div>
            </form>
        </article>
    </main>
</body>
</html>
