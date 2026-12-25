<?php

namespace App\Models\Fafra;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['due_on' => 'date', 'done_at' => 'datetime'];
}
