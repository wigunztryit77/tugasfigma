@extends('layouts.app')

@section('content')

<div class="w-full min-h-screen bg-[#0A0F1F] text-white overflow-hidden">

    <!-- Navbar -->
    <nav class="flex items-center justify-between px-8 lg:px-20 py-6 border-b border-gray-800">

        <!-- Logo -->
        <div class="flex items-center gap-3">

            <img
                src="https://upload.wikimedia.org/wikipedia/en/4/47/FC_Barcelona_%28crest%29.svg"
                class="w-12">

            <h1 class="text-2xl font-black tracking-wide">
                Wiguna Store
            </h1>

        </div>

        <!-- Menu -->
        <div class="hidden lg:flex items-center gap-10 text-gray-300">

            <a href="/" class="hover:text-red-500 transition">
                Home
            </a>

            <a href="#" class="hover:text-red-500 transition">
                Jerseys
            </a>

            <a href="#" class="hover:text-red-500 transition">
                Collections
            </a>

            <a href="#" class="hover:text-red-500 transition">
                Contact
            </a>

        </div>

        <!-- Auth -->
        <div class="flex items-center gap-4">

            @auth

                <a href="/dashboard"
                   class="bg-red-600 hover:bg-red-700 px-5 py-2 rounded-xl font-semibold transition shadow-lg shadow-red-900/40">
                    Dashboard
                </a>

            @else

                <a href="/login"
                   class="text-gray-300 hover:text-white transition">
                    Login
                </a>

                <a href="/register"
                   class="bg-red-600 hover:bg-red-700 px-5 py-2 rounded-xl font-semibold transition shadow-lg shadow-red-900/40">
                    Register
                </a>

            @endauth

        </div>

    </nav>

    <!-- Hero -->
    <section class="px-8 lg:px-20 py-16">

        <div class="grid lg:grid-cols-2 items-center gap-16">

            <!-- Left -->
            <div>

                <span class="bg-red-600/20 text-red-400 px-4 py-2 rounded-full text-sm font-semibold">
                    Official Barcelona Jersey Store
                </span>

                <h1 class="text-5xl lg:text-7xl font-black leading-tight mt-8">

                    WEAR THE
                    <span class="text-red-500">
                        PRIDE
                    </span>

                    OF BARCELONA

                </h1>

                <p class="text-gray-400 text-lg mt-8 leading-relaxed max-w-xl">

                    Premium jersey collection for true Barça fans.
                    Modern style, authentic quality, and legendary passion.

                </p>

                <!-- Buttons -->
                <div class="flex gap-5 mt-10">

                    <button
                        class="bg-red-600 hover:bg-red-700 px-8 py-4 rounded-2xl font-semibold transition shadow-xl shadow-red-900/40">

                        Shop Now

                    </button>

                    <button
                        class="border border-gray-700 hover:border-red-500 hover:text-red-400 px-8 py-4 rounded-2xl font-semibold transition">

                        Explore

                    </button>

                </div>

                <!-- Stats -->
                <div class="flex flex-wrap gap-12 mt-16">

                    <div>
                        <h2 class="text-4xl font-black text-red-500">
                            500+
                        </h2>

                        <p class="text-gray-400 mt-2">
                            Jersey Sold
                        </p>
                    </div>

                    <div>
                        <h2 class="text-4xl font-black text-red-500">
                            4.9
                        </h2>

                        <p class="text-gray-400 mt-2">
                            Customer Rating
                        </p>
                    </div>

                    <div>
                        <h2 class="text-4xl font-black text-red-500">
                            24/7
                        </h2>

                        <p class="text-gray-400 mt-2">
                            Support
                        </p>
                    </div>

                </div>

            </div>

            <!-- Right -->
            <div class="relative">

                <!-- Glow -->
                <div class="absolute w-96 h-96 bg-red-600/20 blur-3xl rounded-full top-10 left-10"></div>

                <!-- Product Card -->
                <div class="relative z-10 bg-gradient-to-br from-[#111827] to-[#1F2937] rounded-[40px] p-8 border border-gray-800 shadow-2xl">

                    <img
                        src="https://images.unsplash.com/photo-1517466787929-bc90951d0974?q=80&w=1200&auto=format&fit=crop"
                        class="rounded-3xl w-full h-[500px] object-cover">

                    <div class="mt-8">

                        <div class="flex items-center justify-between">

                            <div>

                                <h2 class="text-3xl font-bold">
                                    Barcelona Home Kit
                                </h2>

                                <p class="text-gray-400 mt-2">
                                    Season 2025/2026
                                </p>

                            </div>

                            <div class="text-right">

                                <h3 class="text-3xl font-black text-red-500">
                                    $89
                                </h3>

                                <p class="text-gray-500 text-sm">
                                    Official Jersey
                                </p>

                            </div>

                        </div>

                        <button
                            class="w-full mt-8 bg-red-600 hover:bg-red-700 py-4 rounded-2xl font-bold text-lg transition shadow-xl shadow-red-900/30">

                            BUY NOW

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection