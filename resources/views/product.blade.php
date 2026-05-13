@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#0A0F1F] text-white">

    <!-- Navbar -->
    <nav class="flex items-center justify-between px-8 lg:px-20 py-6 border-b border-gray-800">

        <a href="/dashboard"
           class="text-gray-400 hover:text-white transition">
            ← Back
        </a>

        <h1 class="text-2xl font-black">
            Wiguna Store
        </h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                class="bg-red-600 hover:bg-red-700 px-5 py-2 rounded-xl font-semibold transition">

                Logout

            </button>
        </form>

    </nav>

    <!-- Product Detail -->
    <section class="px-8 lg:px-20 py-14">

        <div class="grid lg:grid-cols-2 gap-14 items-start">

            <!-- Image -->
            <div class="bg-[#111827] border border-gray-800 rounded-[35px] p-8 shadow-2xl">

                <img
                    src="https://i.pinimg.com/736x/f8/24/72/f8247226a90cd3c0359eee5551dcc180.jpg"
                    class="w-full h-[350px] object-cover">

            </div>

            <!-- Detail -->
            <div>

                <!-- Badge -->
                <span class="bg-red-600/20 text-red-400 px-4 py-2 rounded-full text-sm font-semibold">
                    Official Collection
                </span>

                <!-- Title -->
                <h1 class="text-5xl font-black mt-6 leading-tight">

                    Barcelona Home Kit
                    2015

                </h1>

                <!-- Price -->
                <h2 class="text-5xl font-black text-red-500 mt-8">

                    Rp 999.000

                </h2>

                <!-- Desc -->
                <p class="text-gray-400 text-lg leading-relaxed mt-8">

                    Jersey ikonik FC Barcelona musim 2015 dengan desain klasik
                    biru merah yang elegan dan material premium.
                    Cocok untuk koleksi, olahraga, maupun fashion casual.

                </p>

                <!-- Options -->
                <div class="grid grid-cols-2 gap-6 mt-10">

                    <!-- Size -->
                    <div>

                        <label class="text-gray-400 mb-3 block">
                            Size
                        </label>

                        <select
                            class="w-full bg-[#111827] border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-red-500">

                            <option>S</option>
                            <option>M</option>
                            <option>L</option>
                            <option>XL</option>

                        </select>

                    </div>

                    <!-- Type -->
                    <div>

                        <label class="text-gray-400 mb-3 block">
                            Type
                        </label>

                        <select
                            class="w-full bg-[#111827] border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-red-500">

                            <option>Home</option>
                            <option>Away</option>
                            <option>Third Kit</option>

                        </select>

                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex gap-5 mt-10">

                    <a href="/payment"
                        class="flex-1 bg-red-600 hover:bg-red-700 py-5 rounded-2xl font-bold text-lg transition shadow-xl shadow-red-900/30">

                        BUY NOW

                </a>

                    <button
                        class="px-8 border border-gray-700 hover:border-red-500 hover:text-red-400 rounded-2xl font-semibold transition">

                        Add To Cart

                    </button>

                </div>

                <!-- Specs -->
                <div class="mt-14 bg-[#111827] border border-gray-800 rounded-[30px] p-8">

                    <h3 class="text-2xl font-bold mb-6">

                        Product Details

                    </h3>

                    <div class="space-y-4 text-gray-400 leading-relaxed">

                        <p>
                            • Official Barcelona Jersey 2015
                        </p>

                        <p>
                            • Premium Dry-Fit Material
                        </p>

                        <p>
                            • Comfortable For Daily Wear
                        </p>

                        <p>
                            • High Quality Printing
                        </p>

                        <p>
                            • Available Sizes S - XL
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection