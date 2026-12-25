<?php

namespace App\Models\ContentCreator;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentPrizeAnnouncement extends Model
{
    protected $table = 'content_creator_prize_announcements';

    protected $fillable = [
        'content_creator_id', 'period_type', 'period_year', 'period_month',
        'prize_description', 'announced_by', 'announced_at',
    ];

    protected $casts = [
        'announced_at' => 'datetime',
    ];

    public function contentCreator(): BelongsTo
    {
        return $this->belongsTo(ContentCreator::class);
    }

    public function announcer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'announced_by');
    }

    public function getPeriodLabelAttribute(): string
    {
        if ($this->period_type === 'yearly') {
            return (string) $this->period_year;
        }

        $months = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];

        return ($months[$this->period_month] ?? '-') . ' ' . $this->period_year;
    }
}
