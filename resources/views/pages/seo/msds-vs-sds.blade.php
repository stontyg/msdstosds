@extends('layouts.app')
@section('title', 'MSDS vs SDS — What\'s the Difference? Complete Guide | MsdsToSds.com')
@section('meta_description', 'Learn the key differences between MSDS and SDS formats. Understand why OSHA requires GHS-compliant Safety Data Sheets and how to convert your old MSDS documents.')

@section('content')
<article class="py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight">MSDS vs SDS: What's the Difference and Why It Matters</h1>
        <p class="mt-6 text-lg text-gray-500">The transition from Material Safety Data Sheets (MSDS) to Safety Data Sheets (SDS) is one of the most significant changes in chemical safety documentation. Here's everything you need to know.</p>

        <div class="mt-10 prose prose-lg prose-blue max-w-none">
            <h2>What is an MSDS?</h2>
            <p>A Material Safety Data Sheet (MSDS) was the standard format for communicating chemical hazard information in the workplace. The MSDS typically contained 8 sections covering chemical identity, hazardous ingredients, physical data, fire and explosion data, health hazard data, reactivity data, spill procedures, and special precautions.</p>
            <p>However, MSDS formats varied widely between manufacturers and countries, making it difficult for workers to quickly find critical safety information.</p>

            <h2>What is an SDS?</h2>
            <p>A Safety Data Sheet (SDS) is the modern, standardized replacement for the MSDS. Under the Globally Harmonized System (GHS) of Classification and Labeling of Chemicals, all SDS documents must follow a strict 16-section format:</p>
            <ol>
                <li>Identification</li>
                <li>Hazard(s) Identification</li>
                <li>Composition/Information on Ingredients</li>
                <li>First-Aid Measures</li>
                <li>Fire-Fighting Measures</li>
                <li>Accidental Release Measures</li>
                <li>Handling and Storage</li>
                <li>Exposure Controls/Personal Protection</li>
                <li>Physical and Chemical Properties</li>
                <li>Stability and Reactivity</li>
                <li>Toxicological Information</li>
                <li>Ecological Information</li>
                <li>Disposal Considerations</li>
                <li>Transport Information</li>
                <li>Regulatory Information</li>
                <li>Other Information</li>
            </ol>

            <h2>Key Differences</h2>
            <p>The SDS format offers several improvements over the old MSDS:</p>
            <ul>
                <li><strong>Standardized format:</strong> All 16 sections must appear in the same order, every time</li>
                <li><strong>GHS pictograms:</strong> Visual hazard symbols that are recognized worldwide</li>
                <li><strong>Signal words:</strong> "Danger" or "Warning" clearly indicate hazard severity</li>
                <li><strong>Precautionary statements:</strong> Standardized phrases for prevention, response, storage, and disposal</li>
                <li><strong>Global consistency:</strong> The same format is used worldwide, reducing confusion</li>
            </ul>

            <h2>OSHA Requirements</h2>
            <p>OSHA's Hazard Communication Standard (HazCom 2012) requires all chemical manufacturers, importers, and distributors to provide SDS documents in the GHS 16-section format. If you're still using old MSDS documents, you may be out of compliance.</p>

            <h2>How to Convert MSDS to SDS</h2>
            <p>Converting your legacy MSDS documents to the modern SDS format can be time-consuming if done manually. MsdsToSds.com automates this process — simply upload your MSDS document and our AI-powered engine restructures it into a compliant 16-section SDS.</p>
        </div>

        <div class="mt-12 bg-blue-50 rounded-2xl p-8 text-center">
            <h3 class="text-xl font-bold text-gray-900">Need to Convert Your MSDS Documents?</h3>
            <p class="mt-2 text-gray-500">Start with 3 free conversions. No credit card required.</p>
            <a href="/register" class="mt-4 inline-flex items-center px-6 py-3 bg-blue-700 text-white font-semibold rounded-xl hover:bg-blue-800 transition">Convert Now →</a>
        </div>
    </div>
</article>
@endsection
