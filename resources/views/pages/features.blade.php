@extends('layouts.app')

@section('title', 'Features — MSDS to SDS Conversion Tool | MsdsToSds.com')
@section('meta_description', 'Explore all features of MsdsToSds: AI-powered extraction, batch processing, GHS compliance, editable templates, and more.')

@section('content')
<section class="py-20 bg-gradient-to-b from-blue-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900">Powerful Features for <span class="text-blue-700">Safety Professionals</span></h1>
            <p class="mt-6 text-lg text-gray-500 max-w-2xl mx-auto">Everything you need to convert, manage, and maintain GHS-compliant Safety Data Sheets.</p>
        </div>

        <div class="space-y-20">
            @foreach([
                ['title' => 'AI-Powered Document Extraction', 'desc' => 'Our AI reads your MSDS documents — even scanned PDFs — and extracts chemical names, hazard data, first aid measures, handling procedures, and more. It maps each piece of information to the correct SDS section automatically.', 'features' => ['OCR for scanned documents', 'Supports PDF, DOC, DOCX', 'Handles multiple languages', 'Identifies chemical names & CAS numbers']],
                ['title' => 'GHS-Compliant 16-Section Output', 'desc' => 'Every converted SDS follows the globally harmonized 16-section format required by OSHA HazCom 2012, EU REACH, and international standards. Sections include identification, hazard classification, composition, first aid, firefighting, and more.', 'features' => ['All 16 GHS sections populated', 'Proper signal words & pictograms', 'Precautionary statements auto-generated', 'OSHA, EPA, and EU compliant']],
                ['title' => 'Batch Processing & Bulk Upload', 'desc' => 'Need to convert your entire chemical inventory? Upload hundreds of MSDS documents at once and let our system process them in parallel. Perfect for EHS managers handling large compliance projects.', 'features' => ['Upload up to 500 files at once', 'Parallel processing', 'Progress tracking dashboard', 'Bulk download as ZIP']],
                ['title' => 'Edit & Review Before Download', 'desc' => 'Every auto-generated SDS is fully editable. Review each section, add missing information, update contact details, and customize the output before generating the final compliant PDF.', 'features' => ['Section-by-section editor', 'Company branding options', 'Revision history tracking', 'Template management']],
                ['title' => 'Secure Document Handling', 'desc' => 'Chemical safety data is sensitive. All uploads are encrypted with AES-256, transmitted over TLS, and automatically purged after 30 days. SOC 2 compliance in progress.', 'features' => ['AES-256 encryption at rest', 'TLS 1.3 in transit', 'Auto-deletion after 30 days', 'Role-based access control']],
            ] as $i => $section)
            <div class="grid lg:grid-cols-2 gap-12 items-center {{ $i % 2 ? 'lg:flex-row-reverse' : '' }}">
                <div class="{{ $i % 2 ? 'lg:order-2' : '' }}">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">{{ $section['title'] }}</h2>
                    <p class="text-gray-500 mb-6">{{ $section['desc'] }}</p>
                    <ul class="space-y-3">
                        @foreach($section['features'] as $f)
                        <li class="flex items-center gap-3 text-sm text-gray-700">
                            <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $f }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-gray-50 rounded-2xl h-64 flex items-center justify-center text-gray-300 text-6xl {{ $i % 2 ? 'lg:order-1' : '' }}">
                    {{ ['📄', '🏗️', '📦', '✏️', '🔒'][$i] }}
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-20">
            <a href="/register" class="inline-flex items-center px-8 py-4 bg-blue-700 text-white font-bold rounded-xl hover:bg-blue-800 transition shadow-lg shadow-blue-700/25">
                Start Converting Free →
            </a>
        </div>
    </div>
</section>
@endsection
