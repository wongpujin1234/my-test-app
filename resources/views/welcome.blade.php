<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo - Your Productivity Companion</title>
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
            overflow-x: hidden;
        }
        
        .mono {
            font-family: 'JetBrains Mono', monospace;
        }
        
        /* Neon grid background */
        .grid-bg {
            background-image: 
                linear-gradient(rgba(0, 245, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 245, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
        }
        
        @keyframes gridMove {
            0% { background-position: 0 0; }
            100% { background-position: 50px 50px; }
        }
        
        /* Animated gradient orb */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.5;
            animation: orbFloat 15s ease-in-out infinite;
        }
        
        .orb-1 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, var(--primary), transparent);
            top: -200px;
            left: -200px;
        }
        
        .orb-2 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, var(--secondary), transparent);
            bottom: -150px;
            right: -150px;
            animation-delay: -5s;
        }
        
        .orb-3 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, var(--accent), transparent);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
        }
        
        @keyframes orbFloat {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(30px, -30px) scale(1.1);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }
        
        /* Neon text */
        .neon-text {
            text-shadow: 
                0 0 10px var(--primary),
                0 0 20px var(--primary),
                0 0 30px var(--primary),
                0 0 40px var(--primary);
        }
        
        .neon-text-pink {
            text-shadow: 
                0 0 10px var(--secondary),
                0 0 20px var(--secondary),
                0 0 30px var(--secondary);
        }
        
        /* Glitch effect */
        @keyframes glitch {
            0%, 100% {
                transform: translate(0);
            }
            20% {
                transform: translate(-2px, 2px);
            }
            40% {
                transform: translate(-2px, -2px);
            }
            60% {
                transform: translate(2px, 2px);
            }
            80% {
                transform: translate(2px, -2px);
            }
        }
        
        .glitch:hover {
            animation: glitch 0.3s infinite;
        }
        
        /* Scanline effect */
        .scanline {
            position: relative;
            overflow: hidden;
        }
        
        .scanline::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            animation: scan 3s linear infinite;
        }
        
        @keyframes scan {
            0% { transform: translateY(0); opacity: 1; }
            100% { transform: translateY(100vh); opacity: 0; }
        }
        
        /* Button hover effect */
        .btn-cyber {
            position: relative;
            overflow: hidden;
            border: 2px solid var(--primary);
            background: transparent;
            color: var(--primary);
            transition: all 0.3s;
        }
        
        .btn-cyber::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--primary);
            transition: left 0.3s;
            z-index: -1;
        }
        
        .btn-cyber:hover::before {
            left: 0;
        }
        
        .btn-cyber:hover {
            color: var(--darker);
            box-shadow: 
                0 0 20px var(--primary),
                inset 0 0 20px rgba(0, 245, 255, 0.2);
        }
        
        /* Card hover */
        .cyber-card {
            position: relative;
            border: 1px solid rgba(0, 245, 255, 0.2);
            background: rgba(10, 14, 39, 0.5);
            backdrop-filter: blur(10px);
            transition: all 0.4s;
        }
        
        .cyber-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 2px solid transparent;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent)) border-box;
            -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.4s;
        }
        
        .cyber-card:hover::before {
            opacity: 1;
        }
        
        .cyber-card:hover {
            transform: translateY(-10px);
            box-shadow: 
                0 20px 40px rgba(0, 245, 255, 0.3),
                0 0 80px rgba(0, 245, 255, 0.1);
            border-color: var(--primary);
        }
        
        /* Scroll fade */
        .fade-in {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Typography */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Particle effect */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: var(--primary);
            border-radius: 50%;
            animation: particleFloat 10s infinite;
        }
        
        @keyframes particleFloat {
            0% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }
    </style>
