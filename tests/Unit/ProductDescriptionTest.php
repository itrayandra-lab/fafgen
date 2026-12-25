<?php

namespace Tests\Unit;

use App\Support\ProductDescription;
use PHPUnit\Framework\TestCase;

class ProductDescriptionTest extends TestCase
{
    private function types(array $blocks): array
    {
        return array_map(fn ($b) => $b['type'], $blocks);
    }

    public function test_empty_or_null_gives_no_blocks(): void
    {
        $this->assertSame([], ProductDescription::parse(null));
        $this->assertSame([], ProductDescription::parse("  \n\n  "));
    }

    public function test_plain_paragraphs_stay_paragraphs(): void
    {
        $b = ProductDescription::parse("Lotion tubuh multifungsi.\nSangat cocok untuk jemaah haji.");

        $this->assertSame(['p', 'p'], $this->types($b));
    }

    public function test_a_colon_heading_followed_by_dashes_becomes_heading_and_list(): void
    {
        $b = ProductDescription::parse("Krim bayi.\n\n👉 Fungsi utama:\n- Melembapkan kulit.\n- Melindungi dari iritasi.");

        $this->assertSame(['p', 'heading', 'list'], $this->types($b));
        $this->assertSame('Fungsi utama', $b[1]['text']);
        $this->assertSame('👉', $b[1]['icon']);
        $this->assertCount(2, $b[2]['items']);
        $this->assertSame('Melembapkan kulit.', $b[2]['items'][0]['text']);
    }

    public function test_unmarked_short_lines_under_a_heading_become_a_list(): void
    {
        $b = ProductDescription::parse("Serum.\n\nManfaat utama:\n\nMelindungi kulit dari polusi\nMencerahkan warna kulit\nMenjaga kelembapan");

        $this->assertSame(['p', 'heading', 'list'], $this->types($b));
        $this->assertCount(3, $b[2]['items']);
    }

    public function test_a_single_short_line_under_a_heading_stays_a_paragraph(): void
    {
        $b = ProductDescription::parse("Pembuka.\n\n🧴 Tekstur & Aroma\nTekstur ringan dan segar.");

        $this->assertSame(['p', 'heading', 'p'], $this->types($b));
    }

    public function test_plain_title_lines_without_colon_or_emoji_are_headings(): void
    {
        $b = ProductDescription::parse("Pembersih wajah lembut.\n\nManfaat Utama\nMembersihkan wajah secara menyeluruh\nMenjaga kelembapan kulit\n\nCocok Untuk\nSemua jenis kulit\nKulit sensitif");

        $this->assertSame(['p', 'heading', 'list', 'heading', 'list'], $this->types($b));
        $this->assertSame('Manfaat Utama', $b[1]['text']);
        $this->assertSame('Cocok Untuk', $b[3]['text']);
    }

    public function test_the_first_line_is_never_a_heading_and_a_sentence_is_not_a_heading(): void
    {
        $b = ProductDescription::parse("Judul Pendek\n\nIni kalimat lengkap yang diakhiri titik.\n\nHanya satu baris");

        $this->assertSame('p', $b[0]['type']);
        $this->assertSame('p', $b[1]['type']);
    }

    public function test_check_and_cross_markers_become_icons(): void
    {
        $b = ProductDescription::parse("Pembuka.\n\n🚫 Bebas dari\n❌ Paraben\n❌ Alkohol berlebihan\n\n✔️ Aman untuk ibu hamil\n✔️ Tekstur lembut");

        $list = array_values(array_filter($b, fn ($x) => $x['type'] === 'list'));
        $this->assertSame('cross', $list[0]['items'][0]['kind']);
        $this->assertSame('check', $list[1]['items'][0]['kind']);
    }

    public function test_label_and_arrow_pairs_split_into_bold_label_and_text(): void
    {
        $b = ProductDescription::parse("Pembuka.\n\nKandungan utama:\nNiacinamide: memperkuat skin barrier\nSunflower Oil → melembapkan bibir");

        $items = $b[2]['items'];
        $this->assertSame('Niacinamide', $items[0]['label']);
        $this->assertSame('memperkuat skin barrier', $items[0]['text']);
        $this->assertSame('Sunflower Oil', $items[1]['label']);
        $this->assertSame('melembapkan bibir', $items[1]['text']);
    }

