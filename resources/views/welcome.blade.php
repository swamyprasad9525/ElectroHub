<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ElectroHub — Best Electronics Store</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --grid-color: rgba(0, 0, 0, 0.06);
            --dot-color: rgba(0, 0, 0, 0.1);
        }

        body {
            background-color: #fff;
            color: #000;
            overflow-x: hidden;
        }

        .hero-bg {
            position: relative;
            background: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* The Grid */
        .hero-grid {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(to right, var(--grid-color) 1px, transparent 1px);
            background-size: 80px 80px;
            background-position: center center;
            mask-image: radial-gradient(ellipse at center, black 20%, transparent 80%);
        }

        /* Dots at intersections */
        .hero-dots {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(var(--dot-color) 1.5px, transparent 1.5px);
            background-size: 80px 80px;
            background-position: center center;
            mask-image: radial-gradient(ellipse at center, black 20%, transparent 80%);
        }

        .hero-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120%;
            height: 120%;
            background: radial-gradient(circle at center, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 60%);
            pointer-events: none;
            animation: breathe 8s ease-in-out infinite;
        }

        @keyframes breathe {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.8; }
            50% { transform: translate(-50%, -50%) scale(1.1); opacity: 1; }
        }

        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 900px;
            width: 100%;
            text-align: center;
            padding: 0 24px;
        }

        .hero-title {
            font-family: 'Inter', sans-serif;
            font-weight: 800;
            font-size: clamp(3rem, 10vw, 6rem);
            line-height: 1;
            letter-spacing: -0.04em;
            margin-bottom: 24px;
        }

        .hero-subtitle {
            font-family: 'Inter', sans-serif;
            font-size: clamp(1rem, 2.5vw, 1.25rem);
            color: #666;
            max-width: 600px;
            mx-auto: auto;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        .nav-pill {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(0, 0, 0, 0.08);
            padding: 8px 12px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .btn-browse {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .btn-browse:hover {
            border-color: rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: #fff;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 500;
            color: #444;
            margin-bottom: 32px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .fade-in {
            animation: fadeIn 1.2s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="antialiased">
    <!-- Navigation -->
    <div class="fixed top-8 left-0 right-0 z-50 flex justify-center px-6">
        <div class="nav-pill">
            <div class="flex items-center gap-2 pl-2 pr-4 border-r border-gray-100">
                <div class="w-5 h-5 bg-black rounded flex items-center justify-center">
                    <div class="w-2 h-2 bg-white rotate-45"></div>
                </div>
                <span class="font-bold text-black text-sm tracking-tight">ElectroHub</span>
            </div>
            
            <nav class="hidden md:flex items-center gap-6 px-2">
                <a href="#" class="text-sm font-medium text-gray-500 hover:text-black transition-colors">Components</a>
                <a href="#" class="text-sm font-medium text-gray-500 hover:text-black transition-colors">Templates</a>
                <a href="#" class="text-sm font-medium text-gray-500 hover:text-black transition-colors">Showcase</a>
            </nav>

            <div class="flex items-center gap-3 pl-4 pr-2">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-black">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-500 hover:text-black transition-colors">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-black text-white px-4 py-1.5 rounded-full text-xs font-bold hover:bg-gray-800 transition-colors">Get Started</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-bg">
        <div class="hero-grid"></div>
        <div class="hero-dots"></div>
        <div class="hero-glow"></div>

        <div class="hero-content fade-in">
            <!-- Badge -->
            <div class="badge-pill">
                <span class="text-gray-400">Backed by</span>
                <span class="flex items-center gap-1 font-bold text-black">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor"><path d="M24 22.525H0l12-21.05 12 21.05z"/></svg>
                    Vercel OSS Program
                </span>
            </div>

            <!-- Heading -->
            <h1 class="hero-title">
                Build beautiful <br>
                <span class="text-gray-400">interfaces</span> <br>
                with precision and speed
            </h1>

            <!-- Subtitle -->
            <p class="hero-subtitle">
                A curated collection of beautifully crafted React components. <br class="hidden md:block">
                Ready to use in your next big project.
            </p>

            <!-- CTA -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#" class="btn-browse">
                    Browse Components
                </a>
            </div>
        </div>
    </section>


        <!-- Decorative Elements -->
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-white to-transparent"></div>
    </section>

    <!-- Optional: Grid intersection dots (like in the image) -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute top-1/4 left-1/4 w-px h-px bg-gray-300"></div>
        <div class="absolute top-1/4 right-1/4 w-px h-px bg-gray-300"></div>
        <div class="absolute bottom-1/4 left-1/4 w-px h-px bg-gray-300"></div>
        <div class="absolute bottom-1/4 right-1/4 w-px h-px bg-gray-300"></div>
    </div>
</body>
</html>
