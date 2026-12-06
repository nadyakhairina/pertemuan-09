<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\NilaiTidakValidException;
use App\Exceptions\SaldoTidakCukupException;
use App\Rekening;
use App\Siswa;
use PHPUnit\Framework\TestCase;

class TransaksiTest extends TestCase
{
    // --- SKENARIO BERHASIL (3) ---

    public function testSetNilaiValidBerhasil(): void
    {
        $siswa = new Siswa('Nadya Khairina');
        $siswa->setNilai(88);

        $this->assertSame(88, $siswa->getNilai());
    }

    public function testSetNilaiBatasBawahDanAtasBerhasil(): void
    {
        $siswa = new Siswa('Nadya Khairina');
        $siswa->setNilai(0);
        $this->assertSame(0, $siswa->getNilai());

        $siswa->setNilai(100);
        $this->assertSame(100, $siswa->getNilai());
    }

    public function testTarikSaldoBerhasilMengurangiSaldo(): void
    {
        $rekening = new Rekening(100000.0);
        $sisaSaldo = $rekening->tarik(40000.0);

        $this->assertSame(60000.0, $sisaSaldo);
        $this->assertSame(60000.0, $rekening->getSaldo());
    }

    // --- SKENARIO GAGAL / EXCEPTION (3) ---

    public function testSetNilaiLebihDariSeratusMelemparException(): void
    {
        $this->expectException(NilaiTidakValidException::class);

        $siswa = new Siswa('Nadya Khairina');
        $siswa->setNilai(150);
    }

    public function testSetNilaiNegatifMelemparException(): void
    {
        $this->expectException(NilaiTidakValidException::class);

        $siswa = new Siswa('Nadya Khairina');
        $siswa->setNilai(-10);
    }

    public function testTarikMelebihiSaldoMelemparException(): void
    {
        $this->expectException(SaldoTidakCukupException::class);

        $rekening = new Rekening(50000.0);
        $rekening->tarik(75000.0);
    }
}
