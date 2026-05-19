<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Chor Sipahi Game' }}</title>
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="antialiased min-h-screen bg-slate-50 text-slate-800 selection:bg-indigo-500 selection:text-white relative"
          x-data="{ 
              muted: localStorage.getItem('bg_muted') === 'true',
              init() {
                  this.$watch('muted', value => {
                      localStorage.setItem('bg_muted', value);
                      if(value) { this.$refs.audio.pause(); } else { this.$refs.audio.play().catch(()=>{}); }
                  });
                  
                  // Try to play on first interaction if not muted
                  document.addEventListener('click', () => {
                      if(!this.muted && this.$refs.audio.paused) {
                          this.$refs.audio.play().catch(()=>{});
                      }
                  }, {once: true});

                  // Start playing immediately if allowed
                  if(!this.muted) {
                      setTimeout(() => this.$refs.audio.play().catch(()=>{}), 500);
                  }
              }
          }">
        
        <!-- Global Background Audio -->
        <audio x-ref="audio" id="bg-music" loop :muted="muted">
            <source src="https://upload.wikimedia.org/wikipedia/commons/4/4b/Satie_-_Gymnop%C3%A9die_No_1.ogg" type="audio/ogg">
        </audio>

        <!-- Floating Mute Button -->
        <button @click="muted = !muted" class="fixed bottom-4 left-4 z-50 bg-white/90 backdrop-blur-sm shadow-xl rounded-full p-3 hover:scale-110 transition border border-slate-200 text-2xl group flex items-center justify-center w-14 h-14">
            <span x-show="!muted" style="display: none;" class="drop-shadow-sm group-hover:animate-pulse">🔊</span>
            <span x-show="muted" class="opacity-80">🔇</span>
        </button>

        <main class="max-w-4xl mx-auto p-4 sm:p-6 lg:p-8">
            {{ $slot }}
        </main>

        @livewireScripts
    </body>
</html>
