<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SemesterFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'department',
        'semester',
        'fee_type',
        'amount'
    ];
}
