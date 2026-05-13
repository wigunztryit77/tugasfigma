@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#0A0F1F] text-white">

    <!-- Navbar -->
    <nav class="flex items-center justify-between px-8 lg:px-20 py-6 border-b border-gray-800">

        <a href="/product"
           class="text-gray-400 hover:text-white transition">
            ← Back
        </a>

        <h1 class="text-2xl font-black">
            Payment
        </h1>

        <div></div>

    </nav>

    <!-- Payment -->
    <section class="px-8 lg:px-20 py-16">

        <div class="grid lg:grid-cols-2 gap-12">

            <!-- Left -->
            <div class="bg-[#111827] border border-gray-800 rounded-[35px] p-10">

                <h2 class="text-3xl font-black mb-8">
                    Payment Details
                </h2>

                <div class="space-y-6">

                    <div>
                        <label class="text-gray-400 block mb-3">
                            Full Name
                        </label>

                        <input
                            type="text"
                            placeholder="Enter your name"
                            class="w-full bg-[#0A0F1F] border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-red-500">
                    </div>

                    <div>
                        <label class="text-gray-400 block mb-3">
                            Address
                        </label>

                        <textarea
                            placeholder="Your address"
                            class="w-full bg-[#0A0F1F] border border-gray-700 rounded-2xl px-5 py-4 h-32 focus:outline-none focus:border-red-500"></textarea>
                    </div>

                    <div>
                        <label class="text-gray-400 block mb-3">
                            Payment Method
                        </label>

                        <select
                            class="w-full bg-[#0A0F1F] border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-red-500">

                            <option>Bank Transfer</option>
                            <option>E-Wallet</option>
                            <option>Credit Card</option>

                        </select>
                    </div>

                </div>

            </div>

            <!-- Right -->
            <div class="bg-[#111827] border border-gray-800 rounded-[35px] p-10 h-fit">

                <h2 class="text-3xl font-black mb-8">
                    Order Summary
                </h2>

                <div class="flex items-center gap-5">

                    <img
                        src="https://i.pinimg.com/736x/f8/24/72/f8247226a90cd3c0359eee5551dcc180.jpg"
                        class="w-28 h-28 rounded-2xl object-cover">

                    <div>

                        <h3 class="text-2xl font-bold">
                            Barcelona Home Kit
                        </h3>

                        <p class="text-gray-400 mt-2">
                            Size L
                        </p>

                    </div>

                </div>

                <div class="border-t border-gray-800 mt-10 pt-8 space-y-4">

                    <div class="flex justify-between text-gray-400">

                        <span>Subtotal</span>
                        <span>Rp 999.000</span>

                    </div>

                    <div class="flex justify-between text-gray-400">

                        <span>Shipping</span>
                        <span>Rp 20.000</span>

                    </div>

                    <div class="flex justify-between text-2xl font-black mt-6">

                        <span>Total</span>
                        <span class="text-red-500">
                            Rp 1.019.000
                        </span>

                    </div>

                </div>

                <a href="/success"
                   class="w-full mt-10 bg-red-600 hover:bg-red-700 py-5 rounded-2xl font-bold text-lg transition shadow-xl shadow-red-900/30 text-center block">

                    PAY NOW

                </a>

            </div>

        </div>

    </section>

</div>

@endsection