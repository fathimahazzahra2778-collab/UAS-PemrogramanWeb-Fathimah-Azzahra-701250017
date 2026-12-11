<?php
session_start();
require 'classes/Menu.php';
require 'classes/Pesanan.php';

$menu = new Menu();
$layananSah = ['tempat' => 'Makan di tempat', 'bungkus' => 'Bungkus', 'antar' => 'Antar'];
$errors = [];

function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

function rupiah(int $angka): string
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus'])) {
        unset($_SESSION['pesanan']);
        header('Location: index.php');
        exit;
    }

    $nama = trim($_POST['nama'] ?? '');
    $item = $menu->cari($_POST['menu'] ?? '');
    $jumlah = filter_var($_POST['jumlah'] ?? '', FILTER_VALIDATE_INT);
    $layanan = $_POST['layanan'] ?? '';

    // Validasi input
    if ($nama === '') $errors[] = 'Nama pemesan wajib diisi.';
    if ($item === null) $errors[] = 'Pilih menu yang tersedia.';
    if ($jumlah === false || $jumlah < 1 || $jumlah > 50) $errors[] = 'Jumlah harus 1 sampai 50.';
    if (!isset($layananSah[$layanan])) $errors[] = 'Pilih jenis layanan.';

    if (empty($errors)) {
        $pesanan = new Pesanan($nama, $item, $jumlah, $layanan);
        $_SESSION['pesanan'][] = $pesanan->toArray();
        header('Location: index.php');
        exit;
    }
}

$riwayat = $_SESSION['pesanan'] ?? [];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Pemesanan Makanan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<header><div class="container">
  <h1>Pemesanan Makanan</h1>
  <p>Diskon 10% untuk belanja mulai Rp50.000</p>
</div></header>
<main class="container py-4">
  <?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
  <?php endforeach; ?>

  <div class="row g-4">
    <form method="post" class="col-md-5">
      <h2 class="h5">Buat pesanan</h2>
      <label class="form-label" for="nama">Nama pemesan</label>
      <input class="form-control mb-3" id="nama" name="nama" required>
      <label class="form-label" for="menu">Menu</label>
      <select class="form-select mb-3" id="menu" name="menu">
        <?php foreach ($menu->getDaftar() as $kode => $m): ?>
          <option value="<?= $kode ?>"><?= e($m['nama']) ?> (<?= rupiah($m['harga']) ?>)</option>
        <?php endforeach; ?>
      </select>
      <label class="form-label" for="jumlah">Jumlah</label>
      <input class="form-control mb-3" type="number" id="jumlah" name="jumlah" min="1" max="50" value="1" required>
      <label class="form-label" for="layanan">Layanan</label>
      <select class="form-select mb-3" id="layanan" name="layanan">
        <?php foreach ($layananSah as $kode => $label): ?>
          <option value="<?= $kode ?>"><?= $label ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-pesan">Tambah pesanan</button>
    </form>

    <section class="col-md-7">
      <h2 class="h5">Daftar pesanan</h2>
      <?php if (empty($riwayat)): ?>
        <p>Belum ada pesanan. Isi formulir untuk menambahkan.</p>
      <?php else: ?>
        <div class="table-responsive"><table class="table">
          <tr><th>Nama</th><th>Menu</th><th>Jml</th><th>Layanan</th><th>Diskon</th><th>Total</th></tr>
          <?php $grandTotal = 0; ?>
          <?php foreach ($riwayat as $p): $grandTotal += $p['total']; ?>
            <tr>
              <td><?= e($p['nama']) ?></td>
              <td><?= e($p['menu']) ?></td>
              <td><?= $p['jumlah'] ?></td>
              <td><?= $layananSah[$p['layanan']] ?></td>
              <td><?= rupiah($p['diskon']) ?></td>
              <td><?= rupiah($p['total']) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr><th colspan="5">Total semua pesanan</th><th><?= rupiah($grandTotal) ?></th></tr>
        </table></div>
        <form method="post">
          <button class="btn btn-outline-danger" name="hapus" value="1">Hapus semua pesanan</button>
        </form>
      <?php endif; ?>
    </section>
  </div>
</main>
</body>
</html>