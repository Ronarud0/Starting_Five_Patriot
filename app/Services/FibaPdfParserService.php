<?php

namespace App\Services;

use Carbon\Carbon;
use Exception;
use InvalidArgumentException;
use Smalot\PdfParser\Config;
use Smalot\PdfParser\Parser;

class FibaPdfParserService
{
    /**
     * Parse file PDF FIBA Box Score (Genius Sports) dan ambil HANYA data statistik tim sendiri.
     * Mampu mendeteksi apakah tim sendiri berada di tabel atas (Tim 1/Home) atau tabel bawah (Tim 2/Away).
     *
     * @param string $filePath Path ke file PDF (temporary upload)
     * @return array
     * @throws InvalidArgumentException
     */
    public function parse(string $filePath): array
    {
        if (!file_exists($filePath)) {
            throw new InvalidArgumentException('File PDF tidak ditemukan.');
        }

        $timSendiri = config('tim.nama', 'SCU');
        $hashFile = sha1_file($filePath);

        // Konfigurasi Smalot untuk menyertakan font info (membantu filter layer teks)
        $config = new Config();
        $config->setDataTmFontInfoHasToBeIncluded(true);

        try {
            $parser = new Parser([], $config);
            $pdf = $parser->parseFile($filePath);
            $pages = $pdf->getPages();

            if (empty($pages)) {
                throw new InvalidArgumentException('File PDF kosong atau tidak dapat dibaca.');
            }
        } catch (Exception $e) {
            throw new InvalidArgumentException('Gagal memproses file PDF: ' . $e->getMessage());
        }

        $page0 = $pages[0];
        $fullText = $page0->getText();

        // 1. Validasi apakah ini PDF Box Score FIBA
        if (stripos($fullText, 'Box Score') === false && stripos($fullText, 'FIBA') === false) {
            throw new InvalidArgumentException('File yang diupload bukan file FIBA Box Score yang valid.');
        }

        // 2. Ekstraksi Tanggal Pertandingan (kemunculan pola "Thu 10 Sep 2026", "Tue 22 Sep 2026")
        $tanggal = null;
        if (preg_match('/(?:Mon|Tue|Wed|Thu|Fri|Sat|Sun)\s+(\d{1,2})\s+([A-Za-z]{3})\s+(\d{4})/u', $fullText, $dateMatch)) {
            try {
                $tanggal = Carbon::parse("{$dateMatch[1]} {$dateMatch[2]} {$dateMatch[3]}")->format('Y-m-d');
            } catch (Exception $e) {
                $tanggal = null;
            }
        }

        if (!$tanggal) {
            throw new InvalidArgumentException('Tanggal pertandingan tidak dapat ditemukan dalam file PDF.');
        }

        // 3. Ekstraksi Header Tim dari fullText
        // Pada dokumen FIBA, header tim muncul dalam urutan: Tim 1 (atas) kemudian Tim 2 (bawah)
        $teamHeaders = [];
        if (preg_match_all('/([A-Za-z0-9\s\.\-\']+?)\s*\(([A-Za-z0-9]{2,5})\)\s*(?:[\x{200B}-\x{200D}\x{FEFF}\s]*Assistant Coach|\s*$)/mu', $fullText, $tmMatches, PREG_SET_ORDER)) {
            foreach ($tmMatches as $tm) {
                $rawName = trim(preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $tm[1]));
                $cleanName = trim(preg_replace('/^Coach:\s*/i', '', $rawName));
                $code = trim($tm[2]);
                $teamHeaders[] = [
                    'name' => $cleanName,
                    'code' => $code,
                ];
            }
        }

        // 4. Kumpulkan token dari dataTm dengan filter font size tabel (font size 15 untuk Genius Sports)
        $dataTm = $page0->getDataTm();
        $linesByY = [];

        foreach ($dataTm as $item) {
            $fontSize = (string)($item[3] ?? '');
            // Filter font size '15' untuk mengambil baris konten tabel dan membuang watermark/judul latar belakang
            if ($fontSize === '15') {
                $y = round((float)$item[0][5], 1);
                $linesByY[$y][] = [
                    'x'    => (float)$item[0][4],
                    'text' => $item[1],
                ];
            }
        }

