<?php

namespace App\Models\Fafra;

use Illuminate\Database\Eloquent\Model;

class Prospect extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['follow_up_on' => 'date', 'contacted_at' => 'datetime'];

    public const STATUSES = ['new' => 'Belum dihubungi', 'follow_up' => 'Follow up', 'contacted' => 'Sudah dihubungi', 'won' => 'Membeli', 'lost' => 'Tidak berminat'];

    /** Tautan WhatsApp dengan awalan negara Indonesia. */
    public function waLink(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);

        return $digits ? 'https://wa.me/'.preg_replace('/^0/', '62', $digits) : null;
    }
}
