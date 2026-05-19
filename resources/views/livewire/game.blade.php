<div x-data="{ showScoreboard: false }" class="flex flex-col min-h-[80vh] p-4 relative overflow-x-hidden">
    
    <!-- Header with Exit Button -->
    <div class="flex justify-between items-center mb-4">
        <button wire:click="exitGame" class="flex items-center gap-2 px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold rounded-xl shadow-sm border border-rose-200 transition hover:scale-105 active:scale-95 cursor-pointer">
            <span class="text-xl">🚪</span> Exit Game
        </button>
        <div class="text-xs font-black text-slate-400 uppercase tracking-widest bg-white/50 px-3 py-1 rounded-full border border-slate-200">
            Game in Progress
        </div>
    </div>

    <!-- Room Status Bar -->
    <div class="flex justify-between items-center bg-white/90 p-4 rounded-2xl border border-slate-200 shadow-sm mb-8 backdrop-blur-md">
        <div>
            <span class="text-slate-500 text-sm font-bold uppercase tracking-wider">Room Code</span>
            <div class="text-2xl font-mono font-black text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-500">{{ $room->code }}</div>
        </div>
        <div class="text-right">
            <span class="text-slate-500 text-sm font-bold uppercase tracking-wider">Round</span>
            <div class="text-2xl font-black text-indigo-600">{{ $currentRound->round_number }} <span class="text-lg text-slate-400">/ {{ $room->total_rounds }}</span></div>
        </div>
    </div>

    <!-- Sticky Scoreboard Button -->
    <button @click="showScoreboard = true" class="fixed right-0 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-slate-50 text-indigo-600 font-bold py-4 px-3 rounded-l-xl shadow-lg border-y border-l border-slate-200 z-40 backdrop-blur-sm transition flex flex-col items-center gap-2 group">
        <span class="text-2xl group-hover:scale-110 transition">🏆</span>
        <span class="[writing-mode:vertical-rl] text-sm tracking-widest uppercase rotate-180">Scores</span>
    </button>

    <!-- Scoreboard Sidebar -->
    <div x-show="showScoreboard" style="display: none;" class="fixed inset-0 z-50 flex justify-end">
        <div @click="showScoreboard = false" x-show="showScoreboard" x-transition.opacity class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"></div>
        <div class="relative w-[95vw] md:w-3/4 lg:w-2/3 max-w-5xl bg-white h-full border-l border-slate-200 shadow-2xl flex flex-col"
             x-show="showScoreboard"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full">
            
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">
                    Live Scores
                </h3>
                <button @click="showScoreboard = false" class="text-slate-400 hover:text-slate-700 text-3xl leading-none transition transform hover:scale-110">&times;</button>
            </div>
            
            <div class="p-6 overflow-y-auto flex-grow">
                <div class="overflow-x-auto rounded-xl border border-slate-200 shadow-sm">
                    <table class="w-full text-left border-collapse min-w-max bg-white">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="p-4 font-bold text-slate-600 sticky left-0 bg-slate-50 z-10 border-r border-slate-200">Round</th>
                                @php
                                    $sortedPlayers = $players->sortByDesc('total_score')->values();
                                @endphp
                                @foreach($sortedPlayers as $index => $player)
                                    <th class="p-4 text-center border-l border-slate-100">
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="text-sm">
                                                @if($index === 0) 👑 @elseif($index === 1) 🥈 @elseif($index === 2) 🥉 @else ▫️ @endif
                                            </span>
                                            <span class="font-bold text-slate-700 whitespace-nowrap">{{ $player->name }}</span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allRounds as $r)
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                                    <td class="p-4 whitespace-nowrap sticky left-0 bg-white z-10 border-r border-slate-200 font-black text-slate-500 uppercase tracking-widest text-sm text-center">
                                        R{{ $r->round_number }}
                                    </td>
                                    @foreach($sortedPlayers as $player)
                                        @php
                                            $roundScore = $r->scores->where('player_id', $player->id)->first();
                                            $scoreVal = $roundScore && $r->status === 'finished' ? $roundScore->score : '-';
                                            $roleVal = $roundScore && $r->status === 'finished' ? $roundScore->role : null;
                                        @endphp
                                        <td class="p-2 text-center border-l border-slate-100">
                                            <div class="flex flex-col items-center justify-center bg-slate-50 rounded-lg py-2 px-1 min-w-[4rem] border border-slate-100 mx-auto">
                                                <span class="font-mono font-bold text-base {{ $scoreVal > 0 ? 'text-emerald-600' : 'text-slate-400' }}">{{ $scoreVal }}</span>
                                                @if($roleVal)
                                                    <span class="text-[0.6rem] uppercase tracking-widest font-black opacity-80 mt-1
                                                        {{ $roleVal === 'raja' ? 'text-yellow-600' : ($roleVal === 'mantri' ? 'text-purple-600' : ($roleVal === 'sipahi' ? 'text-blue-600' : 'text-red-500')) }}">
                                                        {{ substr($roleVal, 0, 1) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                            
                            <!-- Total Row -->
                            <tr class="bg-slate-50/80 border-t-2 border-slate-200">
                                <td class="p-4 whitespace-nowrap sticky left-0 bg-slate-50 z-10 border-r border-slate-200 font-black text-indigo-600 uppercase tracking-widest text-center">
                                    Total
                                </td>
                                @foreach($sortedPlayers as $index => $player)
                                    <td class="p-4 text-center border-l border-slate-200">
                                        <span class="font-mono text-2xl font-black {{ $index === 0 ? 'text-indigo-600' : 'text-emerald-600' }}">
                                            {{ $player->total_score }}
                                        </span>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="flex-grow flex flex-col items-center justify-center">
        @if($currentRound->status === 'picking')
            <h2 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-red-500 mb-8 animate-pulse text-center drop-shadow-sm">
                Pick Your Card!
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 w-full max-w-5xl mx-auto">
                @foreach($scores as $score)
                    <div class="relative group w-full aspect-[3/4] perspective-1000">
                        <div class="w-full h-full transition-all duration-500 transform-style-3d {{ $score->picked ? 'rotate-y-180' : '' }}">
                            <!-- Front (Unpicked) -->
                            <div 
                                @if(!$score->picked && ($room->mode === 'pass_and_play' || $score->player_id === $currentPlayerId)) wire:click="pickCard({{ $score->player_id }})" @endif
                                class="absolute inset-0 backface-hidden {{ $room->mode === 'multiplayer' && $score->player_id === $currentPlayerId ? 'bg-gradient-to-br from-emerald-400 via-green-500 to-teal-500 border-emerald-200' : 'bg-gradient-to-br from-indigo-400 via-purple-500 to-pink-500 border-white' }} rounded-3xl shadow-[0_10px_20px_rgba(0,0,0,0.1)] border-4 flex flex-col items-center justify-center p-4 {{ !$score->picked && ($room->mode === 'pass_and_play' || $score->player_id === $currentPlayerId) ? 'cursor-pointer hover:scale-105' : 'opacity-80 cursor-not-allowed' }} transition">
                                <span class="text-6xl md:text-7xl text-white font-black opacity-90 drop-shadow-md">?</span>
                                <span class="text-white mt-4 text-center font-bold tracking-widest uppercase bg-black/20 px-4 py-1 rounded-full">{{ $score->player->name }}</span>
                            </div>
                            
                            <!-- Back (Picked) -->
                            <div class="absolute inset-0 backface-hidden rotate-y-180 bg-white rounded-3xl shadow-[0_10px_20px_rgba(0,0,0,0.1)] border border-slate-200 flex flex-col items-center justify-center p-4">
                                <div class="text-emerald-500 text-5xl mb-3 drop-shadow-sm">✔️</div>
                                <span class="text-slate-600 font-bold text-center uppercase text-sm tracking-wider">Picked by</span>
                                <span class="text-slate-800 font-black text-lg text-center">{{ $score->player->name }}</span>
                                
                                @if($room->mode === 'pass_and_play' && $score->picked)
                                    <div x-data="{ show: false }" class="mt-4 w-full px-2">
                                        <button @pointerdown="show = true" @pointerup="show = false" @pointerleave="show = false" class="w-full px-4 py-3 bg-slate-100 border border-slate-200 hover:bg-slate-200 text-slate-700 text-sm rounded-xl font-bold select-none cursor-pointer active:scale-95 transition shadow-sm">
                                            Hold to Reveal
                                        </button>
                                        <div x-show="show" style="display: none;" class="absolute inset-0 bg-white rounded-3xl flex flex-col items-center justify-center z-20 border-4 border-emerald-400 shadow-2xl">
                                            <span class="text-4xl font-black uppercase text-emerald-500 mb-2 drop-shadow-sm">{{ $score->role }}</span>
                                            <span class="text-slate-500 font-bold tracking-widest uppercase text-xs">Shh! Keep it secret!</span>
                                        </div>
                                    </div>
                                @elseif($room->mode === 'multiplayer' && $score->player_id === $currentPlayerId)
                                    <div class="mt-4 w-full px-2">
                                        <div class="px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-xl text-center shadow-inner">
                                            <span class="text-xs text-emerald-600 font-bold uppercase tracking-widest block mb-1">Your Role:</span>
                                            <span class="text-2xl font-black uppercase text-emerald-600">{{ $score->role }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @elseif($currentRound->status === 'investigation')
            <div class="bg-white/90 p-8 rounded-3xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-slate-200 w-full max-w-xl text-center backdrop-blur-md">
                <h2 class="text-3xl font-extrabold text-slate-800 mb-2">Investigation Phase</h2>
                <p class="text-slate-500 font-medium mb-8">The <span class="text-purple-600 font-bold">Mantri</span> must find the <span class="text-red-500 font-bold">Chor</span>!</p>

                @php
                    $mantriScore = $scores->where('role', 'mantri')->first();
                    $isMantri = $currentPlayerId && $mantriScore->player_id === $currentPlayerId;
                    $suspects = $scores->whereIn('role', ['chor', 'sipahi'])->values();
                @endphp

                <div class="mb-8 p-6 bg-slate-50 rounded-2xl border border-slate-200 shadow-inner">
                    <span class="block text-sm text-slate-500 font-bold uppercase tracking-widest mb-2">Mantri is</span>
                    <span class="text-2xl font-black text-purple-600">{{ $mantriScore->player->name }}</span>
                    @if($isMantri)
                        <span class="ml-2 text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-md font-bold">YOU</span>
                    @endif
                </div>

                @if($isMantri || $room->mode === 'pass_and_play')
                    <div class="space-y-4">
                        <h4 class="font-bold text-slate-700 mb-4 uppercase tracking-widest text-sm">Who is the Chor?</h4>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach($suspects as $suspect)
                                <button wire:click="makeGuess({{ $suspect->player_id }})" class="py-4 px-4 bg-white border-2 border-red-200 hover:border-red-400 text-slate-700 font-bold rounded-2xl shadow-sm hover:shadow-md transition group">
                                    <span class="block text-2xl mb-2 group-hover:scale-110 transition">🦹‍♂️</span>
                                    {{ $suspect->player->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="py-8 animate-pulse text-slate-500 font-bold flex flex-col items-center">
                        <span class="text-4xl mb-4">🔍</span>
                        Waiting for Mantri to guess...
                    </div>
                @endif
            </div>

        @elseif($currentRound->status === 'finished')
            <div class="bg-white/90 p-8 rounded-3xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-slate-200 w-full max-w-3xl backdrop-blur-md">
                <div class="text-center mb-8">
                    <h2 class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-500 mb-4 drop-shadow-sm">Round Complete!</h2>
                    
                    @php
                        $guessedScore = $scores->where('player_id', $currentRound->mantri_guess)->first();
                        $isCorrect = $guessedScore && $guessedScore->role === 'chor';
                    @endphp

                    @if($isCorrect)
                        <div class="inline-block px-6 py-2 bg-emerald-100 text-emerald-700 rounded-full font-bold text-lg border border-emerald-200 shadow-sm">
                            ✨ Mantri guessed correctly!
                        </div>
                    @else
                        <div class="inline-block px-6 py-2 bg-red-100 text-red-700 rounded-full font-bold text-lg border border-red-200 shadow-sm">
                            ❌ Mantri guessed wrong! Points swapped with Chor.
                        </div>
                    @endif
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 shadow-inner">
                    <table class="w-full text-left bg-white">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Player</th>
                                <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Role</th>
                                <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Points Earned</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($scores as $score)
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50 transition">
                                    <td class="p-4 font-bold text-slate-800 text-lg">{{ $score->player->name }}</td>
                                    <td class="p-4 text-center">
                                        <span class="text-xs font-black uppercase tracking-widest px-3 py-1 rounded-full border shadow-sm
                                            {{ $score->role === 'raja' ? 'bg-yellow-100 text-yellow-700 border-yellow-200' : 
                                              ($score->role === 'mantri' ? 'bg-purple-100 text-purple-700 border-purple-200' : 
                                              ($score->role === 'sipahi' ? 'bg-blue-100 text-blue-700 border-blue-200' : 
                                              'bg-red-100 text-red-700 border-red-200')) }}">
                                            {{ $score->role }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right font-mono text-xl font-black {{ $score->score > 0 ? 'text-emerald-500' : 'text-slate-400' }}">
                                        +{{ $score->score }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($isHost || $room->mode === 'pass_and_play')
                    <div class="mt-8 text-center">
                        <button wire:click="nextRound" class="w-full md:w-auto px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg transform transition hover:-translate-y-1 text-lg">
                            {{ $room->current_round >= $room->total_rounds ? '🎉 View Final Results' : '⏭️ Next Round' }}
                        </button>
                    </div>
                @else
                    <div class="mt-8 text-center text-slate-500 font-bold animate-pulse">
                        Waiting for host to proceed...
                    </div>
                @endif
            </div>
        @endif
    </div>

    @if($room->mode === 'multiplayer')
        <div wire:poll.1000ms="refreshGame" class="hidden"></div>
    @endif
</div>

<style>
    .perspective-1000 { perspective: 1000px; }
    .transform-style-3d { transform-style: preserve-3d; }
    .backface-hidden { backface-visibility: hidden; }
    .rotate-y-180 { transform: rotateY(180deg); }
</style>
