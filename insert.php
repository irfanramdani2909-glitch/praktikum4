<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "modulwebpro";

$conn = new mysqli($host, $username, $password, $database);

if($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
} else {
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];

        $sql = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nim, $nama, $jurusan);

        if($stmt->execute()) {
            header("Location: insert.php");
            echo "<p>Data berhasil disimpan.</p>";
            exit();
            } else {
            echo "<p>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();

    }
}

$conn->close();
?>