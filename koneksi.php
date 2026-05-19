<?php
$conn = mysqli_connect("localhost", "root", "", "cecomil_yuk");
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>