<div class="flex flex-col items-center justify-center min-h-[80vh] p-4">
    <div class="text-center mb-12">
        <h1 class="text-5xl md:text-7xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-orange-500 to-red-500 mb-4 drop-shadow-sm">
            Final Standings
        </h1>
        <p class="text-slate-600 font-medium text-lg md:text-xl">
            After {{ $room->total_rounds }} rounds, the results are in!
        </p>
    </div>

    <div class="w-full max-w-2xl bg-white/90 p-8 rounded-3xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-slate-200 backdrop-blur-md mb-8">
        <div class="space-y-4">
            @foreach($players as $index => $player)
                <div class="flex items-center justify-between p-4 rounded-2xl 
                    @if($index === 0) bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-300 transform scale-105 shadow-xl shadow-yellow-500/20
                    @elseif($index === $players->count() - 1) bg-red-50 border border-red-200
                    @else bg-slate-50 border border-slate-200 @endif transition-all">
                    
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl font-black
                            @if($index === 0) bg-yellow-400 text-yellow-900 shadow-[0_5px_15px_rgba(234,179,8,0.4)]
                            @elseif($index === 1) bg-slate-200 text-slate-700
                            @elseif($index === 2) bg-orange-300 text-orange-900
                            @else bg-slate-100 text-slate-500 @endif">
                            @if($index === 0) 👑 @else {{ $index + 1 }} @endif
                        </div>
                        <div>
                            <div class="font-bold text-xl @if($index === 0) text-yellow-600 @else text-slate-700 @endif">
                                {{ $player->name }}
                            </div>
                            @if($index === $players->count() - 1)
                                <div class="text-xs text-red-500 font-bold uppercase tracking-widest mt-1">Ultimate Chor 🦹‍♂️</div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="text-right">
                        <div class="text-3xl font-black font-mono @if($index === 0) text-yellow-600 @else text-emerald-600 @endif">
                            {{ $player->total_score }}
                        </div>
                        <div class="text-xs text-slate-500 uppercase tracking-widest font-bold">Points</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex gap-4">
        <a href="{{ route('home') }}" wire:navigate class="py-4 px-8 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold rounded-xl shadow-md transition">
            🏠 Home
        </a>
        @if($players->where('is_host', true)->first()?->id === session()->get('room_'.$room->id.'_player_id') || $room->mode === 'pass_and_play')
            <button wire:click="playAgain" class="py-4 px-8 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/20 transform transition hover:-translate-y-1">
                Play Again 🔄
            </button>
        @endif
    </div>
</div>
