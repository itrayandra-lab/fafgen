<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Model;

class EmployeeProfile extends Model
{
    protected $fillable = [
        'user_id',
        'department',
        'employee_status',
        'employee_rate',
        'monthly_quota',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the employee price for a given HET price.
     * Employee pays 60% of HET (original price), i.e. 40% discount.
     */
    public function getEmployeePrice(float $hetPrice): float
    {
        return round($hetPrice * ($this->employee_rate / 100));
    }
}
