<?php
do {
    echo "Masukkan Sisi A: ";
    $sisiA = (int) trim(fgets(STDIN));

    echo "Masukkan Sisi B: ";
    $sisiB = (int) trim(fgets(STDIN));

    echo "Masukkan Sisi C: ";
    $sisiC = (int) trim(fgets(STDIN));

    // Memeriksa apakah membentuk segitiga
    if (
        $sisiA <= 0 || $sisiB <= 0 || $sisiC <= 0 ||
        $sisiA + $sisiB <= $sisiC ||
        $sisiA + $sisiC <= $sisiB ||
        $sisiB + $sisiC <= $sisiA
    ) {
        $hasil = "Bukan Segitiga";
    }
    // Segitiga sama sisi
    elseif ($sisiA == $sisiB && $sisiB == $sisiC) {
        $hasil = "Segitiga Sama Sisi";
    }
    // Segitiga sama kaki
    elseif (
        $sisiA == $sisiB ||
        $sisiA == $sisiC ||
        $sisiB == $sisiC
    ) {
        $hasil = "Segitiga Sama Kaki";
    }
    // Segitiga siku-siku
    elseif (
        $sisiA ** 2 + $sisiB ** 2 == $sisiC ** 2 ||
        $sisiA ** 2 + $sisiC ** 2 == $sisiB ** 2 ||
        $sisiB ** 2 + $sisiC ** 2 == $sisiA ** 2
    ) {
        $hasil = "Segitiga Siku-siku";
    }
    // Segitiga sembarang
    else {
        $hasil = "Segitiga Sembarang";
    }

    echo "\nMerupakan " . $hasil . "\n\n";

    echo "Ingin mengulanginya lagi? (Y/N): ";
    $ulangi = strtoupper(trim(fgets(STDIN)));

} while ($ulangi == "Y");

echo "\nProgram Berhenti\n";
echo "Terima kasih telah menggunakan program saya ^^ \n";
?>
