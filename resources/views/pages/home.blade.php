@extends('layouts.app')

@section('title', 'MSDS to SDS Converter — Convert Material Safety Data Sheets to GHS-Compliant SDS Format | MsdsToSds.com')
@section('meta_description', 'Instantly convert old 8-section MSDS documents to modern 16-section GHS-compliant Safety Data Sheets. Upload your MSDS and get a properly formatted SDS in minutes.')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-white to-indigo-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold mb-6">
                    🔬 GHS-Compliant Conversion
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight">
                    Convert <span class="text-blue-700">MSDS</span> to <span class="text-blue-700">SDS</span> in Minutes
                </h1>
                <p class="mt-6 text-lg text-gray-600 max-w-xl">
                    Upload your old Material Safety Data Sheet (8-section format) and get a modern, GHS-compliant Safety Data Sheet (16-section format) — automatically restructured and ready to use.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href="/register" class="inline-flex items-center justify-center px-6 py-3.5 bg-blue-700 text-white font-semibold rounded-xl hover:bg-blue-800 transition shadow-lg shadow-blue-700/25">
                        Start Converting Free →
                    </a>
                    <a href="#how-it-works" class="inline-flex items-center justify-center px-6 py-3.5 border border-gray-300 text-gray-700 font-semibold rounded-xl hover:border-blue-700 hover:text-blue-700 transition">
                        See How It Works
                    </a>
                </div>
                <p class="mt-4 text-sm text-gray-400">No credit card required • 3 free conversions</p>
            </div>
            <div class="relative">
                {{-- Upload mockup --}}
                <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 p-8">
                    <div class="text-center">
                        <div class="mx-auto w-16 h-16 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Upload Your MSDS Document</h3>
                        <p class="text-sm text-gray-500 mt-1">PDF, DOC, or DOCX up to 50MB</p>
                        <div class="mt-6 border-2 border-dashed border-gray-200 rounded-xl p-8 hover:border-blue-400 transition cursor-pointer">
                            <p class="text-sm text-gray-400">Drag & drop your file here or <span class="text-blue-700 font-medium">browse</span></p>
                        </div>
                        <div class="mt-6">
                            <div class="bg-blue-700 text-white font-semibold rounded-lg py-3 px-6 cursor-pointer hover:bg-blue-800 transition">
                                Convert to SDS →
                            </div>
                        </div>
                    </div>
                </div>
                <div class="absolute -top-4 -right-4 w-24 h-24 bg-blue-100 rounded-full opacity-40 blur-2xl"></div>
                <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-indigo-100 rounded-full opacity-40 blur-2xl"></div>
            </div>
        </div>
    </div>
</section>

{{-- Social Proof --}}
<section class="bg-white py-10 border-b border-gray-100">
    <div class="max-w-5xl mx-auto px-4 text-center">
        <p class="text-sm text-gray-400 mb-6">Trusted by safety professionals at</p>
        <div class="flex flex-wrap justify-center gap-8 items-center text-gray-300 text-lg font-semibold">
            <span>BASF</span><span>DuPont</span><span>3M</span><span>Dow Chemical</span><span>Henkel</span>
        </div>
    </div>
</section>

{{-- How It Works --}}
<section id="how-it-works" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">How It Works</h2>
            <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">Convert your MSDS to a GHS-compliant SDS in three simple steps</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['step' => '1', 'title' => 'Upload Your MSDS', 'desc' => 'Upload your existing Material Safety Data Sheet in PDF, DOC, or DOCX format. Our system accepts all common MSDS formats.', 'icon' => 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12'],
                ['step' => '2', 'title' => 'Automatic Conversion', 'desc' => 'Our AI engine extracts data from your 8-section MSDS and restructures it into the 16-section GHS-compliant SDS format.', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ['step' => '3', 'title' => 'Download Your SDS', 'desc' => 'Review the converted Safety Data Sheet, make any edits, and download it as a professional PDF ready for compliance.', 'icon' => 'M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z']
            ] as $item)
            <div class="text-center p-8 rounded-2xl bg-gray-50 hover:bg-blue-50 transition">
                <div class="w-14 h-14 bg-blue-700 text-white rounded-xl flex items-center justify-center mx-auto mb-5 text-xl font-bold">{{ $item['step'] }}</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">{{ $item['title'] }}</h3>
                <p class="text-gray-500">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Features Preview --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Why Choose MsdsToSds?</h2>
            <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">The fastest way to bring your chemical safety documentation into GHS compliance</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'GHS-Compliant Output', 'desc' => 'Every SDS follows the 16-section format required by OSHA HazCom 2012 and GHS Rev. 7.', 'icon' => '✅'],
                ['title' => 'AI-Powered Extraction', 'desc' => 'Advanced AI reads and understands your MSDS content, mapping it to the correct SDS sections.', 'icon' => '🤖'],
                ['title' => 'Batch Processing', 'desc' => 'Convert hundreds of MSDS documents at once. Perfect for large chemical inventories.', 'icon' => '📦'],
                ['title' => 'Edit Before Download', 'desc' => 'Review and edit every section of the converted SDS before generating the final PDF.', 'icon' => '✏️'],
                ['title' => 'Secure & Private', 'desc' => 'Your documents are encrypted in transit and at rest. Auto-deleted after 30 days.', 'icon' => '🔒'],
                ['title' => 'Regulatory Updates', 'desc' => 'We stay current with OSHA, EPA, and international GHS requirements so you don\'t have to.', 'icon' => '📋'],
            ] as $feature)
            <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:shadow-lg transition">
                <div class="text-3xl mb-4">{{ $feature['icon'] }}</div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $feature['title'] }}</h3>
                <p class="text-gray-500 text-sm">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- MSDS vs SDS --}}
<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">MSDS vs SDS: What Changed?</h2>
            <p class="mt-4 text-lg text-gray-500">Understanding why you need to convert your old MSDS documents</p>
        </div>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-red-50 rounded-2xl p-8 border border-red-100">
                <h3 class="text-xl font-bold text-red-700 mb-4">❌ Old MSDS Format</h3>
                <ul class="space-y-3 text-sm text-gray-700">
                    <li>• 8 sections (non-standardized)</li>
                    <li>• Inconsistent hazard descriptions</li>
                    <li>• No GHS pictograms</li>
                    <li>• No signal words</li>
                    <li>• Varied formats between manufacturers</li>
                    <li>• Non-compliant with current OSHA rules</li>
                </ul>
            </div>
            <div class="bg-green-50 rounded-2xl p-8 border border-green-100">
                <h3 class="text-xl font-bold text-green-700 mb-4">✅ New SDS Format (GHS)</h3>
                <ul class="space-y-3 text-sm text-gray-700">
                    <li>• 16 standardized sections</li>
                    <li>• Consistent hazard classification</li>
                    <li>• GHS pictograms required</li>
                    <li>• Signal words (Danger/Warning)</li>
                    <li>• Uniform format worldwide</li>
                    <li>• OSHA HazCom 2012 compliant</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 bg-blue-700">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-white">Ready to Convert Your MSDS Documents?</h2>
        <p class="mt-4 text-lg text-blue-100">Start with 3 free conversions. No credit card required.</p>
        <div class="mt-8">
            <a href="/register" class="inline-flex items-center px-8 py-4 bg-white text-blue-700 font-bold rounded-xl hover:bg-blue-50 transition shadow-lg">
                Get Started Free →
            </a>
        </div>
    </div>
</section>
@endsection
