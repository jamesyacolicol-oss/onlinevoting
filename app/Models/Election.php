<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    use HasFactory;

    protected $table = 'elections';

protected $primaryKey = 'election_id';

    public $incrementing = true;

    // The `elections` table has no created_at/updated_at columns.
    public $timestamps = false;

    protected $fillable = [
        'election_name',
        'school_year',
        'status',
        'start_at',
        'end_at',
    ];

    /**
     * Cast start/end as datetimes.
     */
    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at'   => 'datetime',
        ];
    }

    /**
     * The candidates running in this election.
     */
    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'election_id', 'election_id');
    }

    /**
     * The votes cast in this election.
     */
    public function votes()
    {
        return $this->hasMany(Vote::class, 'election_id', 'election_id');
    }

    public function getVotingStatus($now = null): string
    {
        $now = $now ?: now();

        // A date on the calendar is only a schedule. Voting is not announced
        // to voters until an administrator explicitly starts the election.
        if ($this->status !== 'active') {
            return $this->status === 'closed' ? 'ended' : 'upcoming';
        }

        if ($this->start_at && $now->lt($this->start_at)) {
            return 'upcoming';
        }

        if ($this->end_at && $now->gt($this->end_at)) {
            return 'ended';
        }

        return 'active';
    }

    public function isVotingOpen($now = null): bool
    {
        return $this->getVotingStatus($now) === 'active';
    }
}
