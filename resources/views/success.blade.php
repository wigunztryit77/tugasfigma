@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#0A0F1F] flex items-center justify-center px-6">

    <div class="bg-[#111827] border border-gray-800 rounded-[40px] p-14 text-center max-w-xl w-full">

        <div class="w-28 h-28 bg-green-500/20 rounded-full flex items-center justify-center mx-auto">

            <span class="text-5xl">
                ✓
            </span>

        </div>

        <h1 class="text-5xl font-black text-white mt-10">

            Payment Success

        </h1>

        <p class="text-gray-400 text-lg leading-relaxed mt-6">

            Thank you for your purchase.
            Your Barcelona jersey will be processed soon.

        </p>

        <a href="/dashboard"
           class="inline-block mt-10 bg-red-600 hover:bg-red-700 px-10 py-5 rounded-2xl font-bold text-lg transition shadow-xl shadow-red-900/30 text-white">

            Back To Store

        </a>

    </div>

</div>

@endsection