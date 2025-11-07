<x-layout>
    <div class="mb-10 fade-in">
        <a href="/todos" class="inline-flex items-center text-white/70 hover:text-[var(--primary)] font-medium transition-all duration-300 group">
            <svg class="w-6 h-6 mr-3 transform group-hover:-translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span class="mono group-hover:text-[var(--primary)] transition-colors">
                BACK
            </span>
        </a>
    </div>
    
    <div class="cyber-card rounded-2xl p-12 fade-in border-l-4 border-l-[var(--primary)]">
        <div class="mb-8">
            <div class="inline-flex items-center gap-2 border border-[var(--primary)]/30 text-[var(--primary)] px-5 py-2.5 rounded mono text-sm font-semibold">
                <span class="w-2 h-2 bg-[var(--primary)] rounded-full animate-pulse"></span>
                DETAILS
            </div>
        </div>
        
        <h1 class="text-6xl font-bold mb-8 text-gradient mono leading-tight">
            {{ $todo->title }}
        </h1>
        
        <p class="text-white/80 text-lg font-light mb-10">{{ $todo->description }}</p>
        
        <div class="flex flex-wrap gap-4">
            <a href="/todos/{{ $todo->id }}/edit" class="group relative inline-flex items-center border-2 border-[var(--primary)] text-[var(--primary)] px-8 py-4 rounded font-semibold hover:bg-[var(--primary)] hover:text-[var(--darker)] transition-all overflow-hidden">
                <span class="relative z-10 flex items-center gap-2 mono">
                    EDIT
                </span>
            </a>
            
            <form method="POST" action="/todos/{{ $todo->id }}" onsubmit="return confirm('Are you sure you want to PERMANENTLY delete this task?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center border-2 border-[var(--secondary)] text-[var(--secondary)] px-8 py-4 rounded font-semibold hover:bg-[var(--secondary)] hover:text-[var(--darker)] transition-all mono">
                    DELETE
                </button>
            </form>
        </div>
    </div>
    
    <script>
        if (typeof window.scrollObserver !== 'undefined') {
            const fadeElements = document.querySelectorAll('.fade-in:not(.observed)');
            fadeElements.forEach(element => {
                element.classList.add('observed');
                window.scrollObserver.observe(element);
            });
        }
    </script>
</x-layout>