<div class="flex flex-col items-center justify-center min-h-[80vh] w-full max-w-2xl mx-auto p-4">
    
    <!-- Lobby Header -->
    <div class="w-full flex justify-start items-center mb-4">
        <button wire:click="leaveLobby" class="flex items-center gap-2 px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold rounded-xl shadow-sm border border-rose-200 transition hover:scale-105 active:scale-95 cursor-pointer">
            <span class="text-xl">🚪</span> Leave Lobby
        </button>
    </div>

    <div class="w-full bg-white/90 rounded-3xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-slate-200 p-8 backdrop-blur-md">
        
        <div class="text-center mb-8 border-b border-slate-100 pb-6">
            <h2 class="text-xl text-slate-500 font-bold uppercase tracking-widest mb-2">Room Code</h2>
            <div class="text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-500 tracking-widest drop-shadow-sm">
                {{ $room->code }}
            </div>
            @if($room->mode === 'multiplayer')
                <p class="text-sm text-slate-500 mt-4 font-medium bg-slate-50 inline-block px-4 py-2 rounded-full border border-slate-200">Share this code with your friends to join!</p>
            @else
                <p class="text-sm text-slate-500 mt-4 font-medium bg-slate-50 inline-block px-4 py-2 rounded-full border border-slate-200">Pass & Play Mode</p>
            @endif
        </div>

        <div class="mb-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                    Players 
                    <span class="text-sm font-black bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full shadow-inner">{{ $players->count() }} / 4</span>
                </h3>
                
                @if($players->count() < 4)
                    <button wire:click="addBot" class="text-sm font-bold bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg transition shadow-md flex items-center gap-2">
                        <span>🤖</span> Add Bot
                    </button>
                @endif
            </div>

            <div class="space-y-3">
                @foreach($players as $player)
                    <div class="flex justify-between items-center bg-slate-50 p-4 rounded-2xl border border-slate-200 shadow-sm transition hover:shadow-md hover:border-indigo-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $player->is_bot ? 'from-slate-400 to-slate-600' : 'from-indigo-400 to-purple-500' }} flex items-center justify-center text-white font-bold text-lg shadow-inner">
                                {{ $player->is_bot ? '🤖' : substr($player->name, 0, 1) }}
                            </div>
                            <div>
                                <span class="font-bold text-slate-800 text-lg">{{ $player->name }}</span>
                                @if($player->is_host)
                                    <span class="ml-2 text-xs font-black bg-yellow-100 text-yellow-700 px-2 py-1 rounded-md border border-yellow-200">HOST</span>
                                @endif
                                @if($player->id === $currentPlayerId)
                                    <span class="ml-2 text-xs font-black bg-emerald-100 text-emerald-700 px-2 py-1 rounded-md border border-emerald-200">YOU</span>
                                @endif
                            </div>
                        </div>
                        @if($isHost && $player->id !== $currentPlayerId)
                            <button wire:click="kickPlayer({{ $player->id }})" class="text-red-500 hover:text-red-600 hover:bg-red-50 p-2 rounded-lg transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        @endif
                    </div>
                @endforeach

                @for($i = $players->count(); $i < 4; $i++)
                    <div class="flex items-center gap-4 bg-slate-50/50 p-4 rounded-2xl border border-slate-200 border-dashed opacity-60">
                        <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-slate-400">
                            ?
                        </div>
                        <span class="font-medium text-slate-400 italic">Waiting for player...</span>
                    </div>
                @endfor
            </div>
        </div>
        @if($players->count() < 4)
            @if($room->mode === 'pass_and_play' || !$currentPlayerId)
                <form wire:submit="joinRoom" class="mb-4">
                    <div class="flex flex-col gap-3">
                        <input type="text" wire:model="playerName" placeholder="Enter Player Name" class="w-full bg-slate-50 border border-slate-200 text-slate-800 py-3 px-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition shadow-inner" maxlength="15">
                        @error('playerName') <span class="text-red-500 text-sm font-medium">{{ $message }}</span> @enderror
                        <button type="submit" class="w-full py-3 px-6 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold rounded-xl shadow-md transition">
                            Join Game
                        </button>
                    </div>
                </form>
            @endif
        @else
            <div class="text-center pt-4 border-t border-slate-100">
                @if($isHost || $room->mode === 'pass_and_play')
                    <button wire:click="startGame" class="w-full py-4 px-6 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/20 transform transition hover:-translate-y-1 active:translate-y-0 text-xl animate-pulse">
                        🚀 Start Game
                    </button>
                @else
                    <div class="w-full py-4 px-6 bg-indigo-50 text-indigo-800 font-bold rounded-xl border border-indigo-100 text-center flex items-center justify-center gap-3 shadow-inner">
                        <svg class="animate-spin h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Waiting for host to start...
                    </div>
                @endif
            </div>
        @endif
    </div>

    @if($room->mode === 'multiplayer')
        <div wire:poll.1000ms="refreshPlayers" class="hidden"></div>
    @endif
</div>
