<?php

namespace Tests\Unit;

use App\Models\Election;
use Carbon\Carbon;
use Tests\TestCase;

class ElectionVotingStatusTest extends TestCase
{
    public function test_it_reports_upcoming_active_and_ended_statuses_from_schedule(): void
    {
        $now = Carbon::parse('2026-08-10 10:00:00');

        $upcoming = new Election([
            'start_at' => $now->copy()->addDay(),
            'end_at' => $now->copy()->addDay()->addHour(),
            'status' => 'upcoming',
        ]);

        $active = new Election([
            'start_at' => $now->copy()->subHour(),
            'end_at' => $now->copy()->addHour(),
            'status' => 'active',
        ]);

        $ended = new Election([
            'start_at' => $now->copy()->subDay(),
            'end_at' => $now->copy()->subHour(),
            'status' => 'active',
        ]);

        $this->assertSame('upcoming', $upcoming->getVotingStatus($now));
        $this->assertSame('active', $active->getVotingStatus($now));
        $this->assertSame('ended', $ended->getVotingStatus($now));
    }

    public function test_an_upcoming_election_remains_closed_until_an_admin_starts_it(): void
    {
        $now = Carbon::parse('2026-08-10 10:00:00');
        $election = new Election([
            'start_at' => $now->copy()->subHour(),
            'end_at' => $now->copy()->addHour(),
            'status' => 'upcoming',
        ]);

        $this->assertSame('upcoming', $election->getVotingStatus($now));
        $this->assertFalse($election->isVotingOpen($now));
    }
}
