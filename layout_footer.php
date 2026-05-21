    <div x-show="confirmModal.open" class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="display: none;" x-cloak>
        <div x-show="confirmModal.open" 
             x-transition.opacity 
             @click="confirmModal.open = false" 
             class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="confirmModal.open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="glass-card w-full max-w-md rounded-2xl overflow-hidden relative z-10 animate-fade-in">
            <div class="p-8">
                <div class="w-12 h-12 bg-amber-500/20 rounded-2xl flex items-center justify-center text-amber-500 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2" x-text="confirmModal.title"></h3>
                <p class="text-slate-400 mb-8" x-text="confirmModal.message"></p>
                
                <div class="flex gap-4">
                    <button type="button" @click="confirmModal.open = false" 
                            class="flex-1 px-6 py-3 rounded-xl bg-white/5 hover:bg-white/10 text-white font-bold transition-all border border-white/10">
                        Cancel
                    </button>
                    <a :href="confirmModal.url" 
                       class="flex-1 px-6 py-3 rounded-xl bg-primary hover:bg-primary/90 text-white font-bold transition-all shadow-lg shadow-primary/30 text-center flex items-center justify-center">
                        Confirm Action
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    </div>
</body>
</html>
