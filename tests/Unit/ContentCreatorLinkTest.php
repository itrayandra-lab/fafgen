<?php

namespace Tests\Unit;

use App\Models\ContentCreator\ContentCreator;
use PHPUnit\Framework\TestCase;

class ContentCreatorLinkTest extends TestCase
{
    public function test_old_username_only_values_become_clickable_links(): void
    {
        $c = new ContentCreator(['instagram_username' => '@sari', 'tiktok_username' => 'sari.id']);

        $this->assertSame('https://instagram.com/sari', $c->instagramUrl());
        $this->assertSame('https://tiktok.com/@sari.id', $c->tiktokUrl());
    }

    public function test_full_links_are_kept_and_empty_values_give_null(): void
    {
        $c = new ContentCreator(['instagram_username' => 'https://instagram.com/sari', 'tiktok_username' => '']);

        $this->assertSame('https://instagram.com/sari', $c->instagramUrl());
        $this->assertNull($c->tiktokUrl());
    }
}
