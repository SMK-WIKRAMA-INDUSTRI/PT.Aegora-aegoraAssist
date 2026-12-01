<div class="space-y-1.5">
    <div class="flex items-center gap-1.5 text-[10px] font-bold text-stone-500 tracking-wider uppercase pl-1">
        <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
        </svg>
        <span data-i18n="recommended_title">PERTANYAAN REKOMENDASI</span>
    </div>

    <!-- Chips Row -->
    <div id="quick-reply-container" class="flex items-center gap-2 overflow-x-auto pb-1 text-xs select-none no-scrollbar">
        <button type="button" 
                data-quick-prompt="Bagaimana cara check-out ekspres tanpa antre di front desk?" 
                class="quick-reply-btn shrink-0 flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FAF5E8] hover:bg-[#F0E6D2] active:scale-95 border border-[#DFCFA8] text-stone-700 font-medium transition shadow-2xs">
            <x-icon name="key" class="h-4 w-4 text-amber-700" />
            <span>Bagaimana cara check-out ekspres?</span>
        </button>

        <button type="button" 
                data-quick-prompt="Berapa jadwal airport shuttle dari hotel ke bandara hari ini?" 
                class="quick-reply-btn shrink-0 flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FAF5E8] hover:bg-[#F0E6D2] active:scale-95 border border-[#DFCFA8] text-stone-700 font-medium transition shadow-2xs">
            <x-icon name="car" class="h-4 w-4 text-indigo-700" />
            <span>Jadwal airport shuttle</span>
        </button>

        <button type="button" 
                data-quick-prompt="Apa saja pilihan paket aromaterapi spa dan berapa tarifnya?" 
                class="quick-reply-btn shrink-0 flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FAF5E8] hover:bg-[#F0E6D2] active:scale-95 border border-[#DFCFA8] text-stone-700 font-medium transition shadow-2xs">
            <x-icon name="spa" class="h-4 w-4 text-amber-700" />
            <span>Paket aromaterapi spa</span>
        </button>

        <button type="button" 
                data-quick-prompt="Berapa nama jaringan dan password Wi-Fi hotel?" 
                class="quick-reply-btn shrink-0 flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FAF5E8] hover:bg-[#F0E6D2] active:scale-95 border border-[#DFCFA8] text-stone-700 font-medium transition shadow-2xs">
            <x-icon name="wifi" class="h-4 w-4 text-blue-700" />
            <span>Password Wi-Fi hotel</span>
        </button>
    </div>
</div>
