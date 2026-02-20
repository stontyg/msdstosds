@extends('layouts.app')
@section('title', $title . ' | MsdsToSds.com')
@section('content')
<section class="py-20">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-8">{{ $heading }}</h1>
        <div class="prose prose-lg max-w-none text-gray-600">
            <p>{{ $content }}</p>
        </div>
    </div>
</section>
@endsection
