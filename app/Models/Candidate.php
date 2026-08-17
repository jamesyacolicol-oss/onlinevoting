<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $table = 'candidates';

    protected $primaryKey = 'candidate_id';

public $incrementing = true;

    // The `candidates` table has no updated_at column.
    public $timestamps = false;

    protected $fillable = [
        'election_id',
        'position_id',
        'student_id',
        'candidate_name',
        'party_list',
        'status',
    ];

    /**
     * The election this candidate belongs to.
     */
    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    /**
     * The position this candidate is applying for.
     */
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'position_id');
    }

    /**
     * The votes received by this candidate.
     */
    public function votes()
    {
        return $this->hasMany(Vote::class, 'candidate_id', 'candidate_id');
    }
}
