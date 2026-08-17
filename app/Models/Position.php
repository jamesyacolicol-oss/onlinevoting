<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $table = 'positions';

    protected $primaryKey = 'position_id';

    public $incrementing = true;

    protected $fillable = [
        'position_name',
        'max_votes',
        'position_order',
    ];

    /**
     * The candidates applying for this position.
     */
    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'position_id', 'position_id');
    }
}