</head>
<body class="grid-bg scanline">
    <!-- Animated orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    
    <!-- Particles -->
    <div class="particles"></div>
    
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-[rgba(5,7,18,0.8)] backdrop-blur-xl border-b border-[rgba(0,245,255,0.1)] px-6 py-5">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="text-2xl font-bold mono">
                <a href="/" class="neon-text glitch inline-block">TODO</a>
            </div>
            <div class="flex items-center space-x-8">
                <a href="/todos" class="text-white/80 hover:text-[var(--primary)] transition-colors font-medium">Todos</a>
                <a href="/todos" class="btn-cyber px-6 py-2.5 rounded font-semibold">
                    Get Started
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center relative pt-20 px-6">
        <div class="max-w-6xl mx-auto text-center relative z-10">
            <div class="mb-6 fade-in">
                <span class="mono text-[var(--primary)] text-sm tracking-widest uppercase">v2.0.1</span>
            </div>
            
            <h1 id="hero-title" class="text-8xl md:text-9xl font-bold mb-8 fade-in">
                <span class="neon-text">PRODUCTIVE</span><br>
                <span class="text-gradient">FUTURE</span>
            </h1>
            
            <p id="hero-subtitle" class="text-2xl md:text-3xl text-white/70 mb-16 max-w-3xl mx-auto font-light mono fade-in">
                > Manage tasks. Achieve goals. Build the future.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center fade-in">
                <a href="/todos" class="btn-cyber px-12 py-5 rounded font-bold text-lg">
                    VIEW TODOS
                </a>
                <a href="/todos" class="border-2 border-white/20 px-12 py-5 rounded font-semibold text-lg hover:border-[var(--primary)] hover:text-[var(--primary)] transition-all">
                    LEARN MORE
                </a>
            </div>
            
            <!-- Stats -->
            <div class="mt-24 grid grid-cols-3 gap-8 max-w-3xl mx-auto fade-in">
                <div class="text-center">
                    <div class="text-4xl font-bold text-[var(--primary)] mb-2">∞</div>
                    <div class="text-white/60 mono text-sm">TASKS</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-[var(--secondary)] mb-2">24/7</div>
                    <div class="text-white/60 mono text-sm">AVAILABLE</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-[var(--accent)] mb-2">100%</div>
                    <div class="text-white/60 mono text-sm">FOCUSED</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features -->
    <section class="py-40 px-6 relative">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-24 fade-in">
                <h2 class="text-6xl font-bold mb-6">
                    <span class="text-gradient">ESSENTIAL FEATURES</span>
                </h2>
                <p class="text-xl text-white/60 mono">// Everything you need to stay productive</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                <!-- Feature 1 -->
                <div class="cyber-card rounded-2xl p-8 fade-in group">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-[var(--primary)]/20 to-[var(--primary)]/5 rounded-xl flex items-center justify-center text-4xl border border-[var(--primary)]/30">
                            ⚡
                        </div>
                        <span class="text-[var(--primary)] text-xs mono font-semibold">FAST</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-[var(--primary)] transition-colors">Lightning Speed</h3>
                    <p class="text-white/60 leading-relaxed mb-6 text-sm">
                        Experience blazing-fast performance with instant updates and zero latency. Your tasks sync in real-time.
                    </p>
                    <a href="/todos" class="inline-block text-[var(--primary)] text-sm font-semibold hover:underline mono">
                        Try Now →
                    </a>
                </div>
                
                <!-- Feature 2 -->
                <div class="cyber-card rounded-2xl p-8 fade-in group" style="animation-delay: 0.1s;">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-[var(--secondary)]/20 to-[var(--secondary)]/5 rounded-xl flex items-center justify-center text-4xl border border-[var(--secondary)]/30">
                            🎯
                        </div>
                        <span class="text-[var(--secondary)] text-xs mono font-semibold">SMART</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-[var(--secondary)] transition-colors">Smart Organization</h3>
                    <p class="text-white/60 leading-relaxed mb-6 text-sm">
                        Intelligent task management with automatic categorization and priority suggestions. Stay focused on what matters.
                    </p>
                    <a href="/todos" class="inline-block text-[var(--secondary)] text-sm font-semibold hover:underline mono">
                        Explore →
                    </a>
                </div>
                
                <!-- Feature 3 -->
                <div class="cyber-card rounded-2xl p-8 fade-in group" style="animation-delay: 0.2s;">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-[var(--accent)]/20 to-[var(--accent)]/5 rounded-xl flex items-center justify-center text-4xl border border-[var(--accent)]/30">
                            🔒
                        </div>
                        <span class="text-[var(--accent)] text-xs mono font-semibold">SECURE</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-[var(--accent)] transition-colors">Secure & Private</h3>
                    <p class="text-white/60 leading-relaxed mb-6 text-sm">
                        Your data is encrypted and secure. We never share your information. Your privacy is our priority.
                    </p>
                    <a href="/todos" class="inline-block text-[var(--accent)] text-sm font-semibold hover:underline mono">
                        Learn More →
                    </a>
                </div>
                
                <!-- Feature 4 -->
                <div class="cyber-card rounded-2xl p-8 fade-in group" style="animation-delay: 0.3s;">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-[var(--primary)]/20 to-[var(--accent)]/5 rounded-xl flex items-center justify-center text-4xl border border-[var(--primary)]/30">
                            📱
                        </div>
                        <span class="text-[var(--primary)] text-xs mono font-semibold">MOBILE</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-[var(--primary)] transition-colors">Responsive Design</h3>
                    <p class="text-white/60 leading-relaxed mb-6 text-sm">
                        Access your tasks from any device. Beautiful interface that adapts perfectly to desktop, tablet, and mobile.
                    </p>
                    <a href="/todos" class="inline-block text-[var(--primary)] text-sm font-semibold hover:underline mono">
                        View Demo →
                    </a>
                </div>
                
                <!-- Feature 5 -->
                <div class="cyber-card rounded-2xl p-8 fade-in group" style="animation-delay: 0.4s;">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-[var(--secondary)]/20 to-[var(--primary)]/5 rounded-xl flex items-center justify-center text-4xl border border-[var(--secondary)]/30">
                            🎨
                        </div>
                        <span class="text-[var(--secondary)] text-xs mono font-semibold">BEAUTIFUL</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-[var(--secondary)] transition-colors">Beautiful UI</h3>
                    <p class="text-white/60 leading-relaxed mb-6 text-sm">
                        Stunning cyberpunk-inspired design with neon effects and smooth animations. Productivity never looked this good.
                    </p>
                    <a href="/todos" class="inline-block text-[var(--secondary)] text-sm font-semibold hover:underline mono">
                        See Design →
                    </a>
                </div>
                
                <!-- Feature 6 -->
                <div class="cyber-card rounded-2xl p-8 fade-in group" style="animation-delay: 0.5s;">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-[var(--accent)]/20 to-[var(--secondary)]/5 rounded-xl flex items-center justify-center text-4xl border border-[var(--accent)]/30">
                            📊
                        </div>
                        <span class="text-[var(--accent)] text-xs mono font-semibold">ANALYTICS</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-[var(--accent)] transition-colors">Progress Tracking</h3>
                    <p class="text-white/60 leading-relaxed mb-6 text-sm">
                        Track your productivity with detailed analytics. See your progress, identify patterns, and optimize your workflow.
                    </p>
                    <a href="/todos" class="inline-block text-[var(--accent)] text-sm font-semibold hover:underline mono">
                        View Stats →
                    </a>
                </div>
            </div>
            
            <!-- Additional Features Row -->
            <div class="grid md:grid-cols-2 gap-8 mb-16">
                <!-- Feature 7 -->
                <div class="cyber-card rounded-2xl p-8 fade-in group" style="animation-delay: 0.6s;">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-[var(--primary)]/20 to-[var(--secondary)]/5 rounded-xl flex items-center justify-center text-3xl border border-[var(--primary)]/30">
                            ⌨️
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-1 group-hover:text-[var(--primary)] transition-colors">Keyboard Shortcuts</h3>
                            <span class="text-[var(--primary)] text-xs mono">POWER USER</span>
                        </div>
                    </div>
                    <p class="text-white/60 leading-relaxed mb-4 text-sm">
                        Navigate faster with intuitive keyboard shortcuts. Power users can manage tasks without touching the mouse.
                    </p>
                    <a href="/todos" class="btn-cyber px-4 py-2 text-xs rounded font-semibold inline-block">
                        SHORTCUTS
                    </a>
                </div>
                
                <!-- Feature 8 -->
                <div class="cyber-card rounded-2xl p-8 fade-in group" style="animation-delay: 0.7s;">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-[var(--secondary)]/20 to-[var(--accent)]/5 rounded-xl flex items-center justify-center text-3xl border border-[var(--secondary)]/30">
                            🔔
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-1 group-hover:text-[var(--secondary)] transition-colors">Smart Notifications</h3>
                            <span class="text-[var(--secondary)] text-xs mono">ALERTS</span>
                        </div>
                    </div>
                    <p class="text-white/60 leading-relaxed mb-4 text-sm">
                        Never miss a deadline. Get intelligent reminders and notifications tailored to your workflow and priorities.
                    </p>
                    <a href="/todos" class="btn-cyber px-4 py-2 text-xs rounded font-semibold inline-block">
                        SETUP
                    </a>
                </div>
            </div>
            
            <!-- CTA for Features -->
            <div class="text-center fade-in">
                <div class="cyber-card rounded-2xl p-12 inline-block">
                    <h3 class="text-3xl font-bold text-white mb-4">
                        <span class="text-gradient">Ready to Experience All Features?</span>
                    </h3>
                    <p class="text-white/60 mb-8 mono">Start organizing your tasks today</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="/todos" class="btn-cyber px-8 py-4 rounded font-bold">
                            GET STARTED
                        </a>
                        <a href="/todos" class="border-2 border-white/20 px-8 py-4 rounded font-semibold hover:border-[var(--primary)] hover:text-[var(--primary)] transition-all">
                            EXPLORE FEATURES
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- How It Works -->
    <section class="py-40 px-6 relative">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-24 fade-in">
                <h2 class="text-6xl font-bold mb-6">
                    <span class="text-gradient">HOW IT WORKS</span>
                </h2>
                <p class="text-xl text-white/60 mono">// Simple steps to maximum productivity</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-12 mb-16">
                <div class="text-center fade-in">
                    <div class="w-24 h-24 bg-gradient-to-br from-[var(--primary)]/20 to-[var(--primary)]/5 rounded-2xl flex items-center justify-center text-5xl mb-6 mx-auto border border-[var(--primary)]/30">
                        <span class="mono text-[var(--primary)] font-bold text-4xl">01</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Create Tasks</h3>
                    <p class="text-white/60 leading-relaxed">
                        Add your tasks with titles and detailed descriptions. Organize everything in one place.
                    </p>
                </div>
                
                <div class="text-center fade-in" style="animation-delay: 0.1s;">
                    <div class="w-24 h-24 bg-gradient-to-br from-[var(--secondary)]/20 to-[var(--secondary)]/5 rounded-2xl flex items-center justify-center text-5xl mb-6 mx-auto border border-[var(--secondary)]/30">
                        <span class="mono text-[var(--secondary)] font-bold text-4xl">02</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Stay Organized</h3>
                    <p class="text-white/60 leading-relaxed">
                        View all your tasks in a beautiful, organized list. Track your progress effortlessly.
                    </p>
                </div>
                
                <div class="text-center fade-in" style="animation-delay: 0.2s;">
                    <div class="w-24 h-24 bg-gradient-to-br from-[var(--accent)]/20 to-[var(--accent)]/5 rounded-2xl flex items-center justify-center text-5xl mb-6 mx-auto border border-[var(--accent)]/30">
                        <span class="mono text-[var(--accent)] font-bold text-4xl">03</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Achieve Goals</h3>
                    <p class="text-white/60 leading-relaxed">
                        Complete tasks, view details, and celebrate your productivity wins.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- About Section -->
    <section class="py-40 px-6 relative bg-[rgba(0,245,255,0.02)]">
        <div class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div class="fade-in">
                    <h2 class="text-6xl font-bold mb-6">
                        <span class="text-gradient">ABOUT TODO</span>
                    </h2>
                    <p class="text-xl text-white/70 mb-6 leading-relaxed">
                        Todo is a modern, cyberpunk-inspired task management application designed for the digital age. 
                        Built with cutting-edge technology and a passion for productivity.
                    </p>
                    <p class="text-lg text-white/60 mb-8 leading-relaxed">
                        We believe that staying organized shouldn't be complicated. Our mission is to provide a 
                        beautiful, intuitive interface that makes task management effortless and enjoyable.
                    </p>
                    <div class="flex gap-4">
                        <a href="/todos" class="btn-cyber px-6 py-3 rounded font-semibold">
                            GET STARTED
                        </a>
                        <a href="/todos" class="border-2 border-white/20 px-6 py-3 rounded font-semibold hover:border-[var(--primary)] hover:text-[var(--primary)] transition-all">
                            LEARN MORE
                        </a>
                    </div>
                </div>
                <div class="cyber-card rounded-2xl p-10 fade-in" style="animation-delay: 0.2s;">
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-[var(--primary)]/20 rounded-lg flex items-center justify-center text-2xl">
                                🚀
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-white mb-1">Fast Performance</h4>
                                <p class="text-white/60 text-sm">Lightning-fast load times</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-[var(--secondary)]/20 rounded-lg flex items-center justify-center text-2xl">
                                💎
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-white mb-1">Premium Design</h4>
                                <p class="text-white/60 text-sm">Cyberpunk aesthetic</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-[var(--accent)]/20 rounded-lg flex items-center justify-center text-2xl">
                                🔧
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-white mb-1">Easy to Use</h4>
                                <p class="text-white/60 text-sm">Intuitive interface</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Use Cases -->
    <section class="py-40 px-6 relative">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-24 fade-in">
                <h2 class="text-6xl font-bold mb-6">
                    <span class="text-gradient">PERFECT FOR</span>
                </h2>
                <p class="text-xl text-white/60 mono">// Who can benefit from Todo</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="cyber-card rounded-2xl p-8 text-center fade-in">
                    <div class="text-5xl mb-4">💼</div>
                    <h3 class="text-xl font-bold text-white mb-3">Professionals</h3>
                    <p class="text-white/60 text-sm">
                        Manage work projects and deadlines efficiently
                    </p>
                </div>
                
                <div class="cyber-card rounded-2xl p-8 text-center fade-in" style="animation-delay: 0.1s;">
                    <div class="text-5xl mb-4">🎓</div>
                    <h3 class="text-xl font-bold text-white mb-3">Students</h3>
                    <p class="text-white/60 text-sm">
                        Track assignments and study schedules
                    </p>
                </div>
                
                <div class="cyber-card rounded-2xl p-8 text-center fade-in" style="animation-delay: 0.2s;">
                    <div class="text-5xl mb-4">👨‍💻</div>
                    <h3 class="text-xl font-bold text-white mb-3">Developers</h3>
                    <p class="text-white/60 text-sm">
                        Organize coding tasks and project milestones
                    </p>
                </div>
                
                <div class="cyber-card rounded-2xl p-8 text-center fade-in" style="animation-delay: 0.3s;">
                    <div class="text-5xl mb-4">🏠</div>
                    <h3 class="text-xl font-bold text-white mb-3">Home Users</h3>
                    <p class="text-white/60 text-sm">
                        Keep track of personal tasks and goals
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Benefits -->
    <section class="py-40 px-6 relative bg-[rgba(255,0,110,0.02)]">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-24 fade-in">
                <h2 class="text-6xl font-bold mb-6">
                    <span class="text-gradient">WHY CHOOSE TODO</span>
                </h2>
                <p class="text-xl text-white/60 mono">// Benefits that matter</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="cyber-card rounded-2xl p-8 fade-in">
                    <div class="text-4xl mb-4 text-[var(--primary)]">⚡</div>
                    <h3 class="text-2xl font-bold text-white mb-4">Instant Access</h3>
                    <p class="text-white/60 leading-relaxed mb-6">
                        No downloads required. Access your tasks instantly from any device with an internet connection.
                    </p>
                    <div class="flex items-center gap-2 text-[var(--primary)] text-sm mono">
                        <span>→</span>
                        <span>Always Available</span>
                    </div>
                </div>
                
                <div class="cyber-card rounded-2xl p-8 fade-in" style="animation-delay: 0.1s;">
                    <div class="text-4xl mb-4 text-[var(--secondary)]">🎨</div>
                    <h3 class="text-2xl font-bold text-white mb-4">Beautiful Experience</h3>
                    <p class="text-white/60 leading-relaxed mb-6">
                        Enjoy a stunning cyberpunk-inspired interface that makes task management a visual delight.
                    </p>
                    <div class="flex items-center gap-2 text-[var(--secondary)] text-sm mono">
                        <span>→</span>
                        <span>Visual Excellence</span>
                    </div>
                </div>
                
                <div class="cyber-card rounded-2xl p-8 fade-in" style="animation-delay: 0.2s;">
                    <div class="text-4xl mb-4 text-[var(--accent)]">🚀</div>
                    <h3 class="text-2xl font-bold text-white mb-4">Stay Productive</h3>
                    <p class="text-white/60 leading-relaxed mb-6">
                        Boost your productivity with organized task management. Never miss a deadline again.
                    </p>
                    <div class="flex items-center gap-2 text-[var(--accent)] text-sm mono">
                        <span>→</span>
                        <span>Maximum Efficiency</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- FAQ Section -->
    <section class="py-40 px-6 relative">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-24 fade-in">
                <h2 class="text-6xl font-bold mb-6">
                    <span class="text-gradient">FAQ</span>
                </h2>
                <p class="text-xl text-white/60 mono">// Frequently asked questions</p>
            </div>
            
            <div class="space-y-6">
                <div class="cyber-card rounded-2xl p-8 fade-in">
                    <h3 class="text-xl font-bold text-white mb-3 flex items-center gap-3">
                        <span class="text-[var(--primary)]">Q:</span>
                        Is Todo free to use?
                    </h3>
                    <p class="text-white/60 leading-relaxed ml-8">
                        Yes! Todo is completely free to use. No hidden fees, no subscriptions. Just pure productivity.
                    </p>
                </div>
                
                <div class="cyber-card rounded-2xl p-8 fade-in" style="animation-delay: 0.1s;">
                    <h3 class="text-xl font-bold text-white mb-3 flex items-center gap-3">
                        <span class="text-[var(--secondary)]">Q:</span>
                        How do I create a new task?
                    </h3>
                    <p class="text-white/60 leading-relaxed ml-8">
                        Simply navigate to the Todos page and click on any existing task to see how they're structured. 
                        You can add new tasks through the database or admin panel.
                    </p>
                </div>
                
                <div class="cyber-card rounded-2xl p-8 fade-in" style="animation-delay: 0.2s;">
                    <h3 class="text-xl font-bold text-white mb-3 flex items-center gap-3">
                        <span class="text-[var(--accent)]">Q:</span>
                        Can I access Todo on mobile devices?
                    </h3>
                    <p class="text-white/60 leading-relaxed ml-8">
                        Absolutely! Todo is fully responsive and works beautifully on desktop, tablet, and mobile devices. 
                        The interface adapts seamlessly to any screen size.
                    </p>
                </div>
                
                <div class="cyber-card rounded-2xl p-8 fade-in" style="animation-delay: 0.3s;">
                    <h3 class="text-xl font-bold text-white mb-3 flex items-center gap-3">
                        <span class="text-[var(--primary)]">Q:</span>
                        Is my data secure?
                    </h3>
                    <p class="text-white/60 leading-relaxed ml-8">
                        Yes, your data is stored securely. We use industry-standard encryption and security practices 
                        to protect your information.
                    </p>
                </div>
                
                <div class="cyber-card rounded-2xl p-8 fade-in" style="animation-delay: 0.4s;">
                    <h3 class="text-xl font-bold text-white mb-3 flex items-center gap-3">
                        <span class="text-[var(--secondary)]">Q:</span>
                        How do I get started?
                    </h3>
                    <p class="text-white/60 leading-relaxed ml-8">
                        Getting started is easy! Click the "Get Started" or "View Todos" button in the navigation 
                        to begin organizing your tasks right away.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Final CTA -->
    <section class="py-40 px-6 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-[var(--primary)]/10 via-[var(--secondary)]/10 to-[var(--accent)]/10"></div>
        <div class="max-w-5xl mx-auto text-center relative z-10 fade-in">
            <h2 class="text-7xl font-bold mb-8">
                <span class="neon-text-pink">READY?</span>
            </h2>
            <p class="text-2xl text-white/70 mb-12 mono">
                > Begin your journey to productivity
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="/todos" class="inline-block btn-cyber px-12 py-5 rounded font-bold text-lg">
                    START NOW
                </a>
                <a href="/todos" class="border-2 border-white/20 px-12 py-5 rounded font-semibold text-lg hover:border-[var(--primary)] hover:text-[var(--primary)] transition-all">
                    VIEW TODOS
                </a>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="border-t border-[rgba(0,245,255,0.1)] py-12 px-6">
        <div class="max-w-6xl mx-auto text-center">
            <p class="text-white/40 mono">
                © 2024 TODO • Built with <span class="text-[var(--primary)]">code</span> and <span class="text-[var(--secondary)]">passion</span>
            </p>
        </div>
    </footer>
    
    <script>
        // GSAP Animations - Smooth fade on scroll
        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
            
            // Animate hero elements as you scroll
            gsap.timeline({
                scrollTrigger: {
                    trigger: "#hero-title",
                    start: "top top",
                    end: "+=400",
                    scrub: 1,
                }
            })
            .to("#hero-title", { scale: 0.9, opacity: 0.7, y: -50, duration: 1 })
            .to("#hero-subtitle", { opacity: 0.5, y: -30, duration: 0.5 }, "-=0.5");
        }
        
        // Intersection Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, index * 100);
                }
            });
        }, { threshold: 0.1 });
        
        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
        
        // Particles
        const particlesContainer = document.querySelector('.particles');
        for (let i = 0; i < 50; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 10 + 's';
            particle.style.animationDuration = (Math.random() * 5 + 5) + 's';
            particlesContainer.appendChild(particle);
        }
        
        // Button interactions
        document.querySelectorAll('a[href="/todos"]').forEach(btn => {
            btn.addEventListener('mouseenter', () => {
                if (typeof gsap !== 'undefined') {
                    gsap.to(btn, { scale: 1.05, duration: 0.3 });
                }
            });
            btn.addEventListener('mouseleave', () => {
                if (typeof gsap !== 'undefined') {
                    gsap.to(btn, { scale: 1, duration: 0.3 });
                }
            });
        });
    </script>
</body>
</html>
