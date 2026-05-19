<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;

class Leaderboard extends Component
{
    public Room $room;

    public function mount($code)
    {
        $this->room = Room::where('code', strtoupper($code))->firstOrFail();
    }

    public function playAgain()
    {
        // Reset scores and rounds
        $this->room->rounds()->delete();
        $this->room->players()->update(['total_score' => 0]);
        $this->room->update([
            'status' => 'waiting',
            'current_round' => 0
        ]);

        return $this->redirectRoute('lobby', ['code' => $this->room->code], navigate: true);
    }

    public function render()
    {
        return view('livewire.leaderboard', [
            'players' => $this->room->players()->orderBy('total_score', 'desc')->get()
        ]);
    }
}
