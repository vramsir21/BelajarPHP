<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$nama_file = 'database.txt';

function ambil_data($nama_file) {
    if (!file_exists($nama_file)) {
        $data_awal = serialize([]);
        file_put_contents($nama_file, $data_awal);
    }

    $akses_file = fopen($nama_file, 'r');
    if (!$akses_file) {
        die("Tidak dapat akses");
    }

    $ambil_data = fgets($akses_file);
    fclose($akses_file);

    if (empty($ambil_data)) {
        return [];
    }

    $data_to_array = unserialize($ambil_data);
    if ($data_to_array === false) {
        return [];
    }

    return $data_to_array;
}

function tambah_data($nama_file, $nama_baru) {
    $data_to_array = ambil_data($nama_file);
    $data_to_array[] = $nama_baru;

    $data_serial_baru = serialize($data_to_array);
    $akses_file = fopen($nama_file, 'w');
    if (!$akses_file) {
        die("Tidak dapat akses");
    }
    fwrite($akses_file, $data_serial_baru);
    fclose($akses_file);
}

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $nama = $_POST['nameinput'];

    if (!empty($nama)) {
        tambah_data($nama_file, $nama);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

$nama_data = ambil_data($nama_file);
?>

<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h3>Selamat datang di Dashboard, <?php echo $_SESSION['username']; ?></h3>
    <div><a href="logout.php">Logout</a></div><br>

    <form method="post">
        <input type="text" name="nameinput" placeholder="Masukkan Nama" required>
        <button type="submit">Tambah Nama</button><br><br>
    </form>

    <table border="1">
        <thead>
            <tr>
                <td>No</td>
                <td>Nama</td>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($nama_data)): ?>
                <?php foreach ($nama_data as $index => $nama): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($nama); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2">Belum ada nama yang ditambahkan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
