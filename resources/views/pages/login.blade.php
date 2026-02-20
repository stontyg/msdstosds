@extends('layouts.app')

@section('title', 'Log In — MsdsToSds.com')
@section('meta_description', 'Log in to your MsdsToSds account to convert MSDS documents to SDS format.')

@section('content')
<section class="py-20 bg-gray-50 min-h-[70vh] flex items-center">
    <div class="max-w-md mx-auto w-full px-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <h1 class="text-2xl font-bold text-gray-900 text-center mb-2">Welcome Back</h1>
            <p class="text-sm text-gray-500 text-center mb-8">Log in to your MsdsToSds account</p>

            <form method="POST" action="/login">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm" placeholder="you@company.com">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" id="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm" placeholder="••••••••">
                    </div>
                    <button type="submit" class="w-full py-3 bg-blue-700 text-white font-semibold rounded-xl hover:bg-blue-800 transition">Log In</button>
                </div>
            </form>

            <p class="mt-6 text-center text-sm text-gray-500">Don't have an account? <a href="/register" class="text-blue-700 font-medium hover:underline">Sign up</a></p>
        </div>
    </div>
</section>
@endsection
