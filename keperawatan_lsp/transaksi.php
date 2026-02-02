<?php
/**
 * transaksi.php
 * Form transaksi sederhana:
 * - Pilih perawatan
 * - Isi jumlah (quantity) dan opsi VIP Room (+Rp50.000)
 * - Tekan "Hitung Total" untuk menghitung total (tidak menghitung kembalian)
 * - Isi "Bayar" lalu tekan "Hitung Kembalian" untuk melihat kembalian
 * - Tekan "Simpan" untuk memvalidasi dan kembali ke Home jika semua valid
 *
 * Catatan: ini adalah contoh sederhana (logic dan penyimpanan bersifat simulasi).
 */

// Ambil id perawatan dari query string (default 0)
$id = $_GET['perawatan'] ?? 0;

// Daftar perawatan (judul, deskripsi, harga, gambar)
$perawatanList = [
    ["Perawatan 1", "Isi Deskripsi Perawatan 1", 125000, "perawatan1.jpg"],
    ["Perawatan 2", "Isi Deskripsi Perawatan 2", 135000, "perawatan2.jpg"],
    ["Perawatan 3", "Isi Deskripsi Perawatan 3", 145000, "perawatan3.jpg"],
    ["Perawatan 4", "Isi Deskripsi Perawatan 4", 155000, "perawatan4.jpg"]
];

// Tentukan perawatan yang dipilih.
// Jika form dikirim (POST), gunakan nilai dari select 'pilper' agar perubahan langsung berlaku.
// Jika tidak (mis. user datang via link), gunakan id dari query string (GET).
$pilper = $_POST['pilper'] ?? $id;

// pastikan index valid
if (!isset($perawatanList[$pilper])) {
    $pilper = 0;
}

$pilhar = $perawatanList[$pilper][2];

// Inisialisasi variabel dan penjelasan singkat:
// - $notransaksi: nomor transaksi (dari input)
// - $nama: nama pemesan
// - $tanggal: tanggal transaksi
// - $jumlah: jumlah perawatan (integer)
// - $vip: 1 jika VIP room dicentang, 0 jika tidak
// - $vip_cost: biaya tambahan jika VIP dipilih (Rp50.000)
// - $bayar: jumlah yang dibayarkan oleh pelanggan
// - $total: total biaya yang dihitung (disimpan sebagai angka)
// - $kembali: selisih antara bayar dan total (jika bayar >= total)
// - $message: pesan informasi/eror yang akan ditampilkan di alert
$notransaksi = htmlspecialchars($_POST['notransaksi'] ?? '');
$nama = htmlspecialchars($_POST['no'] ?? '');
$tanggal = htmlspecialchars($_POST['Tanggal'] ?? '');
$jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;
$vip = isset($_POST['vip_room']) ? 1 : 0;
$vip_cost = $vip ? 50000 : 0;
$bayar = isset($_POST['bayar']) ? (int)$_POST['bayar'] : 0;
$total = isset($_POST['total']) ? $_POST['total'] : '';
$kembali = '';
$message = '';  

// Jika user menekan tombol 'Cancel', redirect ke halaman ini untuk mereset semua input
if (isset($_POST['cancel'])) {
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
} 

