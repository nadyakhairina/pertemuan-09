<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Exceptions\NilaiTidakValidException;
use App\Exceptions\SaldoTidakCukupException;
use App\Rekening;
use App\Siswa;

try {
    (new Siswa('Nadya Khairina'))->setNilai(150);
} catch (NilaiTidakValidException $e) {
    echo 'Tertangkap: ' . $e->getMessage() . "\n";
}

try {
    $rekening = new Rekening(100000.0);
    echo 'Sisa saldo setelah tarik 40.000: ' . $rekening->tarik(40000.0) . "\n";
    $rekening->tarik(100000.0);
} catch (SaldoTidakCukupException $e) {
    echo 'Tertangkap: ' . $e->getMessage() . "\n";
}
