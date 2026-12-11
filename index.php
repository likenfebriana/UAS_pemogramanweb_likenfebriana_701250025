<?php
session_start();
require_once 'classes/Laundry.php';

// Fitur reset: hapus semua data
if (isset($_GET['reset'])) {
    unset($_SESSION['data']);
    header('Location: index.php');
    exit;
}

$error = '';

// PROSES: hanya jalan kalau form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Membuat OBJECT. Validasi otomatis jalan lewat setter
        $pesanan = new Pesanan(
            $_POST['nama'] ?? '',
            $_POST['no_hp'] ?? '',
            $_POST['layanan'] ?? '',
            (float) ($_POST['berat'] ?? 0),
            isset($_POST['express'])
        );

        // Simpan data ke session
        $_SESSION['data'][] = [
            'nama'    => $pesanan->getNama(),
            'no_hp'   => $pesanan->getNoHp(),
            'layanan' => $pesanan->getLayanan(),
            'berat'   => $pesanan->getBerat(),
            'express' => $pesanan->isExpress(),
        ];

        $_SESSION['sukses'] = 'Pesanan atas nama ' . $pesanan->getNama() . ' berhasil disimpan.';
        header('Location: index.php');
        exit;

    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

// Susun ulang object dari session (PERULANGAN foreach)
$laundry = new Laundry();
foreach ($_SESSION['data'] ?? [] as $d) {
    $laundry->tambahPesanan(
        new Pesanan($d['nama'], $d['no_hp'], $d['layanan'], $d['berat'], $d['express'])
    );
}

// Pesan sukses hanya tampil sekali
$sukses = $_SESSION['sukses'] ?? '';
unset($_SESSION['sukses']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fresh & Clean Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <h2 class="mb-4 text-center">Fresh & Clean Laundry 🧺 </h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($sukses !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($sukses) ?></div>
    <?php endif; ?>

    <!-- FORM INPUT -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">Input Pesanan Baru</div>
        <div class="card-body">
            <form method="post" action="index.php">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_hp" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Layanan</label>
                        <select name="layanan" class="form-select">
                            <option value="">-- Pilih layanan --</option>
                            <option value="cuci_kering">Cuci Kering (Rp6.000/kg)</option>
                            <option value="cuci_setrika">Cuci Setrika (Rp8.000/kg)</option>
                            <option value="setrika">Setrika Saja (Rp5.000/kg)</option>
                            <option value="dry_clean">Dry Clean (Rp15.000/kg)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Berat (kg)</label>
                        <input type="number" name="berat" step="0.1" class="form-control">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="express" id="express" class="form-check-input">
                            <label for="express" class="form-check-label">Express (+50%)</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Simpan Pesanan</button>
            </form>
        </div>
    </div>

    <!-- OUTPUT: DAFTAR PESANAN -->
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between">
            <span>Daftar Pesanan</span>
            <span>Jumlah: <?= count($laundry->getDaftarPesanan()) ?> pesanan</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Express</th>
                            <th>Subtotal</th>
                            <th>Diskon</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($laundry->getDaftarPesanan()) === 0): ?>
                        <tr><td colspan="8" class="text-center text-muted">Belum ada pesanan.</td></tr>
                    <?php endif; ?>

                    <?php $no = 1; foreach ($laundry->getDaftarPesanan() as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?= htmlspecialchars($p->getNama()) ?><br>
                                <small class="text-muted"><?= htmlspecialchars($p->getNoHp()) ?></small>
                            </td>
                            <td><?= $p->getNamaLayanan() ?></td>
                            <td><?= $p->getBerat() ?> kg</td>
                            <td><?= $p->isExpress() ? '<span class="badge bg-danger">Ya</span>' : 'Tidak' ?></td>
                            <td>Rp<?= number_format($p->hitungSubtotal(), 0, ',', '.') ?></td>
                            <td>Rp<?= number_format($p->hitungDiskon(), 0, ',', '.') ?></td>
                            <td><strong>Rp<?= number_format($p->hitungTotal(), 0, ',', '.') ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-dark">
                            <th colspan="7" class="text-end">Total Pendapatan</th>
                            <th>Rp<?= number_format($laundry->hitungTotalPendapatan(), 0, ',', '.') ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3 text-end">
        <a href="index.php?reset=1" class="btn btn-outline-danger btn-sm"
           onclick="return confirm('Hapus semua pesanan?')">Reset Data</a>
    </div>

</div>
</body>
</html>