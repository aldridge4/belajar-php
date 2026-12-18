<?php

echo "Masukkan Nama Kamu: ";
$nama = trim(fgets(STDIN));

echo "Masukkan Nilai Pertama: ";
$nilai1 = (int) trim(fgets(STDIN));

echo "Nama Kamu: $nama\n";

if ($nilai1 >= 90) {
    echo "Nilai A";
} elseif ($nilai1 >= 80) {
    echo "Nilai B";
} elseif ($nilai1 >= 70) {
    echo "Nilai C";
} elseif ($nilai1 >= 60) {
    echo "Nilai D";
} else {
    echo "Nilai E";
}

$materi = ["PHP", "JavaScript", "Python", "Java", "C++"];
echo "\nMateri yang dipelajari: " . implode(", ", $materi) . "\n";