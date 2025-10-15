<?php
include 'koneksi.php';
$message = '';

$nama = $_POST['nama'] ?? '';
$umur = $_POST['umur'] ?? '';
$jurusan_id = $_POST['jurusan_id'] ?? '';

if ($nama != '' && $umur != '' && $jurusan_id != '') {
    $queryTambah = "INSERT INTO mahasiswa (nama, umur, jurusan_id) VALUES ('$nama', '$umur', '$jurusan_id')";
    if (mysqli_query($conn, $queryTambah)) {
        header("Location: mahasiswa.php?success=1");
        exit();
    } else {
        $message = '<div class="error-message">Gagal menambah data!</div>';
    }
}

if (isset($_GET['success'])) {
    if ($_GET['success'] == '1') $message = '<div class="success-message">Data berhasil ditambahkan!</div>';
    if ($_GET['success'] == '2') $message = '<div class="success-message">Data berhasil dihapus!</div>';
    if ($_GET['success'] == '3') $message = '<div class="success-message">Data berhasil diperbarui!</div>';
}

$hasil = mysqli_query($conn, "SELECT m.*, j.nama AS jurusan FROM mahasiswa m LEFT JOIN jurusan j ON m.jurusan_id=j.id WHERE m.deleted_at IS NULL ORDER BY m.id DESC");
$jurusanList = mysqli_query($conn, "SELECT * FROM jurusan WHERE deleted_at IS NULL");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Form Biodata Mahasiswa</h1>
            <p>Kelola data mahasiswa dengan mudah</p>
        </header>

        <div class="back-button-container">
            <button class="back-button" onclick="location.href='index.php'">
                <span class="button-icon">←</span> Kembali ke Dashboard
            </button>
        </div>

        <div class="form-section">
            <?php if (!empty($message)) echo $message; ?>
            
            <div class="form-card">
                <h2>Tambah Mahasiswa Baru</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Nama:</label>
                        <input type="text" name="nama" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label>Umur:</label>
                        <input type="number" name="umur" required class="form-input" min="17" max="50">
                    </div>
                    <div class="form-group">
                        <label>Jurusan:</label>
                        <select name="jurusan_id" required class="form-input">
                            <option value="">-- Pilih Jurusan --</option>
                            <?php while ($j = mysqli_fetch_assoc($jurusanList)) { ?>
                                <option value="<?= $j['id'] ?>"><?= htmlspecialchars($j['nama']) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-submit-container">
                        <button type="submit" class="submit-button">
                            <span class="button-icon">➕</span> Tambah Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-section">
            <h2>Daftar Mahasiswa</h2>
            
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Umur</th>
                            <th>Jurusan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($hasil) > 0) { 
                            $i=1;
                            while($row = mysqli_fetch_assoc($hasil)) { ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['umur']) ?></td>
                                <td><?= htmlspecialchars($row['jurusan'] ?? '-') ?></td>
                                <td class="action-buttons">
                                    <button class="edit-button" onclick="location.href='action/edit.php?id=<?= $row['id'] ?>&table=mahasiswa'">
                                        <span class="button-icon">✏️</span> Edit
                                    </button> 
                                    <button class="delete-button" onclick="if(confirm('Yakin ingin menghapus data?')) location.href='action/delete.php?id=<?= $row['id'] ?>&table=mahasiswa'">
                                        <span class="button-icon">🗑️</span> Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php }} else { ?>
                            <tr>
                                <td colspan="5" class="no-data">
                                    <div class="empty-state">
                                        <span class="empty-icon">👨‍🎓</span>
                                        <p>Belum ada data mahasiswa</p>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>