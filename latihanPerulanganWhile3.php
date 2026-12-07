<?php

function konversiNilai($huruf) {
    $nilai = [
        "A"  => 4.00,
        "A-" => 3.75,
        "B+" => 3.50,
        "B"  => 3.00,
        "B-" => 2.75,
        "C+" => 2.50,
        "C"  => 2.00,
        "C-" => 1.75,
        "D"  => 1.50,
        "E"  => 1.20
    ];

    $huruf = strtoupper(trim($huruf));

    return $nilai[$huruf] ?? null;
}

function predikat($rataRata) {
    if ($rataRata >= 3.50) {
        return "A";
    } elseif ($rataRata >= 3.00) {
        return "B";
    } elseif ($rataRata >= 2.00) {
        return "C";
    } elseif ($rataRata >= 1.50) {
        return "D";
    } else {
        return "E";
    }
}

$total = 0;
$jumlah = 0;

while (true) {
    echo "Masukkan Kategori Nilai (Tekan Enter Untuk Berhenti): ";
    $huruf = trim(fgets(STDIN));

    if ($huruf == "") {
        break;
    }

    $angka = konversiNilai($huruf);

    if ($angka === null) {
        echo "Kategori nilai tidak valid!\n";
        continue;
    }

    echo "Nilai angka: " . number_format($angka, 2) . "\n";

    $total += $angka;
    $jumlah++;
}

if ($jumlah > 0) {
    $rataRata = $total / $jumlah;

    echo "\nRata-rata nilainya adalah "
        . number_format($rataRata, 2)
        . " dengan Predikat "
        . predikat($rataRata) . "\n";
} else {
    echo "Belum ada nilai yang dimasukkan.\n";
}
?>
