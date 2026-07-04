@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Turtle Diagram - ' . $businessProcess->name)

@section('content')
<div class="min-h-screen bg-gray-100">
    @include('partials.navbar', ['pageTitle' => 'TURTLE DIAGRAM - VIEW'])

    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('proses.bisnis') }}" class="hover:text-blue-600">Proses Bisnis</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">View Turtle Diagram</li>
            </ol>
        </nav>

        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Turtle Diagram</h2>
                    <p class="text-gray-600 mt-1">{{ $processDocument->process_name }}</p>
                </div>
                <div class="flex space-x-3">
                    @if($user->isAdmin())
                    <a href="{{ route('business-process.document.edit', $businessProcess) }}" 
                       class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg">
                         Edit
                    </a>
                    @endif
                    @if($processDocument->pdf_path)
                    <a href="{{ route('business-process.document.pdf', $processDocument) }}" 
                       class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">
                         Download PDF
                    </a>
                    @endif
                </div>
            </div>

            {{-- Process Information --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-blue-900 mb-3">Informasi Proses</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Nama Proses</p>
                        <p class="font-medium">{{ $processDocument->process_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Process Owner</p>
                        <p class="font-medium">{{ $processDocument->process_owner ?? '-' }}</p>
                    </div>
                </div>
                @if($processDocument->objectives)
                <div class="mt-4">
                    <p class="text-sm text-gray-600 mb-1">Objectives</p>
                    <p class="text-gray-900">{{ $processDocument->objectives }}</p>
                </div>
                @endif
            </div>

            {{-- Turtle Diagram Visualization --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                {{-- INPUTS --}}
                <div class="bg-green-50 border-2 border-green-300 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-green-900 mb-3"> INPUTS</h3>
                    @if($processDocument->inputs && count($processDocument->inputs) > 0)
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($processDocument->inputs as $input)
                                @if(!empty($input))
                                <li class="text-gray-700">{{ $input }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 italic">Tidak ada input</p>
                    @endif
                </div>

                {{-- OUTPUTS --}}
                <div class="bg-purple-50 border-2 border-purple-300 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-purple-900 mb-3"> OUTPUTS</h3>
                    @if($processDocument->outputs && count($processDocument->outputs) > 0)
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($processDocument->outputs as $output)
                                @if(!empty($output))
                                <li class="text-gray-700">{{ $output }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 italic">Tidak ada output</p>
                    @endif
                </div>
            </div>

            {{-- PROCESS (CENTER) --}}
            <div class="bg-yellow-50 border-2 border-yellow-300 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-yellow-900 mb-3"> PROCESS</h3>
                @if($processDocument->process_description)
                    <p class="text-gray-700 mb-4">{{ $processDocument->process_description }}</p>
                @endif
                
                @if($processDocument->activities && count($processDocument->activities) > 0)
                    <div>
                        <p class="text-sm font-medium text-gray-700 mb-2">Activities:</p>
                        <ul class="list-decimal list-inside space-y-1">
                            @foreach($processDocument->activities as $activity)
                                @if(!empty($activity))
                                <li class="text-gray-700">{{ $activity }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- RESOURCES --}}
            <div class="bg-orange-50 border-2 border-orange-300 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-orange-900 mb-3"> RESOURCES</h3>
                @if($processDocument->resources && count($processDocument->resources) > 0)
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($processDocument->resources as $resource)
                            @if(!empty($resource))
                            <li class="text-gray-700">{{ $resource }}</li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500 italic">Tidak ada resources</p>
                @endif
            </div>

            {{-- KPIs & MONITORING --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-red-50 border-2 border-red-300 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-red-900 mb-3"> KPIs</h3>
                    @if($processDocument->kpis && count($processDocument->kpis) > 0)
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($processDocument->kpis as $kpi)
                                @if(!empty($kpi))
                                <li class="text-gray-700">{{ $kpi }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 italic">Tidak ada KPI</p>
                    @endif
                </div>

                <div class="bg-indigo-50 border-2 border-indigo-300 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-indigo-900 mb-3"> Monitoring Methods</h3>
                    @if($processDocument->monitoring_methods && count($processDocument->monitoring_methods) > 0)
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($processDocument->monitoring_methods as $method)
                                @if(!empty($method))
                                <li class="text-gray-700">{{ $method }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 italic">Tidak ada monitoring method</p>
                    @endif
                </div>
            </div>

            {{-- REFERENCES --}}
            <div class="bg-gray-50 border-2 border-gray-300 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4"> References</h3>
                
                @if($relatedDocuments->count() > 0)
                    <div class="mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">Related Documents:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($relatedDocuments as $doc)
                            <li class="text-gray-700">
                                <a href="{{ route('documents.show', [$doc->category, $doc->id]) }}" 
                                   class="text-blue-600 hover:text-blue-800">
                                    {{ $doc->category_name }} - {{ $doc->title }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($processDocument->regulations && count($processDocument->regulations) > 0)
                    <div>
                        <p class="text-sm font-medium text-gray-700 mb-2">Regulations:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($processDocument->regulations as $regulation)
                                @if(!empty($regulation))
                                <li class="text-gray-700">{{ $regulation }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Metadata --}}
            <div class="border-t pt-4 text-sm text-gray-500">
                <p>Created by: {{ $processDocument->creator->name ?? '-' }} on {{ $processDocument->created_at->format('d/m/Y H:i') }}</p>
                <p>Last updated: {{ $processDocument->updated_at->format('d/m/Y H:i') }}</p>
            </div>

            {{-- Back Button --}}
            <div class="mt-6">
                <a href="{{ route('business-process.flowchart', ['level' => $businessProcess->level, 'parent_id' => $businessProcess->parent_id]) }}" 
                   class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg inline-block">
                    Kembali ke Flowchart
                </a>
            </div>
        </div>
    </main>
</div>
@endsection
