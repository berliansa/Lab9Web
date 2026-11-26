<?php

// 1. Konversi Celcius ke Fahrenheit
function konversiCelciusKeFahrenheit($c) {
    return ($c * 9/5) + 32;
}

// 2. Menentukan status nilai
function tentukanStatusNilai($nilai) {
    if ($nilai >= 80) {
        return "A";
    } elseif ($nilai >= 70) {
        return "B";
    } elseif ($nilai >= 60) {
        return "C";
    } else {
        return "D";
    }
}

// 3. Menghitung total belanja
function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}

function e($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $maks = 50): string {
    if (strlen($teks) <= $maks) {
        return $teks;
    }

    return substr($teks, 0, $maks) . '...';
}

function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function showFlash(): void {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];

        echo '<p class="' . e($flash['type']) . '">';
        echo e($flash['message']);
        echo '</p>';

        unset($_SESSION['flash']);
    }
}
?>