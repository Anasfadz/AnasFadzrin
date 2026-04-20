<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" x-data="{ 
        darkMode: localStorage.getItem('darkMode') === 'true' 
    }"
    x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val)); if(darkMode) document.documentElement.classList.add('dark'); $watch('darkMode', val => val ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark'))">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anas Fadzrin - Software Developer & Payment Gateway Specialist</title>
    <meta name="description"
        content="Experienced Laravel developer specializing in FPX & Credit Card payment integration, PCI-DSS compliance, and high-performance web applications.">
    <meta name="keywords"
        content="Anas Fadzrin, Laravel Developer, Payment Gateway Integration, PHP, PCI-DSS, API Development, Software Engineer, Malaysia">
    <meta name="author" content="Anas Fadzrin">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Anas Fadzrin - Software Developer & Payment Gateway Specialist">
    <meta property="og:description"
        content="Building secure, scalable payment gateways and high-performance Laravel applications.">
    <meta property="og:image" content="{{ asset('images/hero_developer.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url('/') }}">
    <meta property="twitter:title" content="Anas Fadzrin - Software Developer & Payment Gateway Specialist">
    <meta property="twitter:description"
        content="Building secure, scalable payment gateways and high-performance Laravel applications.">
    <meta property="twitter:image" content="{{ asset('images/hero_developer.png') }}">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Person",
        "name": "Anas Fadzrin",
        "jobTitle": "Software Developer",
        "url": "{{ url('/') }}",
        "image": "{{ asset('images/hero_developer.png') }}",
        "description": "Experienced Laravel developer specializing in FPX & Credit Card payment integration.",
        "knowsAbout": ["Laravel", "PHP", "Payment Gateways", "PCI-DSS", "API Integration", "Web Development"],
        "address": {
            "@@type": "PostalAddress",
            "addressLocality": "Kuala Lumpur",
            "addressCountry": "MY"
        }
    }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans text-gray-700 dark:text-gray-300 antialiased bg-white dark:bg-slate-900 transition-colors duration-300"
    x-data="{ mobileMenuOpen: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">

    <!-- Sticky Header -->
    <header class="fixed top-0 w-full z-50 transition-all duration-300"
        :class="{ 'bg-white/80 dark:bg-slate-900/80 backdrop-blur-md shadow-sm py-3': scrolled, 'bg-transparent py-5': !scrolled }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <a href="#" class="text-2xl font-bold text-dark dark:text-white tracking-tighter">
                        Anas<span class="text-primary">Fadzrin</span>
                    </a>
                </div>

                <nav class="hidden md:flex space-x-8">
                    <a href="#" class="text-dark dark:text-white font-medium hover:text-primary transition">Home</a>
                    <a href="#expertise"
                        class="text-gray-500 dark:text-gray-300 font-medium hover:text-primary transition">Expertise</a>
                    <a href="#projects"
                        class="text-gray-500 dark:text-gray-300 font-medium hover:text-primary transition">Projects</a>
                    <a href="#experience"
                        class="text-gray-500 dark:text-gray-300 font-medium hover:text-primary transition">Experience</a>
                </nav>

                <!-- CTA & Theme Toggle -->
                <div class="hidden md:flex items-center space-x-4">
                    <!-- Theme Toggle -->
                    <button @click="darkMode = !darkMode"
                        class="p-2 rounded-full text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-slate-800 transition focus:outline-none">
                        <!-- Sun -->
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Moon -->
                        <svg x-show="darkMode" style="display: none;" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <a href="#contact"
                        class="px-6 py-2.5 bg-primary hover:bg-primary-hover text-white font-semibold rounded-full shadow-lg shadow-purple-200 dark:shadow-purple-900/40 transition transform hover:-translate-y-0.5">
                        Contact Me
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="text-gray-500 hover:text-dark focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition
            class="md:hidden bg-white dark:bg-slate-900 border-t border-gray-100 dark:border-gray-800 absolute w-full"
            style="display: none;">
            <div class="px-4 pt-2 pb-6 space-y-1 shadow-lg">
                <div class="flex items-center justify-between px-3 py-2">
                    <span class="text-gray-600 dark:text-gray-400 font-medium">Appearance</span>
                    <button @click="darkMode = !darkMode"
                        class="p-2 rounded-full bg-gray-100 dark:bg-slate-800 text-gray-500 dark:text-gray-400">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg x-show="darkMode" style="display: none;" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>
                </div>
                <a href="#"
                    class="block px-3 py-2 text-base font-medium text-dark dark:text-white bg-purple-50 dark:bg-slate-800 rounded-md">Home</a>
                <a href="#expertise"
                    class="block px-3 py-2 text-base font-medium text-gray-600 dark:text-gray-300 hover:text-primary hover:bg-gray-50 dark:hover:bg-slate-800 rounded-md">Expertise</a>
                <a href="#projects"
                    class="block px-3 py-2 text-base font-medium text-gray-600 dark:text-gray-300 hover:text-primary hover:bg-gray-50 dark:hover:bg-slate-800 rounded-md">Projects</a>
                <a href="#experience"
                    class="block px-3 py-2 text-base font-medium text-gray-600 dark:text-gray-300 hover:text-primary hover:bg-gray-50 dark:hover:bg-slate-800 rounded-md">Experience</a>
                <a href="#contact"
                    class="block w-full mt-4 text-center px-6 py-3 bg-primary text-white font-semibold rounded-full">
                    Contact Me
                </a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
            <!-- Background Gradients -->
            <div
                class="absolute top-0 right-0 -mr-20 -mt-20 w-[600px] h-[600px] bg-purple-100/50 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob">
            </div>
            <div
                class="absolute top-0 left-0 -ml-20 -mt-20 w-[600px] h-[600px] bg-pink-100/50 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000">
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="grid lg:grid-cols-2 gap-16 lg:gap-12 items-center">
                    <!-- Text Content -->
                    <div class="text-center lg:text-left relative z-10">
                        <div
                            class="inline-flex items-center px-4 py-1.5 rounded-full border border-purple-100 bg-white/50 dark:bg-slate-800/50 dark:border-purple-500/30 backdrop-blur-sm text-purple-700 dark:text-purple-300 text-sm font-medium mb-8 shadow-sm">
                            <span
                                class="flex h-2 w-2 rounded-full bg-purple-600 dark:bg-purple-400 mr-2.5 animate-pulse"></span>
                            Software & Payment Gateway Developer
                        </div>
                        <h1 class="text-5xl lg:text-7xl font-bold text-dark tracking-tight leading-[1.1] mb-6">
                            Building Secure <br />
                            <span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-500 dark:from-purple-400 dark:to-pink-400">Web
                                Solutions</span>
                        </h1>
                        <p
                            class="text-lg lg:text-xl text-gray-500 dark:text-gray-300 mb-10 max-w-lg mx-auto lg:mx-0 leading-relaxed font-medium">
                            Experienced Laravel developer specializing in FPX & Credit Card payment integration,
                            PCI-DSS compliance, and high-performance applications.
                        </p>
                        <div
                            class="flex flex-col sm:flex-row items-center justify-center lg:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                            <a href="#projects"
                                class="w-full sm:w-auto px-8 py-4 bg-dark dark:bg-white text-white dark:text-dark font-bold rounded-full shadow-xl shadow-purple-900/10 hover:shadow-2xl hover:shadow-purple-900/20 transition-all transform hover:-translate-y-1">
                                View Projects
                            </a>
                            <a href="#contact"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 bg-white dark:bg-transparent border border-gray-100 dark:border-gray-700 text-dark dark:text-white font-bold rounded-full hover:bg-gray-50 dark:hover:bg-slate-800 transition shadow-sm hover:shadow-md group">
                                <span
                                    class="h-8 w-8 rounded-full bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-300 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z" />
                                    </svg>
                                </span>
                                Get In Touch
                            </a>
                        </div>
                    </div>

                    <!-- Hero Image -->
                    <div class="relative lg:h-[650px] lg:-mr-12">
                        <div
                            class="relative z-10 rounded-[2.5rem] overflow-hidden shadow-2xl shadow-purple-900/20 ring-1 ring-gray-900/5 h-full transform rotate-1 hover:rotate-0 transition-transform duration-700 ease-out">
                            <img src="/images/hero_developer.png" alt="Developer Workspace"
                                class="w-full h-full object-cover scale-105 hover:scale-100 transition-transform duration-1000">

                            <!-- Floating Card -->
                            <div
                                class="absolute bottom-8 left-8 right-8 bg-white/70 dark:bg-slate-800/80 backdrop-blur-xl p-5 rounded-2xl shadow-xl border border-white/60 dark:border-white/10 flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div
                                        class="h-14 w-14 rounded-full bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/30 dark:to-green-800/30 flex items-center justify-center text-green-600 dark:text-green-400 shadow-inner">
                                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-0.5">
                                            Security Status</p>
                                        <p class="text-lg font-bold text-dark dark:text-white">PCI-DSS Compliant</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-primary font-black text-2xl tracking-tight">100%</p>
                                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Secure</p>
                                </div>
                            </div>
                        </div>

                        <!-- Decor Elements -->
                        <div
                            class="absolute -right-12 top-1/4 h-24 w-24 bg-yellow-400 rounded-full mix-blend-multiply filter blur-2xl opacity-30 animate-blob animation-delay-4000">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Strip (Glassmorphism) -->
        <div class="max-w-6xl mx-auto px-4 -mt-10 relative z-20">
            <div
                class="bg-white/70 dark:bg-slate-800/80 backdrop-blur-xl rounded-2xl shadow-xl shadow-purple-900/5 dark:shadow-purple-900/20 ml-4 mr-4 p-8 border border-white/50 dark:border-white/10">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-gray-200/50">
                    <div>
                        <dd class="text-3xl lg:text-4xl font-extrabold text-dark dark:text-white mb-1">5+</dd>
                        <dt class="text-sm text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wide">Years
                            Experience
                        </dt>
                    </div>
                    <div>
                        <dd class="text-3xl lg:text-4xl font-extrabold text-dark dark:text-white mb-1">20+</dd>
                        <dt class="text-sm text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wide">
                            Projects Delivered
                        </dt>
                    </div>
                    <div>
                        <dd class="text-3xl lg:text-4xl font-extrabold text-dark dark:text-white mb-1">100%</dd>
                        <dt class="text-sm text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wide">
                            Commitment</dt>
                    </div>
                    <div>
                        <dd class="text-3xl lg:text-4xl font-extrabold text-dark dark:text-white mb-1">99.9%</dd>
                        <dt class="text-sm text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wide">Uptime
                        </dt>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expertise Section -->
        <section class="py-24 bg-gray-50/50 dark:bg-slate-900" id="expertise">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="order-2 lg:order-1 relative">
                        <!-- Image Grid -->
                        <div class="grid grid-cols-2 gap-4">
                            <img src="/images/feature_team.png"
                                class="rounded-2xl shadow-lg object-cover h-64 w-full translate-y-8">
                            <img src="/images/feature_server.png"
                                class="rounded-2xl shadow-lg object-cover h-64 w-full -translate-y-8">
                        </div>
                        <!-- Decor -->
                        <div
                            class="absolute -z-10 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full h-full bg-gradient-to-tr from-purple-200 to-pink-200 rounded-full blur-3xl opacity-30">
                        </div>
                    </div>
                    <div class="order-1 lg:order-2">
                        <span class="text-primary font-semibold tracking-wide uppercase text-sm">My Expertise</span>
                        <h2 class="text-3xl lg:text-5xl font-bold text-dark dark:text-white mt-2 mb-6 leading-tight">
                            Robust Payment
                            Gateways & Scalable Apps</h2>
                        <p class="text-gray-600 dark:text-gray-400 text-lg mb-8 leading-relaxed">
                            I build secure, scalable modules tailored to business needs. From complex payment
                            integrations to governmental e-services, I ensure high availability and compliance.
                        </p>

                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div
                                    class="flex-shrink-0 h-10 w-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-primary">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-bold text-dark dark:text-white">Payment Gateway Integration
                                    </h3>
                                    <p class="text-gray-500 dark:text-gray-400 mt-1">FPX, Credit Card, PCI-DSS
                                        compliance, and secure
                                        webhook handling.</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div
                                    class="flex-shrink-0 h-10 w-10 rounded-lg bg-pink-100 dark:bg-pink-900/30 flex items-center justify-center text-secondary">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-bold text-dark dark:text-white">Laravel & PHP Specialists
                                    </h3>
                                    <p class="text-gray-500 dark:text-gray-400 mt-1">Building secure, testable, and
                                        maintainable codebases
                                        for high-traffic apps.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sample Project / Featured Showcase -->
        <section class="py-24 bg-white dark:bg-slate-900 border-y border-gray-100 dark:border-gray-800 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <!-- Content Side -->
                    <div>
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300 text-xs font-bold uppercase tracking-wider mb-6">
                            Featured Case Study
                        </span>
                        <h2 class="text-3xl lg:text-5xl font-bold text-dark dark:text-white mb-6 leading-tight">
                            StockOps - Inventory & Product System
                        </h2>
                        <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                            A sophisticated multi-tenant inventory management system built to handle product cataloging,
                            category management, and SKU tracking. Optimized for high-performance data retrieval with a
                            modern Inertia.js interface.
                        </p>

                        <!-- Tech Stack Tags -->
                        <div class="flex flex-wrap gap-3 mb-10">
                            <span
                                class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 rounded font-medium text-sm">Laravel
                                11</span>
                            <span
                                class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 rounded font-medium text-sm">MySQL</span>
                            <span
                                class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 rounded font-medium text-sm">Inertia.js</span>
                            <span
                                class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 rounded font-medium text-sm">Vue 3</span>
                            <span
                                class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 rounded font-medium text-sm">Tailwind CSS</span>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="https://github.com/Anasfadz/StockOps" target="_blank"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 bg-dark dark:bg-white text-white dark:text-dark font-bold rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                                View Source Code
                            </a>
                            <a href="https://products.anasfadzrin.com" target="_blank"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 bg-white dark:bg-slate-800 text-dark dark:text-white border border-gray-200 dark:border-gray-700 font-bold rounded-lg hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                                <svg class="w-5 h-5 mr-2 text-green-500" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                                Live Demo
                            </a>
                        </div>
                    </div>

                    <!-- Visual Side -->
                    <div class="relative group">
                        <!-- Code Visual -->
                        <div
                            class="relative z-10 bg-slate-900 rounded-xl shadow-2xl p-2 transform rotate-1 transition duration-500 group-hover:rotate-0">
                            <!-- Mac Window Header -->
                            <div
                                class="flex items-center px-4 py-2 bg-slate-800 rounded-t-lg border-b border-slate-700">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                </div>
                                <div class="flex-1 text-center text-xs font-mono text-gray-500">ProductController.php
                                </div>
                            </div>
                            <!-- Code Content -->
                            <div class="p-6 overflow-hidden">
                                <pre class="font-mono text-sm leading-relaxed"><code class="language-php"><span class="text-purple-400">class</span> <span class="text-yellow-300">ProductController</span> <span class="text-purple-400">extends</span> Controller
{
    <span class="text-purple-400">public function</span> <span class="text-blue-400">index</span>(): <span class="text-yellow-300">Response</span>
    {
        <span class="text-purple-400">return</span> Inertia::<span class="text-blue-400">render</span>(<span class="text-green-300">'Products/Index'</span>, [
            <span class="text-green-300">'products'</span> => <span class="text-red-400">Product</span>::<span class="text-blue-400">with</span>(<span class="text-green-300">'category'</span>)
                -><span class="text-blue-400">latest</span>()
                -><span class="text-blue-400">paginate</span>(<span class="text-blue-400">10</span>),
            <span class="text-green-300">'filters'</span> => <span class="text-blue-400">request</span>()-><span class="text-blue-400">all</span>(<span class="text-green-300">'search'</span>)
        ]);
    }
}</code></pre>
                            </div>
                        </div>

                        <!-- Decor -->
                        <div
                            class="absolute -top-10 -right-10 w-72 h-72 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
                        </div>
                        <div
                            class="absolute -bottom-10 -left-10 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mobile App Project -->
        <section
            class="py-24 bg-gray-50/50 dark:bg-slate-900/50 border-b border-gray-100 dark:border-gray-800 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <!-- Visual Side (Left) -->
                    <div class="order-2 lg:order-1 relative group">
                        <!-- Code Visual -->
                        <div
                            class="relative z-10 bg-slate-900 rounded-xl shadow-2xl p-2 transform -rotate-1 transition duration-500 group-hover:rotate-0">
                            <!-- Window Header -->
                            <div
                                class="flex items-center px-4 py-2 bg-slate-800 rounded-t-lg border-b border-slate-700">
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                </div>
                                <div class="flex-1 text-center text-xs font-mono text-gray-500">ApiResponse.json</div>
                                <div class="text-xs font-mono text-green-500">200 OK</div>
                            </div>
                            <!-- Code Content -->
                            <div class="p-6 overflow-hidden">
                                <pre class="font-mono text-sm leading-relaxed"><code class="language-json">{
    <span class="text-green-300">"status"</span>: <span class="text-yellow-300">true</span>,
    <span class="text-green-300">"data"</span>: {
        <span class="text-green-300">"user"</span>: {
            <span class="text-green-300">"id"</span>: <span class="text-blue-400">1042</span>,
            <span class="text-green-300">"name"</span>: <span class="text-yellow-300">"Anas Fadzrin"</span>,
            <span class="text-green-300">"role"</span>: <span class="text-yellow-300">"admin"</span>,
            <span class="text-green-300">"token"</span>: <span class="text-yellow-300">"ey...7x"</span>
        },
        <span class="text-green-300">"notifications"</span>: [
            {
                <span class="text-green-300">"id"</span>: <span class="text-blue-400">1</span>,
                <span class="text-green-300">"type"</span>: <span class="text-yellow-300">"payment_received"</span>,
                <span class="text-green-300">"read"</span>: <span class="text-yellow-300">false</span>
            }
        ]
    },
    <span class="text-green-300">"meta"</span>: {
        <span class="text-green-300">"api_version"</span>: <span class="text-yellow-300">"v1.4.2"</span>
    }
}</code></pre>
                            </div>
                        </div>

                        <!-- Decor -->
                        <div
                            class="absolute -top-10 -left-10 w-72 h-72 bg-teal-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
                        </div>
                        <div
                            class="absolute -bottom-10 -right-10 w-72 h-72 bg-emerald-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
                        </div>
                    </div>

                    <!-- Content Side (Right) -->
                    <div class="order-1 lg:order-2">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-300 text-xs font-bold uppercase tracking-wider mb-6">
                            Mobile Development
                        </span>
                        <h2 class="text-3xl lg:text-5xl font-bold text-dark dark:text-white mb-6 leading-tight">
                            Mobile App & API
                        </h2>
                        <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                            A seamless mobile experience backed by a robust RESTful API.
                            Demonstrates secure token-based authentication (Sanctum), real-time data synchronization,
                            and optimized JSON response structures for low-latency performance.
                        </p>

                        <!-- Tech Stack Tags -->
                        <div class="flex flex-wrap gap-3 mb-10">
                            <span
                                class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 rounded font-medium text-sm">Flutter</span>
                            <span
                                class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 rounded font-medium text-sm">Laravel
                                Sanctum</span>
                            <span
                                class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 text-gray-600 dark:text-gray-300 rounded font-medium text-sm">REST
                                API</span>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="/apk/app-release.apk" target="_blank" download
                                class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                Download APK
                            </a>
                            <a href="https://github.com/Anasfadz/api_anas_mobile" target="_blank"
                                class="inline-flex items-center justify-center px-8 py-3 bg-white dark:bg-slate-800 text-dark dark:text-white border border-gray-200 dark:border-gray-700 font-bold rounded-lg hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                                <svg class="w-5 h-5 mr-2 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"
                                        clip-rule="evenodd" />
                                </svg>
                                GitHub Repo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Grid -->
        <section class="py-24 dark:bg-slate-900" id="projects">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <span class="text-primary font-semibold tracking-wide uppercase text-sm">Recent Work</span>
                    <h2 class="text-3xl lg:text-5xl font-bold text-dark dark:text-white mt-2">Selected Projects</h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-4 text-lg">A showcase of secure gateways, dashboards,
                        and government
                        systems.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Project Card 1 -->
                    <div
                        class="group bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm hover:shadow-xl dark:shadow-purple-900/10 transition-all duration-300 hover:-translate-y-1 overflow-hidden">
                        <div class="relative h-64 overflow-hidden">
                            <span
                                class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-dark dark:text-white z-10">FINTECH</span>
                            <span
                                class="absolute bottom-4 right-4 bg-dark/80 dark:bg-black/80 backdrop-blur-sm px-3 py-1 rounded-full text-white text-sm font-bold z-10">Secure</span>
                            <img src="/images/project_payment.png"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-dark dark:text-white mb-2">Simplepay Gateway</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4 line-clamp-2">End-to-end payment
                                module integration
                                with PCI-DSS compliance and high reliability.</p>
                            <div
                                class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                                <div class="flex space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg> PHP</span>
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg> FPX</span>
                                </div>
                                <span class="text-sm font-medium text-dark dark:text-white">Gateway</span>
                            </div>
                        </div>
                    </div>

                    <!-- Project Card 2 -->
                    <div
                        class="group bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm hover:shadow-xl dark:shadow-purple-900/10 transition-all duration-300 hover:-translate-y-1 overflow-hidden">
                        <div class="relative h-64 overflow-hidden">
                            <span
                                class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-dark dark:text-white z-10">GOV</span>
                            <span
                                class="absolute bottom-4 right-4 bg-dark/80 dark:bg-black/80 backdrop-blur-sm px-3 py-1 rounded-full text-white text-sm font-bold z-10">Scalable</span>
                            <img src="/images/project_dashboard.png"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-dark dark:text-white mb-2">Government e-Services</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4 line-clamp-2">Laravel-based web apps
                                for government
                                clients with strict accessibility standards.</p>
                            <div
                                class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                                <div class="flex space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 01-2 2v4a2 2 0 012 2h14a2 2 0 012-2v-4a2 2 0 01-2-2m-2-4h.01M17 16h.01" />
                                        </svg> Laravel</span>
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg> Secure</span>
                                </div>
                                <span class="text-sm font-medium text-dark dark:text-white">Portal</span>
                            </div>
                        </div>
                    </div>

                    <!-- Project Card 3 -->
                    <div
                        class="group bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm hover:shadow-xl dark:shadow-purple-900/10 transition-all duration-300 hover:-translate-y-1 overflow-hidden">
                        <div class="relative h-64 overflow-hidden">
                            <span
                                class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-dark dark:text-white z-10">RETAIL</span>
                            <span
                                class="absolute bottom-4 right-4 bg-dark/80 dark:bg-black/80 backdrop-blur-sm px-3 py-1 rounded-full text-white text-sm font-bold z-10">Analytics</span>
                            <img src="/images/project_dashboard.png"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-dark dark:text-white mb-2">Retail Admin Dashboard</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4 line-clamp-2">Loyalty points,
                                promotions, and user
                                management with high-performance DB queries.</p>
                            <div
                                class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                                <div class="flex space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                                        </svg> CI/CD</span>
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                        </svg> SQL</span>
                                </div>
                                <span class="text-sm font-medium text-dark dark:text-white">SaaS</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 text-center">
                    <a href="#"
                        class="inline-flex items-center font-semibold text-primary hover:text-primary-hover transition">
                        View All Projects
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- Experience Section -->
        <section class="py-24 bg-white dark:bg-slate-900" id="experience">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-primary font-semibold tracking-wide uppercase text-sm">My Journey</span>
                    <h2 class="text-3xl lg:text-5xl font-bold text-dark dark:text-white mt-2">Professional Experience
                    </h2>
                </div>
                <div class="relative border-l-2 border-purple-100 dark:border-purple-900 ml-4 md:ml-6 space-y-12">
                    <!-- Item 1 -->
                    <div class="relative pl-8 md:pl-12">
                        <span
                            class="absolute -left-2 top-0 h-4 w-4 rounded-full bg-primary ring-4 ring-purple-100 dark:ring-purple-900/50"></span>
                        <h3 class="text-xl font-bold text-dark dark:text-white">Software Developer</h3>
                        <p class="text-primary font-medium mb-2">Simplepay Gateway Sdn Bhd</p>
                        <p class="text-gray-600 dark:text-gray-400 max-w-2xl">
                            Designing and integrating end-to-end payment solutions using FPX and Credit Cards. constant
                            monitoring for PCI-DSS compliance and high-availability service uptime.
                        </p>
                    </div>
                    <!-- Item 2 -->
                    <div class="relative pl-8 md:pl-12">
                        <span
                            class="absolute -left-2 top-0 h-4 w-4 rounded-full bg-pink-400 ring-4 ring-pink-100 dark:ring-pink-900/50"></span>
                        <h3 class="text-xl font-bold text-dark dark:text-white">Freelance Software Developer</h3>
                        <p class="text-primary font-medium mb-2">Various Clients</p>
                        <p class="text-gray-600 dark:text-gray-400 max-w-2xl">
                            Delivered custom systems tailored to business needs, managing server maintenance, and
                            building complex API integrations.
                        </p>
                    </div>
                    <!-- Item 3 -->
                    <div class="relative pl-8 md:pl-12">
                        <span
                            class="absolute -left-2 top-0 h-4 w-4 rounded-full bg-purple-400 ring-4 ring-purple-100 dark:ring-purple-900/50"></span>
                        <h3 class="text-xl font-bold text-dark dark:text-white">Software Developer</h3>
                        <p class="text-primary font-medium mb-2">2EN Apps Sdn Bhd</p>
                        <p class="text-gray-600 dark:text-gray-400 max-w-2xl">
                            Developed Laravel-based web applications for government tenders, ensuring strict compliance
                            with security and accessibility standards.
                        </p>
                    </div>
                    <!-- Item 4 -->
                    <div class="relative pl-8 md:pl-12">
                        <span
                            class="absolute -left-2 top-0 h-4 w-4 rounded-full bg-pink-400 ring-4 ring-pink-100 dark:ring-pink-900/50"></span>
                        <h3 class="text-xl font-bold text-dark dark:text-white">PHP Developer</h3>
                        <p class="text-primary font-medium mb-2">Senwave Retail Solutions</p>
                        <p class="text-gray-600 dark:text-gray-400 max-w-2xl">
                            Enhanced admin dashboards and supported API integrations for mobile loyalty apps. Optimized
                            database queries for performance.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA/Banner Section -->
        <section class="py-20 relative overflow-hidden bg-dark group" id="contact">
            <div class="absolute inset-0 z-0">
                <img src="/images/feature_server.png"
                    class="w-full h-full object-cover opacity-30 group-hover:scale-105 transition-transform duration-1000">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-900/80 to-dark/90 mix-blend-multiply"></div>
            </div>

            <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-purple-200 text-sm font-semibold mb-6 animate-pulse">
                    Available for New Projects
                </span>
                <h2 class="text-4xl lg:text-6xl font-bold mb-6 tracking-tight">Ready to Scale Your Business?</h2>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto mb-10 leading-relaxed">
                    Let's collaborate to build secure payment gateways and high-performance Laravel applications that
                    drive results.
                </p>
                <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <a href="mailto:anasfadzrin@gmail.com"
                        class="px-10 py-4 bg-white text-dark font-bold rounded-full hover:bg-gray-100 transition shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                        Start a Conversation
                    </a>
                    <a href="#projects"
                        class="text-white font-semibold hover:text-primary-300 transition flex items-center">
                        View Portfolio
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-white dark:bg-slate-900 border-t border-gray-100 dark:border-gray-800 pt-20 pb-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-12 mb-12">
                    <div class="col-span-1 md:col-span-1">
                        <a href="#" class="text-2xl font-bold text-dark dark:text-white tracking-tighter block mb-6">
                            Anas<span class="text-primary">Fadzrin</span>
                        </a>
                        <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                            Professional developer crafting elegant, performant web solutions.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark dark:text-white mb-6">Quick Links</h4>
                        <ul class="space-y-3 text-gray-500 dark:text-gray-400">
                            <li><a href="#" class="hover:text-primary transition">Home</a></li>
                            <li><a href="#expertise" class="hover:text-primary transition">Expertise</a></li>
                            <li><a href="#projects" class="hover:text-primary transition">Projects</a></li>
                            <li><a href="#experience" class="hover:text-primary transition">Experience</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark dark:text-white mb-6">Services</h4>
                        <ul class="space-y-3 text-gray-500 dark:text-gray-400">
                            <li><a href="#" class="hover:text-primary transition">Payment Gateways</a></li>
                            <li><a href="#" class="hover:text-primary transition">Laravel Development</a></li>
                            <li><a href="#" class="hover:text-primary transition">API Integration</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-dark dark:text-white mb-6">Connect</h4>
                        <ul class="space-y-3 text-gray-500 dark:text-gray-400">
                            <li><a href="mailto:anasfadzrin@gmail.com"
                                    class="hover:text-primary transition">anasfadzrin@gmail.com</a></li>
                            <li>Kuala Lumpur, Malaysia</li>
                        </ul>
                    </div>
                </div>
                <div class="pt-8 border-t border-gray-100 dark:border-gray-800 text-center text-gray-400 text-sm">
                    &copy; 2026 Anas Fadzrin. All rights reserved.
                </div>
            </div>
        </footer>
    </main>

</body>

</html>