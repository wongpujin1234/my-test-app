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
    @if ($todos->isEmpty())
        <div class="cyber-card rounded-2xl p-16 text-center fade-in">
            <div class="text-8xl mb-6">📝</div>
            <p class="text-white/70 text-2xl mb-8 font-light">No tasks yet.</p>
            <a href="/" class="inline-block border-2 border-[var(--primary)] text-[var(--primary)] px-8 py-4 rounded font-semibold hover:bg-[var(--primary)] hover:text-[var(--darker)] transition-all">
                Go Home
            </a>
        </div>
    @else
        <div class="space-y-6">
            @foreach ($todos as $index => $todo)
                <div class="cyber-card rounded-2xl p-8 fade-in group cursor-pointer" style="animation-delay: {{ $index * 0.1 }}s;">
                    <a href="/todos/{{ $todo->id }}" class="block">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-3 h-3 bg-[var(--primary)] rounded-full shadow-lg shadow-[var(--primary)]/50"></div>
                                    <h3 class="text-3xl font-bold text-white group-hover:text-[var(--primary)] transition-colors mono">
                                        {{ $todo->title }}
                                    </h3>
                                </div>
                                <p class="text-white/60 text-lg leading-relaxed line-clamp-2 group-hover:text-white/80 transition-colors">
                                    {{ $todo->description }}
                                </p>
                            </div>
                            <div class="ml-6">
                                <svg class="w-8 h-8 text-[var(--primary)] opacity-0 group-hover:opacity-100 transition-all duration-500 transform group-hover:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
    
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