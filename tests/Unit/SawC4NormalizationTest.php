<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Unit Test: Normalisasi C4 (Turnover - Cost Criterion)
 * Rumus baru: R_ij = (Min(Xj) + 1) / (Xij + 1)
 *
 * Keuntungan vs rumus lama (Min/X):
 *  - Turnover 0 = kondisi TERBAIK -> R = 1.0 (benar secara semantik).
 *  - Jika Min=0, pemain lain tetap proporsional, tidak semua nol.
 *  - Penyebut (X+1) >= 1 -> tidak ada risiko pembagian nol.
 */
class SawC4NormalizationTest extends TestCase
{
    private function normalizeC4(array $turnoverValues): array
    {
        $min = min($turnoverValues);
        return array_map(fn(float $x) => ($min + 1) / ($x + 1), $turnoverValues);
    }

    public function test_c4_campuran_0_2_4(): void
    {
        $r = $this->normalizeC4([0.0, 2.0, 4.0]);
        $this->assertEqualsWithDelta(1.0000, $r[0], 1e-4, 'TO=0 harus R4=1.0000');
        $this->assertEqualsWithDelta(1 / 3,  $r[1], 1e-4, 'TO=2 harus R4=0.3333');
        $this->assertEqualsWithDelta(1 / 5,  $r[2], 1e-4, 'TO=4 harus R4=0.2000');
    }

    public function test_c4_semua_nol(): void
    {
        $result = $this->normalizeC4([0.0, 0.0, 0.0]);
        foreach ($result as $i => $v) {
            $this->assertEqualsWithDelta(1.0, $v, 1e-4, "Semua nol: pemain[$i] harus R4=1.0");
        }
    }

    public function test_c4_tanpa_nol(): void
    {
        $r = $this->normalizeC4([1.0, 3.0, 5.0]);
        $this->assertEqualsWithDelta(1.0,   $r[0], 1e-4, 'TO=1 harus R4=1.0');
        $this->assertEqualsWithDelta(0.5,   $r[1], 1e-4, 'TO=3 harus R4=0.5');
        $this->assertEqualsWithDelta(1 / 3, $r[2], 1e-4, 'TO=5 harus R4=0.3333');
    }

    public function test_c4_satu_pemain(): void
    {
        foreach ([0.0, 3.0, 7.5] as $to) {
            $r = $this->normalizeC4([$to]);
            $this->assertEqualsWithDelta(1.0, $r[0], 1e-4, "Satu pemain TO=$to harus R4=1.0");
        }
    }
}