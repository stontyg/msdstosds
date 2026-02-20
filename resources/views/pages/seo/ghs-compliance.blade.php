@extends('layouts.app')
@section('title', 'GHS Compliance Guide — Safety Data Sheet Requirements | MsdsToSds.com')
@section('meta_description', 'Complete guide to GHS compliance for Safety Data Sheets. Learn about the 16-section SDS format, OSHA HazCom requirements, and how to ensure your chemical documentation is compliant.')

@section('content')
<article class="py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight">GHS Compliance Guide for Safety Data Sheets</h1>
        <p class="mt-6 text-lg text-gray-500">Everything you need to know about making your Safety Data Sheets compliant with the Globally Harmonized System of Classification and Labeling of Chemicals.</p>

        <div class="mt-10 prose prose-lg prose-blue max-w-none">
            <h2>What is GHS?</h2>
            <p>The Globally Harmonized System (GHS) is an internationally agreed-upon system for classifying chemicals and communicating hazard information. Developed by the United Nations, GHS creates a unified approach to chemical safety that works across borders.</p>

            <h2>Why GHS Compliance Matters</h2>
            <p>In the United States, OSHA adopted GHS through the revised Hazard Communication Standard (HazCom 2012). This means all employers who use hazardous chemicals must ensure their Safety Data Sheets comply with the GHS 16-section format. Non-compliance can result in OSHA citations and fines up to $15,625 per violation.</p>

            <h2>The 16-Section SDS Format</h2>
            <p>GHS requires all Safety Data Sheets to contain exactly 16 sections in a specific order. This standardization ensures that emergency responders, workers, and safety professionals can quickly find the information they need.</p>

            <h2>Common Compliance Issues</h2>
            <ul>
                <li>Using the old 8-section MSDS format instead of the 16-section SDS</li>
                <li>Missing or incorrect GHS pictograms</li>
                <li>Absent signal words (Danger/Warning)</li>
                <li>Incomplete precautionary statements</li>
                <li>Outdated chemical classification data</li>
                <li>Missing sections 12-15 (ecological, disposal, transport, regulatory)</li>
            </ul>

            <h2>How MsdsToSds Helps</h2>
            <p>Our automated conversion tool takes your old MSDS documents and restructures them into the GHS-compliant 16-section format, complete with proper hazard classifications, pictograms, and signal words. This saves hours of manual work and reduces the risk of compliance errors.</p>
        </div>

        <div class="mt-12 bg-blue-50 rounded-2xl p-8 text-center">
            <h3 class="text-xl font-bold text-gray-900">Make Your Documents GHS-Compliant</h3>
            <p class="mt-2 text-gray-500">Upload your MSDS and get a compliant SDS in minutes.</p>
            <a href="/register" class="mt-4 inline-flex items-center px-6 py-3 bg-blue-700 text-white font-semibold rounded-xl hover:bg-blue-800 transition">Start Converting →</a>
        </div>
    </div>
</article>
@endsection
