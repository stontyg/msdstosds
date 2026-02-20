@extends('layouts.app')

@section('title', 'Sign Up — Start Converting MSDS to SDS | MsdsToSds.com')
@section('meta_description', 'Create your free MsdsToSds account and start converting Material Safety Data Sheets to GHS-compliant SDS format.')

@section('content')
<section class="py-20 bg-gray-50 min-h-[70vh] flex items-center">
    <div class="max-w-md mx-auto w-full px-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <h1 class="text-2xl font-bold text-gray-900 text-center mb-2">Create Your Account</h1>
            <p class="text-sm text-gray-500 text-center mb-8">Start converting MSDS to SDS for free</p>

            @livewire('register-form')

            <p class="mt-6 text-center text-sm text-gray-500">Already have an account? <a href="/login" class="text-blue-700 font-medium hover:underline">Log in</a></p>
        </div>
    </div>
</section>
@endsection
