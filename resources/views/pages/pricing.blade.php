@extends('layouts.app')

@section('title', 'Pricing — MSDS to SDS Converter Plans | MsdsToSds.com')
@section('meta_description', 'Simple pricing for MSDS to SDS conversion. Start free with 3 conversions. Pro and Enterprise plans for bulk processing.')

@section('content')
<section class="py-20 bg-gradient-to-b from-blue-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900">Simple, Transparent <span class="text-blue-700">Pricing</span></h1>
            <p class="mt-6 text-lg text-gray-500 max-w-2xl mx-auto">Start free. Upgrade when you need more conversions or advanced features.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            {{-- Free --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-8 flex flex-col">
                <h3 class="text-lg font-semibold text-gray-900">Starter</h3>
                <div class="mt-4 flex items-baseline gap-1">
                    <span class="text-4xl font-extrabold text-gray-900">$0</span>
                    <span class="text-gray-500">/month</span>
                </div>
                <p class="mt-4 text-sm text-gray-500">Perfect for trying out the converter.</p>
                <ul class="mt-8 space-y-3 text-sm text-gray-600 flex-1">
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> 3 conversions/month</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> PDF download</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> Basic editor</li>
                    <li class="flex items-center gap-2"><span class="text-gray-300">✗</span> Batch upload</li>
                    <li class="flex items-center gap-2"><span class="text-gray-300">✗</span> API access</li>
                </ul>
                <a href="/register" class="mt-8 block text-center py-3 border border-gray-300 rounded-xl font-semibold text-gray-700 hover:border-blue-700 hover:text-blue-700 transition">Get Started</a>
            </div>

            {{-- Pro --}}
            <div class="bg-white rounded-2xl border-2 border-blue-700 p-8 flex flex-col relative shadow-xl">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-blue-700 text-white text-xs font-bold px-4 py-1 rounded-full">Most Popular</div>
                <h3 class="text-lg font-semibold text-gray-900">Professional</h3>
                <div class="mt-4 flex items-baseline gap-1">
                    <span class="text-4xl font-extrabold text-gray-900">$49</span>
                    <span class="text-gray-500">/month</span>
                </div>
                <p class="mt-4 text-sm text-gray-500">For safety teams and consultants.</p>
                <ul class="mt-8 space-y-3 text-sm text-gray-600 flex-1">
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> 100 conversions/month</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> PDF + DOCX download</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> Full section editor</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> Batch upload (50 files)</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> Company branding</li>
                    <li class="flex items-center gap-2"><span class="text-gray-300">✗</span> API access</li>
                </ul>
                <a href="/register" class="mt-8 block text-center py-3 bg-blue-700 text-white rounded-xl font-semibold hover:bg-blue-800 transition">Start Free Trial</a>
            </div>

            {{-- Enterprise --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-8 flex flex-col">
                <h3 class="text-lg font-semibold text-gray-900">Enterprise</h3>
                <div class="mt-4 flex items-baseline gap-1">
                    <span class="text-4xl font-extrabold text-gray-900">$199</span>
                    <span class="text-gray-500">/month</span>
                </div>
                <p class="mt-4 text-sm text-gray-500">For large organizations and EHS departments.</p>
                <ul class="mt-8 space-y-3 text-sm text-gray-600 flex-1">
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> Unlimited conversions</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> All download formats</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> Full section editor</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> Batch upload (500 files)</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> Company branding</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> REST API access</li>
                    <li class="flex items-center gap-2"><span class="text-green-500">✓</span> Priority support</li>
                </ul>
                <a href="/register" class="mt-8 block text-center py-3 border border-gray-300 rounded-xl font-semibold text-gray-700 hover:border-blue-700 hover:text-blue-700 transition">Contact Sales</a>
            </div>
        </div>

        {{-- FAQ --}}
        <div class="max-w-3xl mx-auto mt-20">
            <h2 class="text-2xl font-bold text-gray-900 text-center mb-10">Frequently Asked Questions</h2>
            <div class="space-y-6">
                @foreach([
                    ['q' => 'What file formats do you accept?', 'a' => 'We accept PDF, DOC, and DOCX files. Our OCR technology can also handle scanned PDFs.'],
                    ['q' => 'Is the converted SDS legally compliant?', 'a' => 'Yes. All converted documents follow the GHS 16-section format as required by OSHA HazCom 2012. However, we recommend having a qualified safety professional review the output.'],
                    ['q' => 'Can I cancel my subscription anytime?', 'a' => 'Absolutely. Cancel anytime with no penalties. Your account will remain active until the end of the billing period.'],
                    ['q' => 'Do you store my documents?', 'a' => 'Documents are encrypted and automatically deleted after 30 days. You can also manually delete them at any time from your dashboard.'],
                ] as $faq)
                <div class="bg-gray-50 rounded-xl p-6">
                    <h3 class="font-semibold text-gray-900">{{ $faq['q'] }}</h3>
                    <p class="mt-2 text-sm text-gray-500">{{ $faq['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
