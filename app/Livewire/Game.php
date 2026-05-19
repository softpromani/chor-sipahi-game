<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;
use App\Models\Player;
use App\Models\Round;
use App\Models\RoundScore;
use Livewire\Attributes\On;

class Game extends Component
{
    public Room $room;
    public Round $currentRound;
    public $currentPlayerId;
    public $message = '';

    public function mount($code)
    {
        $this->room = Room::where('code', strtoupper($code))->firstOrFail();
        $this->currentPlayerId = session()->get('room_'.$this->room->id.'_player_id');
        
        if ($this->room->status === 'waiting') {
            return $this->redirectRoute('lobby', ['code' => $this->room->code], navigate: true);
        }
        
        $this->currentRound = $this->room->rounds()->orderBy('round_number', 'desc')->first();
    }

    #[On('echo:room.{room.code},GameUpdated')]
    public function refreshGame()
    {
        $freshRoom = $this->room->fresh();
        if ($freshRoom->status === 'waiting') {
            return $this->redirectRoute('lobby', ['code' => $this->room->code], navigate: true);
        }

        $this->currentRound = $this->room->rounds()->orderBy('round_number', 'desc')->first();
        if ($freshRoom->status === 'finished') {
            return $this->redirectRoute('leaderboard', ['code' => $this->room->code], navigate: true);
        }
    }

    public function dealCards()
    {
        // Only host or first player should deal to prevent race conditions
        $isHost = $this->room->players()->where('is_host', true)->first()?->id === $this->currentPlayerId;
        if (!$isHost && $this->room->mode !== 'pass_and_play') {
            return;
        }

        if ($this->currentRound->scores()->count() > 0) return; // Already dealt

        $roles = ['raja', 'mantri', 'sipahi', 'chor'];
        shuffle($roles);

        $players = $this->room->players;

        foreach ($players as $index => $player) {
            $this->currentRound->scores()->create([
                'player_id' => $player->id,
                'role' => $roles[$index],
                'score' => 0,
                'picked' => $player->is_bot // Bots auto-pick
            ]);
        }

        $this->currentRound->update(['status' => 'picking']);

        if ($this->room->mode === 'multiplayer') {
            try {
                broadcast(new \App\Events\GameUpdated($this->room->code));
            } catch (\Exception $e) {}
        }
    }

    public function pickCard($playerId)
    {
        if ($this->currentRound->status !== 'picking') return;

        // In multiplayer, you can only pick your own card
        if ($this->room->mode === 'multiplayer' && $this->currentPlayerId !== $playerId) {
            return;
        }

        $score = $this->currentRound->scores()->where('player_id', $playerId)->first();
        if ($score) {
            $score->update(['picked' => true]);
        }

        $this->checkAllPicked();
        
        if ($this->room->mode === 'multiplayer') {
            try {
                broadcast(new \App\Events\GameUpdated($this->room->code));
            } catch (\Exception $e) {}
        }
    }

    public function checkAllPicked()
    {
        $unpicked = $this->currentRound->scores()->where('picked', false)->count();
        if ($unpicked === 0 && $this->currentRound->status === 'picking') {
            $this->currentRound->update(['status' => 'investigation']);
            $this->handleBotMantri();
        }
    }

    public function handleBotMantri()
    {
        $mantriScore = $this->currentRound->scores()->where('role', 'mantri')->first();
        $mantri = $mantriScore->player;

        if ($mantri->is_bot && $this->currentRound->status === 'investigation') {
            // Bot guesses randomly between Sipahi and Chor
            $suspects = $this->currentRound->scores()->whereIn('role', ['sipahi', 'chor'])->pluck('player_id')->toArray();
            $guessPlayerId = $suspects[array_rand($suspects)];
            $this->makeGuess($guessPlayerId, $mantri->id);
        }
    }

