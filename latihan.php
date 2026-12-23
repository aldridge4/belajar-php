<?php
$hasilPesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $materi = trim($_POST["materi"] ?? "");

    if ($nama !== "" && $materi !== "") {
        $hasilPesan = "Halo " . htmlspecialchars($nama) . ", kamu memilih belajar " . htmlspecialchars($materi) . " (dikirim lewat POST).";
    } else {
        $hasilPesan = "Silakan isi nama dan materi terlebih dahulu.";
    }
} elseif (isset($_GET["cari"]) && $_GET["cari"] !== "") {
    $hasilPesan = "Hasil pencarian GET untuk: " . htmlspecialchars($_GET["cari"]);
}
?>
<?php
$hasilPesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $materi = trim($_POST["materi"] ?? "");

    if ($nama !== "" && $materi !== "") {
        $hasilPesan = "Halo " . htmlspecialchars($nama) . ", kamu memilih belajar " . htmlspecialchars($materi) . " (dikirim lewat POST).";
    } else {
        $hasilPesan = "Silakan isi nama dan materi terlebih dahulu.";
    }
} elseif (isset($_GET["cari"]) && $_GET["cari"] !== "") {
    $hasilPesan = "Hasil pencarian GET untuk: " . htmlspecialchars($_GET["cari"]);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Latihan</title>
</head>
<body>
    <?php if ($hasilPesan !== ""): ?>
    <p><?= $hasilPesan ?></p>
    <?php else: ?>
    <p>Belum ada data yang dikirim.</p>
    <?php endif; ?>
</body>
</html>