@extends('layouts.app')

@section('title', 'Blog — MSDS & SDS Compliance Resources | MsdsToSds.com')
@section('meta_description', 'Expert articles on MSDS to SDS conversion, GHS compliance, chemical safety regulations, and safety data sheet best practices.')

@section('content')
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900">Safety Data Sheet <span class="text-blue-700">Resources</span></h1>
            <p class="mt-6 text-lg text-gray-500 max-w-2xl mx-auto">Expert guides on MSDS to SDS conversion, GHS compliance, and chemical safety best practices.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts ?? [] as $post)
            <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-lg transition group">
                <div class="h-48 bg-gradient-to-br from-blue-50 to-indigo-50 flex items-center justify-center text-4xl">📄</div>
                <div class="p-6">
                    <time class="text-xs text-gray-400">{{ $post->published_at?->format('M d, Y') ?? 'Draft' }}</time>
                    <h2 class="mt-2 text-lg font-semibold text-gray-900 group-hover:text-blue-700 transition">
                        <a href="/blog/{{ $post->slug }}">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-gray-500 line-clamp-3">{{ $post->excerpt }}</p>
                    <a href="/blog/{{ $post->slug }}" class="mt-4 inline-flex items-center text-sm text-blue-700 font-medium hover:underline">Read More →</a>
                </div>
            </article>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-400 text-lg">Blog posts coming soon! Check back for expert guides on MSDS to SDS conversion.</p>
            </div>
            @endforelse
        </div>

        @if(isset($posts) && $posts->hasPages())
        <div class="mt-12">{{ $posts->links() }}</div>
        @endif
    </div>
</section>
@endsection
