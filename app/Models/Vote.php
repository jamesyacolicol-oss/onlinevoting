<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $table = 'votes';

    protected $primaryKey = 'vote_id';

    public $incrementing = true;

    protected $fillable = [
        'election_id',
        'candidate_id',
        'voter_id',
    ];

    /**
     * The election this vote was cast in.
     */
    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    /**
     * The candidate this vote was cast for.
     */
    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'candidate_id');
    }
}
