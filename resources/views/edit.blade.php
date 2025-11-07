<x-layout>
    <div class="mb-10 fade-in">
        <a href="/todos/{{ $todo->id }}" class="inline-flex items-center text-white/70 hover:text-[var(--primary)] font-medium transition-all duration-300 group">
            <svg class="w-6 h-6 mr-3 transform group-hover:-translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span class="mono group-hover:text-[var(--primary)] transition-colors">
                CANCEL
            </span>
        </a>
    </div>

    <div class="cyber-card rounded-2xl p-12 fade-in">
        <h1 class="text-4xl font-bold mb-8 text-gradient mono">EDIT TASK</h1>
        
        <form method="POST" action="/todos/{{ $todo->id }}" onsubmit="return confirm('Are you sure you want to update this task?');">
            @csrf @method('PUT') <div class="mb-6">
                <label for="title" class="block mb-2 text-lg font-medium mono text-[var(--primary)]">Title</label>
                <input type="text" name="title" id="title" class="w-full bg-[rgba(0,245,255,0.05)] border-2 border-[var(--primary)]/30 text-white/90 text-lg rounded-lg focus:ring-[var(--primary)] focus:border-[var(--primary)] p-4 mono" value="{{ $todo->title }}" required>
            </div>
            
            <div class="mb-8">
                <label for="description" class="block mb-2 text-lg font-medium mono text-[var(--primary)]">Description</label>
                <textarea name="description" id="description" rows="6" class="w-full bg-[rgba(0,245,255,0.05)] border-2 border-[var(--primary)]/30 text-white/90 text-lg rounded-lg focus:ring-[var(--primary)] focus:border-[var(--primary)] p-4 mono">{{ $todo->description }}</textarea>
            </div>
            
            <div class="flex">
                <button type="submit" class="group relative inline-flex items-center border-2 border-[var(--primary)] text-[var(--primary)] px-8 py-4 rounded font-semibold hover:bg-[var(--primary)] hover:text-[var(--darker)] transition-all overflow-hidden">
                    <span class="relative z-10 flex items-center gap-2 mono">
                        UPDATE TASK
                    </span>
                </button>
            </div>
        </form>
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