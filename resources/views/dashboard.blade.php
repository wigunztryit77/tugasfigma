@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#0A0F1F] text-white">

    <!-- Navbar -->
    <nav class="flex items-center justify-between px-8 lg:px-20 py-6 border-b border-gray-800">

        <div class="flex items-center gap-3">

            <img
                src="https://upload.wikimedia.org/wikipedia/en/4/47/FC_Barcelona_%28crest%29.svg"
                class="w-10">

            <h1 class="text-2xl font-black">
                Wiguna Store
            </h1>

        </div>

        <div class="flex items-center gap-5">

            <span class="text-gray-400">
                Hi, {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 px-5 py-2 rounded-xl font-semibold transition">

                    Logout

                </button>

            </form>

        </div>

    </nav>

    <!-- Header -->
    <section class="px-8 lg:px-20 py-14">

        <h1 class="text-5xl font-black">
            Barcelona Jerseys
        </h1>

        <p class="text-gray-400 mt-4 text-lg">
            Choose your favorite jersey collection.
        </p>

    </section>

    <!-- Products -->
    <section class="px-8 lg:px-20 pb-20">

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            <!-- Product 1 -->
            <div class="bg-[#111827] border border-gray-800 rounded-[30px] overflow-hidden shadow-2xl">

                <img
                    src="https://i.pinimg.com/736x/f8/24/72/f8247226a90cd3c0359eee5551dcc180.jpg"
                    class="w-full h-[350px] object-cover">

                <div class="p-6">

                    <h2 class="text-2xl font-bold">
                        Barcelona Home Kit
                    </h2>

                    <p class="text-gray-400 mt-2">
                        Season 2025/2026
                    </p>

                    <div class="flex items-center justify-between mt-6">

                        <h3 class="text-3xl font-black text-red-500">
                            $89
                        </h3>

                        <a href="/product"
                           class="bg-red-600 hover:bg-red-700 px-5 py-3 rounded-xl font-semibold transition inline-block">

                            Buy Now

                        </a>

                    </div>

                </div>

            </div>

            <!-- Product 2 -->
            <div class="bg-[#111827] border border-gray-800 rounded-[30px] overflow-hidden shadow-2xl">

                <img
                    src="https://i.pinimg.com/736x/29/ec/42/29ec42764d2adbbda7ffd2aa7ebce0b5.jpg"
                    class="w-full h-[350px] object-cover">

                <div class="p-6">

                    <h2 class="text-2xl font-bold">
                        Barcelona Away Kit
                    </h2>

                    <p class="text-gray-400 mt-2">
                        Premium Edition
                    </p>

                    <div class="flex items-center justify-between mt-6">

                        <h3 class="text-3xl font-black text-red-500">
                            $95
                        </h3>

                        <a href="/product"
                           class="bg-red-600 hover:bg-red-700 px-5 py-3 rounded-xl font-semibold transition inline-block">

                            Buy Now

                        </a>

                    </div>

                </div>

            </div>

            <!-- Product 3 -->
            <div class="bg-[#111827] border border-gray-800 rounded-[30px] overflow-hidden shadow-2xl">

                <img
                    src="https://i.pinimg.com/736x/6d/f6/a6/6df6a6b4d58e8087615d0fa2174469cd.jpg"
                    class="w-full h-[350px] object-cover">

                <div class="p-6">

                    <h2 class="text-2xl font-bold">
                        Barcelona Third Kit
                    </h2>

                    <p class="text-gray-400 mt-2">
                        Limited Collection
                    </p>

                    <div class="flex items-center justify-between mt-6">

                        <h3 class="text-3xl font-black text-red-500">
                            $99
                        </h3>

                        <a href="/product"
                           class="bg-red-600 hover:bg-red-700 px-5 py-3 rounded-xl font-semibold transition inline-block">

                            Buy Now

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection