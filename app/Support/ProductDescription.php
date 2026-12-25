<?php

namespace App\Support;

/**
 * Mengubah deskripsi produk (teks biasa dengan emoji, strip, dan baris-baris pendek) menjadi blok yang rapi:
 * paragraf pembuka, judul bagian, dan daftar. Isi teks tidak diubah, hanya ditata ulang untuk dibaca.
 *
 * Blok yang dihasilkan:
 *  ['type' => 'p', 'text' => string]
 *  ['type' => 'heading', 'icon' => ?string, 'text' => string]
 *  ['type' => 'list', 'ordered' => bool, 'start' => ?int, 'items' => [['kind' => 'dot|num|check|cross|emoji', 'icon' => ?string, 'label' => ?string, 'text' => string]]]
 */
class ProductDescription
{
    private const EMOJI = '(?:[\p{So}\p{Sk}\x{200D}\x{FE0F}])+';
    private const CHECK = ['✔', '✅', '☑', '✓'];
    private const CROSS = ['❌', '✖', '✗', '❎'];
    private const MAX_HEADING = 90;
    private const MAX_SHORT_EMOJI_HEADING = 44;
    private const MAX_PLAIN_ITEM = 170;

    public static function parse(?string $raw): array
    {
        $lines = self::tokenize((string) $raw);
        $blocks = [];
        $list = null;
        $afterHeading = false;
        $ordered = false;
        $n = count($lines);

        for ($i = 0; $i < $n; $i++) {
            $l = $lines[$i];

            // Baris kosong menutup daftar yang sedang berjalan (butir setelahnya memulai daftar baru)
            if ($l['blankBefore'] && $list !== null) {
                $blocks[] = $list;
                $list = null;
            }

            if ($l['kind'] === 'heading') {
                if ($list !== null) { $blocks[] = $list; $list = null; }
                $blocks[] = ['type' => 'heading', 'icon' => $l['icon'], 'text' => rtrim($l['body'], " :\t")];
                $afterHeading = true;
                $ordered = (bool) preg_match('/cara\s+(pakai|penggunaan|pemakaian)|langkah|aturan\s+pakai/iu', $l['body']);
                continue;
            }

            if ($l['kind'] === 'item') {
                $list ??= ['type' => 'list', 'ordered' => $ordered, 'items' => []];
                // Butir yang ditulis bernomor ("1. ...", "1️⃣ ...") selalu jadi daftar bernomor
                if ($l['marker'] === 'num') { $list['ordered'] = true; }
                $list['items'][] = self::item($l);
                continue;
            }

            // Teks biasa. Di bawah judul, kumpulan baris pendek berurutan dianggap daftar tanpa tanda.
            if ($afterHeading && self::startsPlainList($lines, $i)) {
                $list ??= ['type' => 'list', 'ordered' => $ordered, 'items' => []];
                $list['items'][] = self::item($l + ['marker' => null]);
                continue;
            }

            if ($list !== null) { $blocks[] = $list; $list = null; }
            $blocks[] = ['type' => 'p', 'text' => $l['body']];
        }

        if ($list !== null) { $blocks[] = $list; }

        // Nomor berlanjut dalam satu bagian meski langkahnya dipisah baris kosong; judul baru mulai lagi dari 1
        $next = 1;
        foreach ($blocks as &$b) {
            if ($b['type'] === 'heading') {
                $next = 1;
            } elseif ($b['type'] === 'list' && $b['ordered']) {
                $b['start'] = $next;
                $next += count($b['items']);
            }
        }
        unset($b);

        return $blocks;
    }

    /** Pecah teks menjadi baris bertanda: jenis (heading/item/text), emoji pembuka, isi, dan apakah didahului baris kosong. */
    private static function tokenize(string $raw): array
    {
        $raw = str_replace(["\r\n", "\r"], "\n", $raw);
        $out = [];
        $blank = true;

        foreach (explode("\n", $raw) as $line) {
            $t = trim($line);
            if ($t === '') {
                $blank = true;
                continue;
            }
            $out[] = ['raw' => $t, 'blankBefore' => $blank, 'marker' => null, 'icon' => null, 'body' => $t, 'kind' => 'text'];
            $blank = false;
        }

        foreach ($out as $i => &$l) {
            $t = $l['raw'];
            if (preg_match('/^([-•*–])\s+(.+)$/u', $t, $m)) {
                $l['marker'] = 'dot';
                $l['body'] = $m[2];
            } elseif (preg_match('/^\d{1,2}(?:[.)]\s+|\x{FE0F}?\x{20E3}\s*)(.+)$/u', $t, $m)) {
                // "1. Langkah", "2) Langkah", "3️⃣ Langkah": nomornya dibuang, diganti nomor daftar
                $l['marker'] = 'num';
                $l['body'] = $m[1];
            } elseif (preg_match('/^(' . self::EMOJI . ')\s*(.*)$/u', $t, $m) && $m[2] !== '') {
                $l['icon'] = $m[1];
                $l['body'] = $m[2];
                $base = self::baseIcon($m[1]);
                $l['marker'] = in_array($base, self::CHECK, true) ? 'check' : (in_array($base, self::CROSS, true) ? 'cross' : 'emoji');
            }
        }
        unset($l);

        // Jenis tiap baris
        foreach ($out as $i => &$l) {
            $body = $l['body'];
            $endsColon = str_ends_with($body, ':') && mb_strlen($body) <= self::MAX_HEADING;
            // Kalimat pembuka seperti "Lotion ini cocok untuk:" tetap paragraf; "Manfaat:" di baris pertama tetap judul
            if ($endsColon && $i === 0 && $l['marker'] === null && count(preg_split('/\s+/u', $body)) > 3) {
                $endsColon = false;
            }

            if (in_array($l['marker'], ['check', 'cross', 'dot', 'num'], true) && !$endsColon) {
                $l['kind'] = 'item';
            } elseif ($endsColon) {
                $l['kind'] = 'heading';
            } elseif ($l['marker'] === 'emoji') {
                $l['kind'] = self::emojiLineIsHeading($out, $i) ? 'heading' : 'item';
            } elseif ($l['marker'] === null && self::plainLineIsHeading($out, $i)) {
                $l['kind'] = 'heading';
            }
        }
        unset($l);

        return $out;
    }

    /**
     * Judul polos seperti "Manfaat Utama" atau "Cara Pakai": baris pendek berhuruf kapital di awal, tanpa tanda baca akhir,
     * didahului baris kosong dan disusul isi. Baris pertama deskripsi dan baris tepat setelah judul lain tidak dihitung.
     */
    private static function plainLineIsHeading(array $lines, int $i): bool
    {
        $l = $lines[$i];
        $body = $l['body'];
        $prev = $lines[$i - 1] ?? null;

        if ($i === 0 || !$l['blankBefore'] || !isset($lines[$i + 1]) || ($prev && $prev['kind'] === 'heading')) {
            return false;
        }
        if (mb_strlen($body) > 40 || preg_match('/[.!?,;]$|→|:\s/u', $body) || !preg_match('/^\p{Lu}/u', $body)) {
            return false;
        }

        return count(preg_split('/\s+/u', $body)) <= 6;
    }

    /** Baris berawalan emoji yang pendek dan tanpa tanda baca akhir adalah judul bila disusul isi yang bukan emoji juga. */
    private static function emojiLineIsHeading(array $lines, int $i): bool
    {
        $body = $lines[$i]['body'];
        if (mb_strlen($body) > self::MAX_SHORT_EMOJI_HEADING || preg_match('/[.!?]$|\s→\s|:\s/u', $body)) {
            return false;
        }

        $next = $lines[$i + 1] ?? null;
        $prev = $lines[$i - 1] ?? null;
        if ($next === null) {
            return false;
        }
        // Emoji yang sama berulang di baris berikutnya (📌 ... / 📌 ...) adalah penanda butir, bukan judul
        if ($next['marker'] === 'emoji' && !$next['blankBefore'] && self::baseIcon($next['icon']) === self::baseIcon($lines[$i]['icon'])) {
            return false;
        }
        // Disusul emoji juga dan tidak ada baris kosong di antara: ini deretan butir, bukan judul
        if ($next['marker'] === 'emoji' && !$next['blankBefore'] && !$lines[$i]['blankBefore']) {
            return false;
        }
        // Butir emoji yang diapit butir emoji lain ikut daftar
        if ($prev && $prev['marker'] === 'emoji' && !$lines[$i]['blankBefore'] && $next['marker'] === 'emoji') {
            return false;
        }

        return $next['marker'] !== 'emoji' || $next['blankBefore'] || $lines[$i]['blankBefore'];
    }

    /**
     * Baris teks ini bagian dari daftar tanpa tanda: ia dan tetangganya (tanpa baris kosong di antaranya) semuanya
     * baris pendek, dan jumlahnya setidaknya dua. Satu baris pendek sendirian tetap paragraf.
     */
    private static function startsPlainList(array $lines, int $i): bool
    {
        $short = fn ($x) => $x && $x['kind'] === 'text' && mb_strlen($x['body']) <= self::MAX_PLAIN_ITEM;
        if (!$short($lines[$i])) {
            return false;
        }

        // Cari awal deretan (baris yang didahului baris kosong), lalu hitung panjang deretan pendek berurutan
        $start = $i;
        while ($start > 0 && !$lines[$start]['blankBefore'] && $short($lines[$start - 1])) {
            $start--;
        }
        $end = $i;
        while ($short($lines[$end + 1] ?? null) && !$lines[$end + 1]['blankBefore']) {
            $end++;
        }

        return ($end - $start + 1) >= 2;
    }

    /** Emoji tanpa pemilih variasi/penyambung, agar ✔ dan ✔️ dianggap sama. */
    private static function baseIcon(?string $icon): string
    {
        return preg_replace('/[\x{FE0F}\x{200D}]/u', '', (string) $icon);
    }

    /** Satu butir daftar: pisahkan "Label: isi" atau "Label → isi" agar labelnya bisa ditebalkan. */
    private static function item(array $l): array
    {
        $kind = $l['marker'] ?? 'dot';
        $text = $l['body'];
        $label = null;

        if (preg_match('/^(.{2,42}?)\s*(?:→|:\s)\s*(.+)$/u', $text, $m) && !preg_match('#^https?$#i', $m[1]) && count(preg_split('/\s+/u', trim($m[1]))) <= 6) {
            $label = rtrim($m[1], ' :');
            $text = $m[2];
        }

        return [
            'kind'  => $kind === 'emoji' ? 'emoji' : ($kind ?: 'dot'),
            'icon'  => in_array($kind, ['emoji'], true) ? $l['icon'] : null,
            'label' => $label,
            'text'  => $text,
        ];
    }
}