    public function makeGuess($suspectPlayerId, $mantriPlayerId = null)
    {
        if ($this->currentRound->status !== 'investigation') return;

        $mantriId = $mantriPlayerId ?? $this->currentPlayerId;
        $mantriScore = $this->currentRound->scores()->where('role', 'mantri')->first();

        // In multiplayer, only Mantri can guess
        if ($this->room->mode === 'multiplayer' && $mantriScore->player_id !== $mantriId && !$mantriScore->player->is_bot) {
            return;
        }

        $this->currentRound->update([
            'status' => 'finished',
            'mantri_guess' => $suspectPlayerId
        ]);

        $suspectRole = $this->currentRound->scores()->where('player_id', $suspectPlayerId)->first()->role;

        // Scoring Logic
        $scores = $this->currentRound->scores;
        foreach ($scores as $s) {
            if ($s->role === 'raja') $s->update(['score' => 100]);
            elseif ($s->role === 'sipahi') $s->update(['score' => 50]);
            elseif ($s->role === 'mantri') {
                $points = ($suspectRole === 'chor') ? 70 : 0;
                $s->update(['score' => $points]);
            }
            elseif ($s->role === 'chor') {
                $points = ($suspectRole === 'chor') ? 0 : 70;
                $s->update(['score' => $points]);
            }

            // Update player total
            $s->player->increment('total_score', $s->score);
        }

        if ($this->room->mode === 'multiplayer') {
            try {
                broadcast(new \App\Events\GameUpdated($this->room->code));
            } catch (\Exception $e) {}
        }
    }

    public function nextRound()
    {
        if ($this->room->current_round >= $this->room->total_rounds) {
            $this->room->update(['status' => 'finished']);
            return $this->redirectRoute('leaderboard', ['code' => $this->room->code], navigate: true);
        }

        $this->room->increment('current_round');
        
        $round = $this->room->rounds()->create([
            'round_number' => $this->room->current_round,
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

        $this->currentRound = $round;
        
        if ($this->room->mode === 'multiplayer') {
            try {
                broadcast(new \App\Events\GameUpdated($this->room->code));
            } catch (\Exception $e) {}
        }
    }

    public function exitGame()
    {
        if ($this->currentPlayerId) {
            $player = Player::find($this->currentPlayerId);
            if ($player) {
                if ($player->is_host) {
                    // Host exits! Set the room back to waiting (lobby) and reset game status
                    $this->room->update([
                        'status' => 'waiting',
                        'current_round' => 0
                    ]);
                    
                    // Delete the rounds for this session to start clean next time
                    $this->room->rounds()->delete();
                    
                    // Reset all players' total scores
                    $this->room->players()->update(['total_score' => 0]);
                    
                    // Delete all bot players so they don't clog up the lobby!
                    $this->room->players()->where('is_bot', true)->delete();

                    // Delete the leaving host player
                    $player->delete();

                    // Reassign host to the first remaining player in the room
                    $nextHost = $this->room->players()->first();
                    if ($nextHost) {
                        $nextHost->update(['is_host' => true]);
                    }
                } else {
                    // Normal player exits: Convert to bot so the game can continue
                    $player->update(['is_bot' => true]);
                    
                    if ($this->currentRound->status === 'picking') {
                        $score = $this->currentRound->scores()->where('player_id', $this->currentPlayerId)->first();
                        if ($score && !$score->picked) {
                            $score->update(['picked' => true]);
                            $this->checkAllPicked();
                        }
                    }
                    
                    if ($this->currentRound->status === 'investigation') {
                        $this->handleBotMantri();
                    }
                }
                
                if ($this->room->mode === 'multiplayer') {
                    try {
                        broadcast(new \App\Events\GameUpdated($this->room->code));
                    } catch (\Exception $e) {}
                }
            }
        }
        
        session()->forget('room_'.$this->room->id.'_player_id');
        return $this->redirectRoute('home', navigate: true);
    }

    public function render()
    {
        return view('livewire.game', [
            'scores' => $this->currentRound->scores()->with('player')->get(),
            'players' => $this->room->players,
            'allRounds' => $this->room->rounds()->with('scores')->orderBy('round_number')->get(),
            'isHost' => $this->room->players()->where('is_host', true)->first()?->id === $this->currentPlayerId
        ]);
    }
}
