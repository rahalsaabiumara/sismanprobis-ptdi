@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Edit Turtle Diagram - ' . $businessProcess->name)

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
                <li><a href="{{ route('business-process.document.show', $businessProcess) }}" class="hover:text-blue-600">{{ $businessProcess->name }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Edit</li>
            </ol>
        </nav>

        {{-- Back Button --}}
        <div class="mb-6">
            <a href="{{ route('business-process.document.show', $businessProcess) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Detail Dokumen
            </a>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            {{-- Gradient Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white px-8 py-6">
                <h1 class="text-2xl font-bold mb-2">Edit Turtle Diagram</h1>
                <p class="text-blue-100">{{ $businessProcess->name }} - Level {{ $businessProcess->level }}</p>
            </div>

            {{-- Process Reference Info --}}
            <div class="bg-blue-50 border-l-4 border-blue-500 px-8 py-4">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-blue-600 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">Referensi Proses Bisnis</h3>
                        <p class="text-sm text-gray-700 mt-1">{{ $businessProcess->name }}</p>
                        <p class="text-xs text-gray-600 mt-1">Level {{ $businessProcess->level }} 
                            @if($businessProcess->description)
                            - {{ $businessProcess->description }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <form action="{{ route('business-process.document.update', $businessProcess) }}" method="POST" class="p-8">
                @csrf
                @method('PUT')

                {{-- Process Information --}}
                <div class="mb-8 border-l-4 border-blue-500 pl-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Informasi Proses</h2>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Proses <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="process_name" 
                                   value="{{ old('process_name', $processDocument->process_name ?? $businessProcess->name) }}"
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('process_name') border-red-500 @enderror">
                            @error('process_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Process Owner <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="process_owner" 
                                   value="{{ old('process_owner', $processDocument->process_owner) }}"
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('process_owner') border-red-500 @enderror">
                            @error('process_owner')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Objectives (Tujuan) <span class="text-red-500">*</span>
                        </label>
                        <textarea name="objectives" rows="4" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('objectives') border-red-500 @enderror">{{ old('objectives', $processDocument->objectives) }}</textarea>
                        @error('objectives')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Inputs & Outputs --}}
                <div class="mb-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        {{-- INPUTS --}}
                        <div class="border-l-4 border-green-500 pl-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Inputs <span class="text-red-500">*</span></h2>
                            <div id="inputs-container" class="space-y-3">
                                @php
                                    $inputs = old('inputs', $processDocument->inputs ?? ['']);
                                    if(empty($inputs)) $inputs = [''];
                                @endphp
                                @foreach($inputs as $index => $input)
                                <div class="relative">
                                    <input type="text" name="inputs[]" 
                                           value="{{ $input }}"
                                           placeholder="Input item {{ $index + 1 }}"
                                           required
                                           class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                                    @if($index > 0)
                                    <button type="button" onclick="removeField(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-500 hover:text-red-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            <button type="button" onclick="addField('inputs-container', 'inputs[]', 'Input item', 'green')" 
                                    class="mt-4 px-4 py-2 text-sm font-medium text-green-600 bg-green-50 hover:bg-green-100 rounded-lg transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Input
                            </button>
                            @error('inputs')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- OUTPUTS --}}
                        <div class="border-l-4 border-purple-500 pl-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Outputs <span class="text-red-500">*</span></h2>
                            <div id="outputs-container" class="space-y-3">
                                @php
                                    $outputs = old('outputs', $processDocument->outputs ?? ['']);
                                    if(empty($outputs)) $outputs = [''];
                                @endphp
                                @foreach($outputs as $index => $output)
                                <div class="relative">
                                    <input type="text" name="outputs[]" 
                                           value="{{ $output }}"
                                           placeholder="Output item {{ $index + 1 }}"
                                           required
                                           class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all">
                                    @if($index > 0)
                                    <button type="button" onclick="removeField(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-500 hover:text-red-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            <button type="button" onclick="addField('outputs-container', 'outputs[]', 'Output item', 'purple')" 
                                    class="mt-4 px-4 py-2 text-sm font-medium text-purple-600 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Output
                            </button>
                            @error('outputs')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Process Details --}}
                <div class="mb-8 border-l-4 border-yellow-500 pl-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Process Details <span class="text-red-500">*</span></h2>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Process Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="process_description" rows="4" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all @error('process_description') border-red-500 @enderror">{{ old('process_description', $processDocument->process_description) }}</textarea>
                        @error('process_description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Activities <span class="text-red-500">*</span>
                        </label>
                        <div id="activities-container" class="space-y-3">
                            @php
                                $activities = old('activities', $processDocument->activities ?? ['']);
                                if(empty($activities)) $activities = [''];
                            @endphp
                            @foreach($activities as $index => $activity)
                            <div class="relative">
                                <input type="text" name="activities[]" 
                                       value="{{ $activity }}"
                                       placeholder="Activity {{ $index + 1 }}"
                                       required
                                       class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all">
                                @if($index > 0)
                                <button type="button" onclick="removeField(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-500 hover:text-red-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addField('activities-container', 'activities[]', 'Activity', 'yellow')" 
                                class="mt-4 px-4 py-2 text-sm font-medium text-yellow-600 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Activity
                        </button>
                        @error('activities')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Resources --}}
                <div class="mb-8 border-l-4 border-orange-500 pl-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Resources <span class="text-red-500">*</span></h2>
                    <div id="resources-container" class="space-y-3">
                        @php
                            $resources = old('resources', $processDocument->resources ?? ['']);
                            if(empty($resources)) $resources = [''];
                        @endphp
                        @foreach($resources as $index => $resource)
                        <div class="relative">
                            <input type="text" name="resources[]" 
                                   value="{{ $resource }}"
                                   placeholder="Resource {{ $index + 1 }}"
                                   required
                                   class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                            @if($index > 0)
                            <button type="button" onclick="removeField(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="addField('resources-container', 'resources[]', 'Resource', 'orange')" 
                            class="mt-4 px-4 py-2 text-sm font-medium text-orange-600 bg-orange-50 hover:bg-orange-100 rounded-lg transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Resource
                    </button>
                    @error('resources')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KPIs & Monitoring --}}
                <div class="mb-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        {{-- KPIs --}}
                        <div class="border-l-4 border-red-500 pl-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">KPIs <span class="text-red-500">*</span></h2>
                            <div id="kpis-container" class="space-y-3">
                                @php
                                    $kpis = old('kpis', $processDocument->kpis ?? ['']);
                                    if(empty($kpis)) $kpis = [''];
                                @endphp
                                @foreach($kpis as $index => $kpi)
                                <div class="relative">
                                    <input type="text" name="kpis[]" 
                                           value="{{ $kpi }}"
                                           placeholder="KPI {{ $index + 1 }}"
                                           required
                                           class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all">
                                    @if($index > 0)
                                    <button type="button" onclick="removeField(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-500 hover:text-red-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            <button type="button" onclick="addField('kpis-container', 'kpis[]', 'KPI', 'red')" 
                                    class="mt-4 px-4 py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah KPI
                            </button>
                            @error('kpis')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Monitoring Methods --}}
                        <div class="border-l-4 border-indigo-500 pl-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Monitoring Methods <span class="text-red-500">*</span></h2>
                            <div id="monitoring-container" class="space-y-3">
                                @php
                                    $methods = old('monitoring_methods', $processDocument->monitoring_methods ?? ['']);
                                    if(empty($methods)) $methods = [''];
                                @endphp
                                @foreach($methods as $index => $method)
                                <div class="relative">
                                    <input type="text" name="monitoring_methods[]" 
                                           value="{{ $method }}"
                                           placeholder="Monitoring method {{ $index + 1 }}"
                                           required
                                           class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    @if($index > 0)
                                    <button type="button" onclick="removeField(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-500 hover:text-red-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            <button type="button" onclick="addField('monitoring-container', 'monitoring_methods[]', 'Monitoring method', 'indigo')" 
                                    class="mt-4 px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Monitoring Method
                            </button>
                            @error('monitoring_methods')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- References --}}
                <div class="mb-8 border-l-4 border-gray-500 pl-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">References</h2>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Referenced Business Processes</label>
                        <select name="referenced_processes[]" multiple
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition-all"
                                size="5">
                            @foreach($availableProcesses as $proc)
                            <option value="{{ $proc->id }}" 
                                    {{ in_array($proc->id, old('referenced_processes', $referencedProcessIds ?? [])) ? 'selected' : '' }}>
                                Level {{ $proc->level }} - {{ $proc->name }}
                                @if($proc->department)
                                    ({{ $proc->department }})
                                @endif
                            </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-sm text-gray-500">Hold Ctrl (Cmd on Mac) to select multiple processes that this process references or depends on</p>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Related Documents</label>
                        <select name="related_documents[]" multiple
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition-all"
                                size="5">
                            @foreach($availableDocuments as $doc)
                            <option value="{{ $doc->id }}" 
                                    {{ in_array($doc->id, old('related_documents', $relatedDocumentIds ?? [])) ? 'selected' : '' }}>
                                {{ $doc->category_name }} - {{ $doc->title }}
                            </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-sm text-gray-500">Hold Ctrl (Cmd on Mac) to select multiple documents</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Regulations</label>
                        <div id="regulations-container" class="space-y-3">
                            @php
                                $regulations = old('regulations', $processDocument->regulations ?? ['']);
                                if(empty($regulations)) $regulations = [''];
                            @endphp
                            @foreach($regulations as $index => $regulation)
                            <div class="relative">
                                <input type="text" name="regulations[]" 
                                       value="{{ $regulation }}"
                                       placeholder="Regulation {{ $index + 1 }}"
                                       class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition-all">
                                @if($index > 0)
                                <button type="button" onclick="removeField(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-500 hover:text-red-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addField('regulations-container', 'regulations[]', 'Regulation', 'gray')" 
                                class="mt-4 px-4 py-2 text-sm font-medium text-gray-600 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Regulation
                        </button>
                    </div>
                </div>

                {{-- Required Fields Notice --}}
                <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-yellow-800">Catatan Penting</p>
                            <p class="text-sm text-yellow-700 mt-1">Semua field yang ditandai dengan <span class="text-red-500">*</span> wajib diisi. Form tidak dapat disimpan jika ada field yang kosong.</p>
                        </div>
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('business-process.document.show', $businessProcess) }}" 
                       class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition-colors shadow-sm">
                        Batal
                    </a>
                    <div class="flex space-x-3">
                        <button type="submit" name="generate_pdf" value="1"
                                class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors shadow-sm flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            Simpan & Generate PDF
                        </button>
                        <button type="submit"
                                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-sm flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>