        krsort($linesByY);

        $assembledLines = [];
        foreach ($linesByY as $y => $items) {
            usort($items, fn($a, $b) => $a['x'] <=> $b['x']);
            $line = '';
            $lastX = null;
            foreach ($items as $it) {
                if ($lastX !== null && ($it['x'] - $lastX) >= 6 && substr($line, -1) !== ' ' && $it['text'] !== ' ') {
                    $line .= ' ';
                }
                $line .= $it['text'];
                $lastX = $it['x'];
            }
            $cleanLine = preg_replace('/\s+/u', ' ', trim($line));
            $cleanLine = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $cleanLine);
            $assembledLines[] = ['y' => $y, 'text' => $cleanLine];
        }

        // 5. Cari baris Totals untuk memisahkan tabel Tim 1 dan Tim 2
        $totalsLines = [];
        foreach ($assembledLines as $l) {
            if (preg_match('/^Totals\b/i', $l['text'])) {
                $totalsLines[] = $l;
            }
        }

        // Default koordinat Y untuk pemisah jika tidak ditemukan 2 Totals
        $tot1Y = $totalsLines[0]['y'] ?? 300.0;
        $tot2Y = $totalsLines[1]['y'] ?? 54.0;

        $team1Lines = array_values(array_filter($assembledLines, fn($l) => $l['y'] > $tot1Y));
        $team2Lines = array_values(array_filter($assembledLines, fn($l) => $l['y'] < $tot1Y && $l['y'] > $tot2Y));

        // 6. Cek Tim Sendiri: apakah Tim 1 (Home/atas) atau Tim 2 (Away/bawah)
        $ourKeywords = array_unique(array_filter([
            $timSendiri,
            'SCU',
            'SOEGIJAPRANATA',
            'UNIKA',
        ]));

        $checkMatchesOurTeam = function($name, $code) use ($ourKeywords) {
            foreach ($ourKeywords as $kw) {
                if (strcasecmp($code, $kw) === 0 || stripos($name, $kw) !== false) {
                    return true;
                }
            }
            return false;
        };

        $team1IsOurs = false;
        $team2IsOurs = false;

        if (isset($teamHeaders[0])) {
            $team1IsOurs = $checkMatchesOurTeam($teamHeaders[0]['name'], $teamHeaders[0]['code']);
        }
        if (isset($teamHeaders[1])) {
            $team2IsOurs = $checkMatchesOurTeam($teamHeaders[1]['name'], $teamHeaders[1]['code']);
        }

        // Fallback jika tidak terdeteksi dari header: cari kata kunci pada fullText atau baris atas
        if (!$team1IsOurs && !$team2IsOurs) {
            // Cek apakah tim 2 mengandung kata kunci tim sendiri
            if (isset($teamHeaders[1]) && stripos($teamHeaders[1]['name'], 'SOEGIJAPRANATA') !== false) {
                $team2IsOurs = true;
            } else {
                $team1IsOurs = true;
            }
        }

        // Tentukan baris tim sendiri, totals line tim sendiri, dan nama tim lawan
        if ($team2IsOurs) {
            $ourLines = $team2Lines;
            $ourTotalsLine = $totalsLines[1] ?? ($totalsLines[0] ?? null);
            $opponentName = $teamHeaders[0]['name'] ?? 'Lawan';
        } else {
            $ourLines = $team1Lines;
            $ourTotalsLine = $totalsLines[0] ?? null;
            $opponentName = $teamHeaders[1]['name'] ?? 'Lawan';
        }

        // Bersihkan nama tim lawan
        $opponentName = trim(preg_replace('/^Coach:\s*/i', '', $opponentName));
        if (empty($opponentName)) {
            $opponentName = 'Lawan';
        }

        // 7. Regex Resmi FIBA Box Score:
        // Support persentase dengan titik (0.0, 100.0) maupun koma (0,0, 100,0)
        // Support nomor dengan awalan starter * dan titik nama (. GIBRAN, GIBRAN .)
        $playerRegex = '#^(\*?)\s*(\d{1,2})[\s\.]+(.+?)\s+(\d{1,3}):(\d{2})\s+(\d+)/(\d+)\s+[\d,\.]+\s+(\d+)/(\d+)\s+[\d,\.]+\s+(\d+)/(\d+)\s+[\d,\.]+\s+(\d+)/(\d+)\s+[\d,\.]+\s+(\d+)\s+(\d+)\s+(\d+)\s+(\d+)\s+(\d+)\s+(\d+)\s+(\d+)\s+(\d+)\s+(\d+)\s+(-?\d+)\s+(-?\d+)\s+(\d+)$#u';
        // Regex untuk pemain yang terdaftar di roster tetapi berstatus DNP (Did Not Play)
        $dnpRegex = '#^(\*?)\s*(\d{1,2})[\s\.]+(.+?)\s+DNP$#iu';

        $cleanPlayerName = static function (string $rawName): string {
            $nama = trim($rawName);
            $nama = preg_replace('/^\.\s*/', '', $nama);
            $nama = preg_replace('/\s*\.$/', '', $nama);
            return trim($nama);
        };

        $scuPlayers = [];
        $playedCount = 0;
        $dnpCount = 0;

        foreach ($ourLines as $l) {
            if (preg_match($playerRegex, $l['text'], $m)) {
                $menit = (int)$m[4];
                $detik = (int)$m[5];
                $menitDesimal = round($menit + ($detik / 60), 2);
                $playedCount++;

                $scuPlayers[] = [
                    'nomor_punggung' => (int)$m[2],
                    'nama_pdf'       => $cleanPlayerName($m[3]),
                    'is_dnp'         => false,
                    'menit_bermain'  => $menitDesimal,
                    'poin'           => (int)$m[25], // PTS
                    'rebound'        => (int)$m[16], // TOT
                    'assist'         => (int)$m[17], // AS
                    'turnover'       => (int)$m[18], // TO
                ];
            } elseif (preg_match($dnpRegex, $l['text'], $dnpM)) {
                $dnpCount++;

                $scuPlayers[] = [
                    'nomor_punggung' => (int)$dnpM[2],
                    'nama_pdf'       => $cleanPlayerName($dnpM[3]),
                    'is_dnp'         => true,
                    'menit_bermain'  => 0,
                    'poin'           => 0,
                    'rebound'        => 0,
                    'assist'         => 0,
                    'turnover'       => 0,
                ];
            }
        }

        if ($playedCount === 0) {
            throw new InvalidArgumentException("Tidak ada baris statistik pemain tim {$timSendiri} yang berhasil dibaca dari PDF.");
        }

        // 8. Cek Konsistensi Totals PTS tim sendiri
        $scuTotalsPts = null;
        if ($ourTotalsLine && preg_match('/(\d+)\s*$/', $ourTotalsLine['text'], $totM)) {
            $scuTotalsPts = (int)$totM[1];
        }

        // Fallback Totals PTS dari ringkasan teks jika tidak terbaca dari baris totals
        if ($scuTotalsPts === null && preg_match('/(?:' . preg_quote($timSendiri, '/') . '|SOEGIJAPRANATA)\s+(\d+)/iu', $fullText, $scoreM)) {
            $scuTotalsPts = (int)$scoreM[1];
        }

        $sumPoin = array_sum(array_column($scuPlayers, 'poin'));
        $mismatch = ($scuTotalsPts !== null && $sumPoin !== $scuTotalsPts);

        return [
            'hash_file'       => $hashFile,
            'tanggal'         => $tanggal,
            'lawan'           => $opponentName,
            'tim_sendiri'     => $timSendiri,
            'totals_pts'      => $scuTotalsPts,
            'sum_player_pts'  => $sumPoin,
            'totals_mismatch' => $mismatch,
            'total_pemain'    => count($scuPlayers),
            'played_count'    => $playedCount,
            'dnp_count'       => $dnpCount,
            'pemain'          => $scuPlayers,
        ];
    }
}

