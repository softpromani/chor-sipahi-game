<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;
use Illuminate\Support\Str;

class Home extends Component
{
    public $joinCode = '';

    public function createLocalRoom()
    {
        $room = Room::create([
            'code' => $this->generateUniqueCode(),
            'mode' => 'pass_and_play',
            'status' => 'waiting',
        ]);

        return $this->redirectRoute('lobby', ['code' => $room->code], navigate: true);
    }

    public function createMultiplayerRoom()
    {
        $room = Room::create([
            'code' => $this->generateUniqueCode(),
            'mode' => 'multiplayer',
            'status' => 'waiting',
        ]);

        return $this->redirectRoute('lobby', ['code' => $room->code], navigate: true);
    }

    public function joinRoom()
    {
        $this->validate([
            'joinCode' => 'required|string|min:4|max:6',
        ]);

        $room = Room::where('code', strtoupper($this->joinCode))->first();

        if (!$room) {
            $this->addError('joinCode', 'Room not found.');
            return;
        }

        return $this->redirectRoute('lobby', ['code' => $room->code], navigate: true);
    }

    private function generateUniqueCode()
    {
        do {
            $code = strtoupper(Str::random(4));
        } while (Room::where('code', $code)->exists());

        return $code;
    }

    public function render()
    {
        return view('livewire.home');
    }
}
