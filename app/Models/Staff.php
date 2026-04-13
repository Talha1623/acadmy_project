<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    protected $fillable = [
        'name',
        'father_name',
        'cnic',
        'phone',
        'email',
        'designation',
        'salary',
        'status',
        'join_date',
        'address',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'salary' => 'integer',
            'join_date' => 'date',
        ];
    }

    public function salaryRecords(): HasMany
    {
        return $this->hasMany(SalaryRecord::class);
    }
}
