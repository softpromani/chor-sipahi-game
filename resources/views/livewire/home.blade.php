<div class="flex flex-col items-center justify-center min-h-[80vh]">
    <div class="text-center mb-12">
        <h1 class="text-5xl md:text-7xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-indigo-500 to-purple-600 mb-4 drop-shadow-lg">
            Chor Sipahi
        </h1>
        <p class="text-slate-600 text-lg md:text-xl max-w-md mx-auto font-medium">
            The classic Indian paper game, now digital. Play with friends locally or online!
        </p>
    </div>

    <div class="w-full max-w-sm space-y-6 bg-white/90 p-8 rounded-3xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-slate-200 backdrop-blur-md">
        <button wire:click="createLocalRoom" class="w-full py-4 px-6 bg-gradient-to-r from-emerald-400 to-teal-500 hover:from-emerald-300 hover:to-teal-400 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/20 transform transition hover:-translate-y-1 active:translate-y-0 text-lg">
            🤝 Pass & Play
        </button>

        <div class="relative flex items-center py-2">
            <div class="flex-grow border-t border-slate-200"></div>
            <span class="flex-shrink-0 mx-4 text-slate-400 text-sm font-bold uppercase tracking-wider">Online Multiplayer</span>
            <div class="flex-grow border-t border-slate-200"></div>
        </div>

        <button wire:click="createMultiplayerRoom" class="w-full py-4 px-6 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-400 hover:to-purple-400 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 transform transition hover:-translate-y-1 active:translate-y-0 text-lg">
            🌐 Create Room
        </button>

        <div class="pt-4 border-t border-slate-100">
            <form wire:submit="joinRoom" class="flex gap-2">
                <div class="flex-grow">
                    <input type="text" wire:model="joinCode" placeholder="Enter Room Code" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-center uppercase tracking-widest font-bold py-3 px-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition shadow-inner" maxlength="6">
                </div>
                <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white px-6 py-3 rounded-xl font-bold transition shadow-md">
                    Join
                </button>
            </form>
            @error('joinCode') <span class="text-red-500 text-sm mt-2 block text-center font-medium">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