@push('scripts')
<script>
function addField(containerId, fieldName, placeholder, color) {
    const container = document.getElementById(containerId);
    const fieldCount = container.querySelectorAll('input, textarea').length + 1;
    
    const wrapper = document.createElement('div');
    wrapper.className = 'relative';
    
    const input = document.createElement('input');
    input.type = 'text';
    input.name = fieldName;
    input.placeholder = `${placeholder} ${fieldCount}`;
    input.required = !fieldName.includes('regulations');
    input.className = `w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-${color}-500 focus:border-${color}-500 transition-all`;
    
    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.onclick = function() { removeField(this); };
    removeBtn.className = 'absolute right-3 top-1/2 -translate-y-1/2 text-red-500 hover:text-red-700';
    removeBtn.innerHTML = `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    `;
    
    wrapper.appendChild(input);
    wrapper.appendChild(removeBtn);
    container.appendChild(wrapper);
}

function removeField(button) {
    const wrapper = button.closest('.relative');
    const container = wrapper.parentElement;
    
    // Don't remove if it's the last field
    if (container.querySelectorAll('.relative').length > 1) {
        wrapper.remove();
    }
}

// Prevent form submission if required array fields are empty
document.querySelector('form').addEventListener('submit', function(e) {
    const requiredArrayFields = ['inputs', 'outputs', 'activities', 'resources', 'kpis', 'monitoring_methods'];
    
    for (let fieldName of requiredArrayFields) {
        const inputs = document.querySelectorAll(`input[name="${fieldName}[]"]`);
        let hasValue = false;
        
        inputs.forEach(input => {
            if (input.value.trim() !== '') {
                hasValue = true;
            }
        });
        
        if (!hasValue) {
            e.preventDefault();
            alert(`Field ${fieldName.replace('_', ' ')} wajib diisi minimal satu item!`);
            return false;
        }
    }
});
</script>
@endpush
@endsection