    public function test_a_long_clause_before_a_colon_is_not_treated_as_a_label(): void
    {
        $b = ProductDescription::parse("Pembuka.\n\nCara pakai:\nGunakan secara merata pada wajah dan leher setiap pagi hari: lalu ratakan\nBilas dengan air hangat");

        $this->assertSame('list', $b[2]['type']);
        $this->assertNull($b[2]['items'][0]['label']);
    }

    public function test_usage_headings_make_a_numbered_list(): void
    {
        $b = ProductDescription::parse("Serum.\n\nCara penggunaan:\nBersihkan wajah\nTeteskan serum\nUsapkan merata");

        $this->assertTrue($b[2]['ordered']);

        $c = ProductDescription::parse("Serum.\n\nManfaat utama:\nMelembapkan\nMenenangkan");
        $this->assertFalse($c[2]['ordered']);
    }

    public function test_written_numbers_are_stripped_and_make_a_numbered_list(): void
    {
        $b = ProductDescription::parse("Serum.\n\nCara pakai:\n1. Bersihkan wajah\n2) Teteskan serum\n3️⃣ Usapkan merata");

        $this->assertSame(['p', 'heading', 'list'], $this->types($b));
        $this->assertTrue($b[2]['ordered']);
        $this->assertSame(['Bersihkan wajah', 'Teteskan serum', 'Usapkan merata'], array_column($b[2]['items'], 'text'));

        // Tanpa judul cara pakai pun tetap bernomor
        $c = ProductDescription::parse("Serum.\n\n1. Bersihkan wajah\n2. Teteskan serum");
        $this->assertTrue($c[1]['ordered']);

        // Angka biasa di awal kalimat bukan nomor langkah
        $d = ProductDescription::parse("1.5 ml cukup untuk seluruh wajah.");
        $this->assertSame('1.5 ml cukup untuk seluruh wajah.', $d[0]['text']);
    }

    public function test_numbering_continues_across_blank_lines_and_restarts_after_a_heading(): void
    {
        $b = ProductDescription::parse("Serum.\n\nCara pakai:\n- Bersihkan wajah\n\n- Teteskan serum\n\n- Usapkan merata\n\nLangkah malam:\n- Bersihkan riasan");

        $lists = array_values(array_filter($b, fn ($x) => $x['type'] === 'list'));
        $this->assertSame([1, 2, 3, 1], array_column($lists, 'start'));
    }

    public function test_repeated_emoji_bullets_are_all_items_not_a_heading(): void
    {
        $b = ProductDescription::parse("Krim stretch mark.\n\n📌 Aman digunakan oleh ibu hamil & menyusui\n📌 Tekstur lembut, mudah menyerap\n📌 Tanpa bahan berbahaya");

        $this->assertSame(['p', 'list'], $this->types($b));
        $this->assertCount(3, $b[1]['items']);
        $this->assertSame('📌', $b[1]['items'][0]['icon']);
    }

    public function test_an_opening_sentence_ending_with_a_colon_stays_a_paragraph(): void
    {
        $b = ProductDescription::parse("Lotion ini cocok untuk:\n- Kulit kering\n- Kulit sensitif");
        $this->assertSame(['p', 'list'], $this->types($b));

        $c = ProductDescription::parse("Manfaat:\n- Melembapkan\n- Menenangkan");
        $this->assertSame(['heading', 'list'], $this->types($c));
    }

    public function test_windows_line_endings_and_extra_blank_lines_are_handled(): void
    {
        $b = ProductDescription::parse("Pembuka.\r\n\r\n\r\n\r\nManfaat:\r\n- Satu\r\n- Dua\r\n");

        $this->assertSame(['p', 'heading', 'list'], $this->types($b));
        $this->assertCount(2, $b[2]['items']);
    }
}
