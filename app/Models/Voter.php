<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voter extends Model
{
    use HasFactory;

    protected $table = 'voters';

    protected $primaryKey = 'voter_id';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'department',
        'student_id',
        'code',
        'status',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
