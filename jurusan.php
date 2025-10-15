<?php
include 'koneksi.php';
$message = '';

$nama = $_POST['nama'] ?? '';

if ($nama != '') {
    $queryTambah = "INSERT INTO jurusan (nama) VALUES ('$nama')";
    if (mysqli_query($conn, $queryTambah)) {
        header("Location: jurusan.php?success=1");
        exit();
    } else {
        $message = '<div class="error-message">Gagal menambah data jurusan!</div>';
    }
}

if (isset($_GET['success'])) {
    if ($_GET['success'] == '1') $message = '<div class="success-message">Data berhasil ditambahkan!</div>';
    if ($_GET['success'] == '2') $message = '<div class="success-message">Data berhasil dihapus!</div>';
    if ($_GET['success'] == '3') $message = '<div class="success-message">Data berhasil diperbarui!</div>';
}

$hasil = mysqli_query($conn, "SELECT * FROM jurusan WHERE deleted_at IS NULL ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jurusan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Data Jurusan</h1>
            <p>Kelola program studi dan jurusan</p>
        </header>

        <div class="back-button-container">
            <button class="back-button" onclick="location.href='index.php'">
                <span class="button-icon">←</span> Kembali ke Dashboard
            </button>
        </div>

        <div class="form-section">
            <?php if (!empty($message)) echo $message; ?>
            
            <div class="form-card">
                <h2>Tambah Jurusan Baru</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Nama Jurusan:</label>
                        <input type="text" name="nama" required class="form-input" placeholder="Masukkan nama jurusan">
                    </div>
                    <div class="form-submit-container">
                        <button type="submit" class="submit-button">
                            <span class="button-icon">➕</span> Tambah Jurusan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-section">
            <h2>Daftar Jurusan</h2>
            
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Jurusan</th>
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
                                <td class="action-buttons">
                                    <button class="edit-button" onclick="location.href='action/edit.php?id=<?= $row['id'] ?>&table=jurusan'">
                                        <span class="button-icon">✏️</span> Edit
                                    </button> 
                                    <button class="delete-button" onclick="if(confirm('Yakin ingin menghapus jurusan ini?')) location.href='action/delete.php?id=<?= $row['id'] ?>&table=jurusan'">
                                        <span class="button-icon">🗑️</span> Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php }} else { ?>
                            <tr>
                                <td colspan="3" class="no-data">
                                    <div class="empty-state">
                                        <span class="empty-icon">📚</span>
                                        <p>Belum ada data jurusan</p>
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