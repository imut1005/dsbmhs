<?php
include '../koneksi.php';

$id = $_GET['id'];
$table = $_GET['table'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    if ($table == 'mahasiswa') {
        $umur = $_POST['umur'];
        $jurusan_id = $_POST['jurusan_id'];
        mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', umur='$umur', jurusan_id='$jurusan_id', updated_at=NOW() WHERE id='$id'");
        header("Location: ../mahasiswa.php?success=3");
    } else {
        mysqli_query($conn, "UPDATE jurusan SET nama='$nama', updated_at=NOW() WHERE id='$id'");
        header("Location: ../jurusan.php?success=3");
    }
    exit();
}

if ($table == 'mahasiswa') {
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'"));
    $jurusan = mysqli_query($conn, "SELECT * FROM jurusan WHERE deleted_at IS NULL");
} else {
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jurusan WHERE id='$id'"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Edit Data <?= ucfirst($table) ?></h1>
            <p>Perbarui informasi <?= $table == 'mahasiswa' ? 'mahasiswa' : 'jurusan' ?></p>
        </header>

        <div class="back-button-container">
            <button class="back-button" onclick="history.back()">
                <span class="button-icon">←</span> Kembali
            </button>
        </div>

        <div class="form-section">
            <div class="form-card">
                <form method="POST">
                    <div class="form-group">
                        <label>Nama <?= $table == 'mahasiswa' ? 'Mahasiswa' : 'Jurusan' ?>:</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required class="form-input" placeholder="Masukkan nama <?= $table == 'mahasiswa' ? 'mahasiswa' : 'jurusan' ?>">
                    </div>
                    
                    <?php if ($table == 'mahasiswa') { ?>
                    <div class="form-group">
                        <label>Umur:</label>
                        <input type="number" name="umur" value="<?= htmlspecialchars($data['umur']) ?>" required class="form-input" min="17" max="50" placeholder="Masukkan umur">
                    </div>
                    <div class="form-group">
                        <label>Jurusan:</label>
                        <select name="jurusan_id" required class="form-input">
                            <option value="">-- Pilih Jurusan --</option>
                            <?php while($j = mysqli_fetch_assoc($jurusan)) { ?>
                                <option value="<?= $j['id'] ?>" <?= $data['jurusan_id']==$j['id']?'selected':'' ?>>
                                    <?= htmlspecialchars($j['nama']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <?php } ?>
                    
                    <div class="form-submit-container">
                        <button type="submit" class="submit-button">
                            <span class="button-icon">💾</span> Simpan Perubahan
                        </button>
                        <button type="button" class="cancel-button" onclick="history.back()">
                            <span class="button-icon">❌</span> Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
<script>
// Validasi real-time
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('.form-input');
    
    inputs.forEach(input => {
        // Validasi saat input berubah
        input.addEventListener('input', function() {
            validateField(this);
        });
        
        // Validasi saat kehilangan fokus
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });
    
    function validateField(field) {
        if (field.value.trim() === '') {
            field.style.borderColor = '#f44336';
            field.style.boxShadow = '0 0 0 2px rgba(244, 67, 54, 0.2)';
        } else {
            field.style.borderColor = '#4caf50';
            field.style.boxShadow = '0 0 0 2px rgba(76, 175, 80, 0.2)';
        }
    }
    
    // Loading state saat form submit
    form.addEventListener('submit', function() {
        const submitBtn = form.querySelector('.submit-button');
        submitBtn.classList.add('form-loading');
        submitBtn.innerHTML = '<span class="button-icon">⏳</span> Menyimpan...';
    });
});
</script>
</html>