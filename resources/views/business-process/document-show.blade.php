@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Turtle Diagram - ' . $businessProcess->name)
@section('body_class', 'business-process-document-body')

@section('content')
<div class="min-h-screen bg-gray-100">
    @include('partials.navbar', ['pageTitle' => 'TURTLE DIAGRAM'])

    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('proses.bisnis') }}" class="hover:text-blue-600">Proses Bisnis</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">{{ $businessProcess->name }}</li>
            </ol>
        </nav>

        {{-- Back Button --}}
        <div class="mb-6">
            <a href="{{ route('business-process.flowchart', ['level' => $businessProcess->level, 'parent_id' => $businessProcess->parent_id]) }}" 
               class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Flowchart
            </a>
        </div>

        {{-- Document Details Card --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            {{-- Header Section --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-8 py-6 text-white">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold mb-2">Turtle Diagram</h1>
                        <p class="text-blue-100 text-lg">{{ $processDocument->process_name }}</p>
                        <div class="mt-3 flex items-center space-x-4 text-sm">
                            <span class="inline-flex items-center bg-blue-500 bg-opacity-50 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                Proses: {{ $businessProcess->name }}
                            </span>
                            <span class="inline-flex items-center bg-blue-500 bg-opacity-50 px-3 py-1 rounded-full">
                                Level {{ $businessProcess->level }}
                            </span>
                        </div>
                    </div>
                    @if($user->isAdmin())
                    <div class="flex space-x-3">
                        <a href="{{ route('business-process.document.edit', $businessProcess) }}" 
                           class="px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg transition-colors">
                            Edit Dokumen
                        </a>
                        @if($processDocument->pdf_path)
                        <a href="{{ route('business-process.document.pdf', $processDocument) }}" 
                           class="px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg transition-colors inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Download PDF
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Process Information --}}
            <div class="px-8 py-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="space-y-4">
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Process Reference</h3>
                            <p class="text-lg text-gray-900 font-medium">{{ $businessProcess->name }}</p>
                            @if($businessProcess->description)
                            <p class="text-sm text-gray-600 mt-1">{{ $businessProcess->description }}</p>
                            @endif
                        </div>
                        
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Nama Proses</h3>
                            <p class="text-lg text-gray-900">{{ $processDocument->process_name }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @if($processDocument->process_owner)
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Process Owner</h3>
                            <p class="text-lg text-gray-900">{{ $processDocument->process_owner }}</p>
                        </div>
                        @endif
                        
                        @if($processDocument->objectives)
                        <div class="border-b border-gray-200 pb-3">
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-1">Objectives</h3>
                            <p class="text-gray-900">{{ $processDocument->objectives }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Turtle Diagram Sections --}}
                <div class="space-y-6">
                    {{-- Inputs and Outputs --}}
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="border-l-4 border-green-500 bg-green-50 p-6 rounded-lg">
                            <h3 class="text-lg font-bold text-green-900 mb-4 uppercase">Inputs</h3>
                            @if($processDocument->inputs && count($processDocument->inputs) > 0)
                                <ul class="space-y-2">
                                    @foreach($processDocument->inputs as $input)
                                        @if(!empty($input))
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="text-gray-700">{{ $input }}</span>
                                        </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500 italic">Tidak ada input</p>
                            @endif
                        </div>

                        <div class="border-l-4 border-purple-500 bg-purple-50 p-6 rounded-lg">
                            <h3 class="text-lg font-bold text-purple-900 mb-4 uppercase">Outputs</h3>
                            @if($processDocument->outputs && count($processDocument->outputs) > 0)
                                <ul class="space-y-2">
                                    @foreach($processDocument->outputs as $output)
                                        @if(!empty($output))
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-purple-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="text-gray-700">{{ $output }}</span>
                                        </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500 italic">Tidak ada output</p>
                            @endif
                        </div>
                    </div>

                    {{-- Process Section --}}
                    <div class="border-l-4 border-yellow-500 bg-yellow-50 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-yellow-900 mb-4 uppercase">Process</h3>
                        @if($processDocument->process_description)
                            <p class="text-gray-700 mb-4">{{ $processDocument->process_description }}</p>
                        @endif
                        
                        @if($processDocument->activities && count($processDocument->activities) > 0)
                            <div>
                                <p class="text-sm font-semibold text-gray-700 mb-3">Activities:</p>
                                <ol class="space-y-2">
                                    @foreach($processDocument->activities as $index => $activity)
                                        @if(!empty($activity))
                                        <li class="flex items-start">
                                            <span class="inline-flex items-center justify-center w-6 h-6 bg-yellow-600 text-white text-xs font-bold rounded-full mr-3 flex-shrink-0">
                                                {{ $index + 1 }}
                                            </span>
                                            <span class="text-gray-700 flex-1">{{ $activity }}</span>
                                        </li>
                                        @endif
                                    @endforeach
                                </ol>
                            </div>
                        @endif
                    </div>

                    {{-- Resources --}}
                    <div class="border-l-4 border-orange-500 bg-orange-50 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-orange-900 mb-4 uppercase">Resources</h3>
                        @if($processDocument->resources && count($processDocument->resources) > 0)
                            <ul class="space-y-2">
                                @foreach($processDocument->resources as $resource)
                                    @if(!empty($resource))
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-orange-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-gray-700">{{ $resource }}</span>
                                    </li>
                                    @endif
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500 italic">Tidak ada resources</p>
                        @endif
                    </div>

                    {{-- KPIs and Monitoring --}}
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="border-l-4 border-red-500 bg-red-50 p-6 rounded-lg">
                            <h3 class="text-lg font-bold text-red-900 mb-4 uppercase">KPIs</h3>
                            @if($processDocument->kpis && count($processDocument->kpis) > 0)
                                <ul class="space-y-2">
                                    @foreach($processDocument->kpis as $kpi)
                                        @if(!empty($kpi))
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-red-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="text-gray-700">{{ $kpi }}</span>
                                        </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500 italic">Tidak ada KPI</p>
                            @endif
                        </div>

                        <div class="border-l-4 border-indigo-500 bg-indigo-50 p-6 rounded-lg">
                            <h3 class="text-lg font-bold text-indigo-900 mb-4 uppercase">Monitoring Methods</h3>
                            @if($processDocument->monitoring_methods && count($processDocument->monitoring_methods) > 0)
                                <ul class="space-y-2">
                                    @foreach($processDocument->monitoring_methods as $method)
                                        @if(!empty($method))
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-indigo-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="text-gray-700">{{ $method }}</span>
                                        </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500 italic">Tidak ada monitoring method</p>
                            @endif
                        </div>
                    </div>

                    {{-- References --}}
                    <div class="border-l-4 border-gray-500 bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 uppercase">References</h3>
                        
                        @if($referencedProcesses->count() > 0)
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-700 mb-3">Referenced Business Processes:</p>
                                <ul class="space-y-2">
                                    @foreach($referencedProcesses as $proc)
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                            <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"/>
                                        </svg>
                                        <a href="{{ route('business-process.document.show', $proc->id) }}" 
                                           class="text-green-600 hover:text-green-800 hover:underline">
                                            {{ $proc->name }} <span class="text-gray-500 text-sm">(Level {{ $proc->level }}@if($proc->department) - {{ $proc->department }}@endif)</span>
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        @if($relatedDocuments->count() > 0)
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-700 mb-3">Related Documents:</p>
                                <ul class="space-y-2">
                                    @foreach($relatedDocuments as $doc)
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                        </svg>
                                        <a href="{{ route('documents.show', [$doc->category, $doc->id]) }}" 
                                           class="text-blue-600 hover:text-blue-800 hover:underline">
                                            {{ $doc->title }} <span class="text-gray-500 text-sm">({{ $doc->category_name }})</span>
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if($processDocument->regulations && count($processDocument->regulations) > 0)
                            <div>
                                <p class="text-sm font-semibold text-gray-700 mb-3">Regulations:</p>
                                <ul class="space-y-2">
                                    @foreach($processDocument->regulations as $regulation)
                                        @if(!empty($regulation))
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-gray-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="text-gray-700">{{ $regulation }}</span>
                                        </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(!$referencedProcesses->count() && !$relatedDocuments->count() && (!$processDocument->regulations || count($processDocument->regulations) == 0))
                            <p class="text-gray-500 italic">Tidak ada referensi</p>
                        @endif
                    </div>
                </div>

                {{-- Metadata --}}
                <div class="border-t border-gray-200 mt-8 pt-6">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">Informasi Dokumen</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">Dibuat oleh</p>
                            <p class="font-medium text-gray-900">{{ $processDocument->creator->name ?? 'System' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Tanggal dibuat</p>
                            <p class="font-medium text-gray-900">{{ $processDocument->created_at->format('d F Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Terakhir diperbarui</p>
                            <p class="font-medium text-gray-900">{{ $processDocument->updated_at->format('d F Y, H:i') }}</p>
                        </div>
                        @if($processDocument->updater)
                        <div>
                            <p class="text-gray-600">Diperbarui oleh</p>
                            <p class="font-medium text-gray-900">{{ $processDocument->updater->name }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Actions Footer --}}
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <a href="{{ route('business-process.flowchart', ['level' => $businessProcess->level, 'parent_id' => $businessProcess->parent_id]) }}" 
                       class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-colors">
                        Kembali ke Flowchart
                    </a>
                    
                    @if($user->isAdmin())
                        <a href="{{ route('business-process.document.edit', $businessProcess) }}" 
                           class="px-6 py-3 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg transition-colors">
                            Edit Dokumen
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
