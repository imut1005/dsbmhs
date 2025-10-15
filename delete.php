<?php
include '../koneksi.php';

$id = $_GET['id'];
$table = $_GET['table'];

mysqli_query($conn, "UPDATE $table SET deleted_at=NOW() WHERE id='$id'");

if ($table == 'mahasiswa') {
    header("Location: ../mahasiswa.php?success=2");
} else {
    header("Location: ../jurusan.php?success=2");
}
exit();
?>
