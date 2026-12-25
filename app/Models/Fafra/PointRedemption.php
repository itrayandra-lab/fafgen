<?php

namespace App\Models\Fafra;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;

class PointRedemption extends Model
{
    protected $guarded = ['id'];

    public const STATUSES = ['pending' => 'Diproses', 'sent' => 'Terkirim', 'rejected' => 'Ditolak'];

    public function reward()
    {
        return $this->belongsTo(PointReward::class, 'point_reward_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
