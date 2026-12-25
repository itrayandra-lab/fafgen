<?php

namespace Tests\Unit;

use App\Support\SocialHandle;
use PHPUnit\Framework\TestCase;

class SocialHandleTest extends TestCase
{
    public function test_typed_usernames_and_pasted_links_become_the_same_clean_username(): void
    {
        foreach (['sari.shop', '@sari.shop', ' @sari.shop ', 'https://www.tiktok.com/@sari.shop?lang=id', 'tiktok.com/@sari.shop', 'https://vt.tiktok.com/@sari.shop/'] as $in) {
            $this->assertSame('sari.shop', SocialHandle::clean('tiktok', $in), $in);
        }
        $this->assertSame('sari_shop', SocialHandle::clean('instagram', 'https://instagram.com/sari_shop/'));
        $this->assertSame('sarivlog', SocialHandle::clean('youtube', 'https://www.youtube.com/@sarivlog/videos'));
        $this->assertSame('100012345678', SocialHandle::clean('facebook', 'https://m.facebook.com/profile.php?id=100012345678'));
        $this->assertNull(SocialHandle::clean('instagram', '   '));
    }

    public function test_format_rules_per_platform(): void
    {
        $this->assertTrue(SocialHandle::isValid('instagram', 'sari.shop'));
        $this->assertFalse(SocialHandle::isValid('instagram', 'sari..shop'));
        $this->assertFalse(SocialHandle::isValid('instagram', 'sari shop!'));
        $this->assertFalse(SocialHandle::isValid('tiktok', 'sari.'));
        $this->assertFalse(SocialHandle::isValid('facebook', 'abc'));
        $this->assertTrue(SocialHandle::isValid('facebook', '100012345678'));
        // link postingan atau channel lama bukan username profil
        $this->assertFalse(SocialHandle::isValid('instagram', SocialHandle::clean('instagram', 'https://instagram.com/p/Cxyz123/')));
        $this->assertFalse(SocialHandle::isValid('youtube', SocialHandle::clean('youtube', 'https://youtube.com/channel/UC1234567890')));
    }

    public function test_profile_links_are_built_from_the_username(): void
    {
        $this->assertSame('https://www.tiktok.com/@sari.shop', SocialHandle::url('tiktok', 'sari.shop'));
        $this->assertSame('https://www.instagram.com/sari.shop', SocialHandle::url('instagram', 'sari.shop'));
        $this->assertSame('https://www.youtube.com/@sarivlog', SocialHandle::url('youtube', 'sarivlog'));
        $this->assertSame('https://www.facebook.com/profile.php?id=100012345678', SocialHandle::url('facebook', '100012345678'));
        $this->assertSame('sarivlog', SocialHandle::fromUrl('youtube', 'https://www.youtube.com/@sarivlog'));
    }
}
