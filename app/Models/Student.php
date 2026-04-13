<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'serial_no',
        'student_code',
        'admission_for',
        'name',
        'father_name',
        'cnic',
        'photo_path',
        'certificate_issued_at',
        'date_of_birth',
        'domicile',
        'religion',
        'cell',
        'phone',
        'current_address',
        'source_of_income',
        'total_fee',
        'paid_fee',
        'remaining_fee',
        'academic_qualification',
        'experience',
        'documents',
        'suggestion',
    ];

    protected function casts(): array
    {
        return [
            'admission_for' => 'array',
            'academic_qualification' => 'array',
            'documents' => 'array',
            'serial_no' => 'integer',
            'total_fee' => 'integer',
            'paid_fee' => 'integer',
            'remaining_fee' => 'integer',
            'certificate_issued_at' => 'datetime',
            'date_of_birth' => 'date',
        ];
    }
}
