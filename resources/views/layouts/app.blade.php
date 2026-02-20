<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MSDS to SDS Converter — Convert Material Safety Data Sheets to GHS Format | MsdsToSds.com')</title>
    <meta name="description" content="@yield('meta_description', 'Convert old MSDS documents to modern GHS-compliant SDS format instantly. Upload your Material Safety Data Sheet and get a 16-section Safety Data Sheet in minutes.')">
    <meta name="keywords" content="MSDS to SDS converter, material safety data sheet, safety data sheet, GHS compliant, SDS conversion, MSDS converter, chemical safety">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'MSDS to SDS Converter | MsdsToSds.com')">
    <meta property="og:description" content="@yield('meta_description', 'Convert MSDS to SDS format instantly.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-white text-gray-900 antialiased">
    {{-- Sticky Header --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-gray-100" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-2 font-bold text-xl text-blue-700">
                    <svg class="w-8 h-8" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="32" height="32" rx="8" fill="#1d4ed8"/>
                        <path d="M8 10h6v2H8zM8 14h8v2H8zM8 18h5v2H8zM18 10l6 6-6 6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    </svg>
                    MsdsToSds
                </a>
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                    <a href="/#how-it-works" class="hover:text-blue-700 transition">How It Works</a>
                    <a href="/features" class="hover:text-blue-700 transition">Features</a>
                    <a href="/pricing" class="hover:text-blue-700 transition">Pricing</a>
                    <a href="/blog" class="hover:text-blue-700 transition">Blog</a>
                </nav>
                <div class="hidden md:flex items-center gap-4">
                    <a href="/login" class="text-sm font-medium text-gray-600 hover:text-blue-700 transition">Log In</a>
                    <a href="/register" class="inline-flex items-center px-4 py-2 bg-blue-700 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 transition">Get Started Free</a>
                </div>
                <button @click="open = !open" class="md:hidden p-2 text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
        <div x-show="open" x-transition @click.away="open = false" class="md:hidden border-t border-gray-100 bg-white px-4 py-4 space-y-3">
            <a href="/#how-it-works" class="block text-gray-600 hover:text-blue-700">How It Works</a>
            <a href="/features" class="block text-gray-600 hover:text-blue-700">Features</a>
            <a href="/pricing" class="block text-gray-600 hover:text-blue-700">Pricing</a>
            <a href="/blog" class="block text-gray-600 hover:text-blue-700">Blog</a>
            <a href="/login" class="block text-gray-600 hover:text-blue-700">Log In</a>
            <a href="/register" class="block text-white bg-blue-700 text-center rounded-lg py-2 font-semibold">Get Started Free</a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-50 border-t border-gray-100 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <h4 class="font-semibold text-gray-900 mb-4">Product</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="/features" class="hover:text-blue-700">Features</a></li>
                        <li><a href="/pricing" class="hover:text-blue-700">Pricing</a></li>
                        <li><a href="/#how-it-works" class="hover:text-blue-700">How It Works</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-4">Resources</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="/blog" class="hover:text-blue-700">Blog</a></li>
                        <li><a href="/msds-vs-sds" class="hover:text-blue-700">MSDS vs SDS</a></li>
                        <li><a href="/ghs-compliance" class="hover:text-blue-700">GHS Compliance</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-4">Company</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="/about" class="hover:text-blue-700">About</a></li>
                        <li><a href="/contact" class="hover:text-blue-700">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm text-gray-500">
                        <li><a href="/privacy" class="hover:text-blue-700">Privacy Policy</a></li>
                        <li><a href="/terms" class="hover:text-blue-700">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 pt-8 border-t border-gray-200 text-center text-sm text-gray-400">
                &copy; {{ date('Y') }} MsdsToSds.com — All rights reserved.
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
