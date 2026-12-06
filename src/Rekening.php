<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\SaldoTidakCukupException;

class Rekening
{
    private float $saldo;

    public function __construct(float $saldo = 0.0)
    {
        if ($saldo < 0) {
            throw new SaldoTidakCukupException('Saldo awal tidak boleh negatif.');
        }

        $this->saldo = $saldo;
    }

    /**
     * @throws SaldoTidakCukupException
     */
    public function tarik(float $jumlah): float
    {
        if ($jumlah <= 0) {
            throw new SaldoTidakCukupException('Jumlah penarikan harus lebih dari 0.');
        }

        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                "Saldo tidak cukup untuk menarik {$jumlah}. Saldo tersedia: {$this->saldo}."
            );
        }

        $this->saldo -= $jumlah;

        return $this->saldo;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}
