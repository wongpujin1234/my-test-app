<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <style>
        :root {
            --primary: #00f5ff;
            --secondary: #ff006e;
            --accent: #8338ec;
            --dark: #0a0e27;
            --darker: #050712;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--darker);
            color: #ffffff;
            min-height: 100vh;
        }
        
        .mono {
            font-family: 'JetBrains Mono', monospace;
        }
        
        .grid-bg {
            background-image: 
                linear-gradient(rgba(0, 245, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 245, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        
        .neon-text {
            color: var(--primary);
            text-shadow: 
                0 0 10px var(--primary),
                0 0 20px var(--primary);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .glass-nav {
            background: rgba(5, 7, 18, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 245, 255, 0.1);
        }
        
        .cyber-card {
            position: relative;
            border: 1px solid rgba(0, 245, 255, 0.2);
            background: rgba(10, 14, 39, 0.5);
            backdrop-filter: blur(10px);
            transition: all 0.4s;
        }
        
        .cyber-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(0, 245, 255, 0.3);
        }
    </style>
</head>
<body class="grid-bg">
    <nav class="fixed top-0 left-0 right-0 z-50 glass-nav px-6 py-5">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="text-2xl font-bold mono">
                <a href="/" class="neon-text hover:opacity-80 transition-opacity">TODO</a>
            </div>
            <div class="flex items-center space-x-8">
                <a href="/todos" class="text-white/80 hover:text-[var(--primary)] transition-colors font-medium">Todos</a>
                <a href="/" class="text-white/80 hover:text-[var(--primary)] transition-colors font-medium">Home</a>
            </div>
        </div>
    </nav>
    
    <div class="max-w-5xl mx-auto px-6 py-8 pt-28">
        <header class="mb-12 fade-in">
            <h1 class="text-5xl font-bold">
                <a href="/" class="text-gradient hover:opacity-80 transition-opacity">
                    TODO LIST
                </a>
            </h1>
        </header>
        <main>
            {{ $slot }}
        </main>
    </div>
    
    <script>
        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
        }
        
        window.scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, index * 50);
                }
            });
        }, { threshold: 0.1 });
        
        function initScrollFade() {
            const fadeElements = document.querySelectorAll('.fade-in:not(.observed)');
            fadeElements.forEach(element => {
                element.classList.add('observed');
                window.scrollObserver.observe(element);
            });
        }
        
        initScrollFade();
    </script>
</body>
</html>
