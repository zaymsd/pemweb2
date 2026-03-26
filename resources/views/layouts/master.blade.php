<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SolarSync - Sistem Informasi Manajemen PLTS.">
    <title>SolarSync | Masa Depan Energi Terbarukan</title>

    {{-- Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Bootstrap 5 & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    {{-- AOS Animation --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --solar-primary: #059669;    /* Clean Emerald */
            --solar-primary-light: #34d399; 
            --solar-primary-dark: #047857;
            --solar-accent: #f59e0b;     /* Sun Yellow */
            --solar-dark: #0f172a;       /* Deep Slate */
            --solar-surface: #ffffff;
            --solar-bg: #f8fafc;
            --solar-text: #334155;
            --solar-text-dark: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--solar-bg);
            color: var(--solar-text);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Modern Utilities ── */
        .text-gradient {
            background: linear-gradient(135deg, var(--solar-primary-light), var(--solar-primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ── Floating Navbar ── */
        .navbar-floating {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 100px;
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.08);
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        /* ── Premium Buttons ── */
        .btn-premium {
            background: linear-gradient(135deg, var(--solar-primary), var(--solar-primary-dark));
            color: #fff;
            border: none;
            box-shadow: 0 10px 20px -5px rgba(5, 150, 105, 0.4);
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px -5px rgba(5, 150, 105, 0.5);
            color: #fff;
        }
        
        .btn-glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            transform: translateY(-3px);
        }

        /* ── Glass Cards ── */
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.8);
            border-radius: 1.5rem;
            box-shadow: 0 15px 35px -15px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .glass-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px -20px rgba(5, 150, 105, 0.15);
            border-color: rgba(5, 150, 105, 0.3);
        }
        .glass-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, var(--solar-primary), var(--solar-accent));
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .glass-card:hover::before { opacity: 1; }

        /* ── Icon Boxes ── */
        .icon-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(5, 150, 105, 0.1), rgba(5, 150, 105, 0.05));
            color: var(--solar-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
            transition: all 0.4s ease;
        }
        .glass-card:hover .icon-circle {
            background: var(--solar-primary);
            color: #fff;
            transform: scale(1.1) rotate(5deg);
        }

        /* ── Hero Customization ── */
        .hero-wrapper {
            position: relative;
            min-height: 95vh;
            border-radius: 0 0 3rem 3rem;
            overflow: hidden;
            background-color: var(--solar-dark);
        }
        .hero-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0.3;
            mix-blend-mode: overlay;
        }
        .hero-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.30) 0%, rgba(4, 120, 87, 0.50) 100%);
        }

        /* ── Typography Enhancements ── */
        h1, h2, h3, h4, h5, h6 {
            color: var(--solar-text-dark);
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        .section-subtitle {
            font-weight: 700;
            color: var(--solar-primary);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            display: block;
        }
    </style>
    @stack('styles')
</head>
<body>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    {{-- Bootstrap & Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true,
                offset: 100
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