// Tangani aksi yang dikirim melalui form: Hitung Total, Hitung Kembalian, Simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Aksi HITUNG:
    // - Menghitung total = (harga perawatan * jumlah) + biaya VIP jika dipilih
    // - Tidak menghitung kembalian di sini (kembalian hanya dihitung ketika user menekan 'Hitung Kembalian')
    if (isset($_POST['hitung'])) {
        $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;
        $vip = isset($_POST['vip_room']) ? 1 : 0;
        $vip_cost = $vip ? 50000 : 0;
        $subtotal = $pilhar * max(0, $jumlah);
        $total = $subtotal + $vip_cost;
        // Pastikan total tidak negatif
        if ($total < 0) {
            $total = 0;
        }
        // Reset kembalian dan pesan untuk aksi ini
        $kembali = '';
        $message = '';
    }

    // Aksi HITUNG KEMBALIAN:
    // - Menggunakan Total yang mencakup VIP (jika dicentang)
    // - Jika Bayar belum diisi, tampilkan pesan peringatan
    // - Jika Bayar < Total, tampilkan pesan 'Pembayaran kurang' (kembalian dianggap 0)
    // - Jika Bayar >= Total, hitung kembalian dan tampilkan di pesan
    if (isset($_POST['hitung_kembali'])) {
        $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;
        $vip = isset($_POST['vip_room']) ? 1 : 0;
        $vip_cost = $vip ? 50000 : 0;
        $subtotal = $pilhar * max(0, $jumlah);
        $total = $subtotal + $vip_cost;
        if ($total < 0) $total = 0;

        $bayar = isset($_POST['bayar']) ? (int)$_POST['bayar'] : 0;
        if ($bayar === '' || !is_numeric($_POST['bayar'])) {
            $message = 'Silakan isi jumlah bayar terlebih dahulu.';
            $kembali = '';
        } else {
            $raw_kembali = $bayar - $total;
            if ($raw_kembali < 0) {
                $kembali = 0;
                $message = 'Pembayaran kurang: Rp ' . number_format(abs($raw_kembali),0,',','.') . " (Total: Rp " . number_format($total,0,',','.') . ", Bayar: Rp " . number_format($bayar,0,',','.') . ", VIP: " . ($vip ? 'Ya' : 'Tidak') . ")";
            } else {
                $kembali = $raw_kembali;
                $message = 'Kembalian: Rp ' . number_format($kembali,0,',','.') . " (Total: Rp " . number_format($total,0,',','.') . ", Bayar: Rp " . number_format($bayar,0,',','.') . ", VIP: " . ($vip ? 'Ya' : 'Tidak') . ")";
            }
        }
    }

    if (isset($_POST['simpan'])) {
        // Validasi dan hitung ulang sebelum menyimpan
        $notransaksi = trim($_POST['notransaksi'] ?? '');
        $nama = trim($_POST['no'] ?? '');
        $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;
        $total = $pilhar * $jumlah;
        $bayar = isset($_POST['bayar']) ? (int)$_POST['bayar'] : 0;
        $kembali = $bayar - $total;

        if ($notransaksi === '' || $nama === '') {
            $message = 'Silakan isi No Transaksi dan Nama Pemesan.';
        } elseif (!is_numeric($total) || $total <= 0) {
            $message = 'Silakan hitung total terlebih dahulu.';
        } elseif ($bayar < $total) {
            $message = 'Pembayaran kurang: Rp ' . number_format($total - $bayar,0,',','.');
        } else {
            // Semua valid → redirect ke Home
            header('Location: index.php');
            exit;
        }
    }
} 
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Perawatan</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="transaksi.php">Transaksi</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card">
        <div class="card-header text-center">
            <h5>Form transaksi</h5>
        </div>
        <div class="card-body">
            <!-- Form transaksi: isi data, gunakan tombol untuk aksi (Hitung Total, Hitung Kembalian, Simpan) -->
            <?php if (!empty($message)) : ?>
                <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <input type="number" class="form-control" name="notransaksi" placeholder="No Transaksi" value="<?= htmlspecialchars($notransaksi) ?>">
                </div>

                <div class="mb-3">
                    <input type="date" class="form-control" name="Tanggal" value="<?= htmlspecialchars($tanggal) ?>">
                </div>

                <div class="mb-3">
                    <input type="text" class="form-control" name="no" placeholder="Nama Pemesan" value="<?= htmlspecialchars($nama) ?>">
                </div>

                <select class="form-select mb-3" name="pilper" onchange="this.form.submit()">
                    <?php foreach ($perawatanList as $index => $tampil) { ?>
                        <option value="<?= $index ?>" <?= ($index == $pilper) ? 'selected' : '' ?>>
                            <?= $tampil[0] ?>
                        </option>
                    <?php } ?>
                </select>

                <div class="mb-3">
                    <input type="text" class="form-control" name="harga"
                           value="<?= $pilhar ?>" readonly>
                </div>

                <!-- Pilihan VIP Room: jika dicentang, tambahkan biaya tetap Rp 50.000 ke Total -->
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" value="1" id="vip_room" name="vip_room" <?= isset($vip) && $vip ? 'checked' : '' ?>>
                    <label class="form-check-label" for="vip_room">
                        VIP Room (+Rp 50.000)
                    </label>
                </div>

                <div class="mb-3">
                    <input type="text" class="form-control" name="jumlah"
                           value="<?= $jumlah ?>" placeholder="Jumlah">
                </div>

                <!-- Total (readonly) akan diisi setelah menekan tombol 'Hitung Total' -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="total"
                           value="<?= ($total !== '' && is_numeric($total)) ? number_format($total,0,',','.') : '' ?>" placeholder="Hitung Total" readonly>
                </div>

                <div class="mb-3">
                    <button type="submit" name="hitung" class="btn btn-primary">Hitung Total</button>
                </div>

                <!-- Input Bayar: masukkan nominal yang dibayarkan pelanggan -->
                <div class="mb-3">
                    <input type="number" class="form-control" name="bayar"
                           value="<?= htmlspecialchars($bayar) ?>" placeholder="Jumlah Bayar">
                </div>

                <!-- Kembalian (readonly) akan diisi ketika tombol 'Hitung Kembalian' ditekan -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="kembali"
                           value="<?= ($kembali !== '' && is_numeric($kembali)) ? number_format($kembali,0,',','.') : '' ?>" placeholder="Kembalian" readonly>
                </div>

                <!-- Tombol aksi:
                     - Hitung Kembalian: hitung selisih Bayar - Total dan tampilkan pesan
                     - Simpan: validasi semua field lalu redirect ke Home jika valid
                     - Cancel: reset form (redirect ke halaman ini)
                -->
                <button type="submit" name="hitung_kembali" class="btn btn-secondary">Hitung Kembalian</button>
                <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                <button type="submit" name="cancel" class="btn btn-danger">Cancel</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>