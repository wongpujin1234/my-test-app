<x-layout>
    <div class="flex justify-between items-center mb-16 fade-in">
        <div>
            <h2 class="text-6xl font-bold mb-4">
                <span class="text-gradient">YOUR TASKS</span>
            </h2>
            <p class="text-white/60 mono text-lg">// Click to view details</p>
        </div>
        <a href="/todos/create" class="group relative inline-flex items-center border-2 border-[var(--primary)] text-[var(--primary)] px-8 py-4 rounded font-semibold hover:bg-[var(--primary)] hover:text-[var(--darker)] transition-all overflow-hidden mono">
            NEW TASK
        </a>
    </div>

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
        
        <div class="mb-10">
            <div class="bg-[rgba(0,245,255,0.05)] border border-[var(--primary)]/20 rounded-xl p-8 backdrop-blur-sm">
                <p class="text-2xl text-white/80 leading-relaxed whitespace-pre-wrap font-light">
                    {{ $todo->description }}
                </p>
            </div>
        </div>
        
        <div class="flex flex-wrap gap-4">
            <a href="/todos" class="group relative inline-flex items-center border-2 border-[var(--primary)] text-[var(--primary)] px-8 py-4 rounded font-semibold hover:bg-[var(--primary)] hover:text-[var(--darker)] transition-all overflow-hidden">
                <span class="relative z-10 flex items-center gap-2 mono">
                    VIEW ALL
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </span>
            </a>
            <a href="/" class="inline-flex items-center border-2 border-white/20 text-white/80 px-8 py-4 rounded font-semibold hover:border-[var(--primary)] hover:text-[var(--primary)] transition-all mono">
                HOME
            </a>
        </div>
    </div>
    
    <div class="flex flex-wrap gap-4">
            <a href="/todos/{{ $todo->id }}/edit" class="group relative inline-flex items-center border-2 border-[var(--primary)] text-[var(--primary)] px-8 py-4 rounded font-semibold hover:bg-[var(--primary)] hover:text-[var(--darker)] transition-all overflow-hidden">
                <span class="relative z-10 flex items-center gap-2 mono">
                    EDIT
                </span>
            </a>
            
            <form method="POST" action="/todos/{{ $todo->id }}">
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
