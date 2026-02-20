@extends('layouts.app')

@section('title', $post->title . ' | MsdsToSds.com Blog')
@section('meta_description', $post->excerpt)

@section('content')
<article class="py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <a href="/blog" class="text-sm text-blue-700 hover:underline">← Back to Blog</a>
        </div>
        <time class="text-sm text-gray-400">{{ $post->published_at?->format('F d, Y') }}</time>
        <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight">{{ $post->title }}</h1>
        <div class="mt-10 prose prose-lg prose-blue max-w-none">
            {!! $post->content !!}
        </div>
    </div>
</article>

<section class="py-16 bg-blue-50">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold text-gray-900">Ready to Convert Your MSDS Documents?</h2>
        <p class="mt-3 text-gray-500">Start with 3 free conversions. No credit card required.</p>
        <a href="/register" class="mt-6 inline-flex items-center px-6 py-3 bg-blue-700 text-white font-semibold rounded-xl hover:bg-blue-800 transition">Get Started Free →</a>
    </div>
</section>
@endsection
