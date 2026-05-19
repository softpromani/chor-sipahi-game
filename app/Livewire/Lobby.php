<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;
use App\Models\Player;
use Livewire\Attributes\On;

class Lobby extends Component
{
    public Room $room;
    public $playerName = '';
    public $currentPlayerId = null;

    public function mount($code)
    {
        $room = Room::where('code', strtoupper($code))->firstOrFail();
        $this->room = $room;

        if ($room->status !== 'waiting') {
            return redirect()->route('game', ['code' => $room->code]);
        }

        // Try to find if user already joined this room (e.g. from session)
        $this->currentPlayerId = session()->get('room_'.$room->id.'_player_id');
    }

    #[On('echo:room.{room.code},PlayerJoined')]
    public function refreshPlayers()
    {
        if ($this->room->fresh()->status === 'playing') {
            return $this->redirectRoute('game', ['code' => $this->room->code], navigate: true);
        }
    }

    #[On('echo:room.{room.code},GameUpdated')]
    public function gameStarted()
    {
        if ($this->room->fresh()->status === 'playing') {
            return $this->redirectRoute('game', ['code' => $this->room->code], navigate: true);
        }
    }

    public function joinRoom()
    {
        $this->validate([
            'playerName' => 'required|string|max:15'
        ]);

        if ($this->room->players()->count() >= 4) {
            $this->addError('playerName', 'Room is full.');
            return;
        }

        $isHost = $this->room->players()->count() === 0;

        $player = $this->room->players()->create([
            'name' => $this->playerName,
            'is_bot' => false,
            'session_id' => session()->getId(),
            'is_host' => $isHost,
        ]);

        session()->put('room_'.$this->room->id.'_player_id', $player->id);
        $this->currentPlayerId = $player->id;

        // Reset name
        $this->playerName = '';

        // Dispatch event if multiplayer
        if ($this->room->mode === 'multiplayer') {
            try {
                broadcast(new \App\Events\PlayerJoined($this->room->code));
            } catch (\Exception $e) {}
        }
    }

    public function addBot()
    {
        if ($this->room->players()->count() >= 4) {
            return;
        }

        $botCount = $this->room->players()->where('is_bot', true)->count() + 1;

        $this->room->players()->create([
            'name' => 'Bot ' . $botCount,
            'is_bot' => true,
        ]);

        if ($this->room->mode === 'multiplayer') {
            try {
                broadcast(new \App\Events\PlayerJoined($this->room->code));
            } catch (\Exception $e) {}
        }
    }

    public function startGame()
    {
        if ($this->room->players()->count() !== 4) {
            return; // Must have exactly 4 players
        }

        $this->room->update(['status' => 'playing', 'current_round' => 1]);

        // Start first round and deal cards atomically
        $round = $this->room->rounds()->create([
            'round_number' => 1,
            'status' => 'picking'
        ]);

        $roles = ['raja', 'mantri', 'sipahi', 'chor'];
        shuffle($roles);

        foreach ($this->room->players as $index => $player) {
            $round->scores()->create([
                'player_id' => $player->id,
                'role' => $roles[$index],
                'score' => 0,
                'picked' => $player->is_bot
            ]);
        }

        if ($this->room->mode === 'multiplayer') {
            try {
                broadcast(new \App\Events\GameUpdated($this->room->code));
            } catch (\Exception $e) {}
        }

        return $this->redirectRoute('game', ['code' => $this->room->code], navigate: true);
    }

    public function leaveLobby()
    {
        if ($this->currentPlayerId) {
            $player = Player::find($this->currentPlayerId);
            if ($player) {
                $isHost = $player->is_host;
                $player->delete();

                // If room has no players left, delete room
                if ($this->room->players()->count() === 0) {
                    $this->room->delete();
                } elseif ($isHost) {
                    // Reassign host to the next available player
                    $nextHost = $this->room->players()->first();
                    if ($nextHost) {
                        $nextHost->update(['is_host' => true]);
                    }
                }

                if ($this->room->mode === 'multiplayer') {
                    try {
                        broadcast(new \App\Events\PlayerJoined($this->room->code));
                    } catch (\Exception $e) {}
                }
            }
        }

        session()->forget('room_'.$this->room->id.'_player_id');
        return $this->redirectRoute('home', navigate: true);
    }

    public function render()
    {
        return view('livewire.lobby', [
            'players' => $this->room->players,
            'isHost' => $this->room->players()->where('is_host', true)->first()?->id === $this->currentPlayerId
        ]);
    }
}
