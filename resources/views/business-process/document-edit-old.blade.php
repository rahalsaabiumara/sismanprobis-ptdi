@php
    $user = Auth::user();
@endphp

@extends('layouts.app')

@section('title', 'Edit Turtle Diagram - ' . $businessProcess->name)

@section('content')
<div class="min-h-screen bg-gray-100">
    @include('partials.navbar', ['pageTitle' => 'TURTLE DIAGRAM'])

    <main class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('proses.bisnis') }}" class="hover:text-blue-600">Proses Bisnis</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-semibold">Turtle Diagram - {{ $businessProcess->name }}</li>
            </ol>
        </nav>

        {{-- Form --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Turtle Diagram</h2>
            <p class="text-gray-600 mb-6">{{ $businessProcess->name }}</p>

            <form action="{{ route('business-process.document.update', $businessProcess) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    {{-- Process Information --}}
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Proses</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Proses <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="process_name" 
                                       value="{{ old('process_name', $processDocument->process_name ?? $businessProcess->name) }}"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Process Owner</label>
                                <input type="text" name="process_owner" 
                                       value="{{ old('process_owner', $processDocument->process_owner) }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Objectives (Tujuan)</label>
                            <textarea name="objectives" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('objectives', $processDocument->objectives) }}</textarea>
                        </div>
                    </div>

                    {{-- Inputs & Outputs --}}
                    <div class="border-b border-gray-200 pb-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            {{-- INPUTS --}}
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Inputs</h3>
                                <div id="inputs-container" class="space-y-3">
                                    @php
                                        $inputs = old('inputs', $processDocument->inputs ?? ['']);
                                        if(empty($inputs)) $inputs = [''];
                                    @endphp
                                    @foreach($inputs as $index => $input)
                                    <input type="text" name="inputs[]" 
                                           value="{{ $input }}"
                                           placeholder="Input item {{ $index + 1 }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @endforeach
                                </div>
                                <button type="button" onclick="addField('inputs-container', 'inputs[]', 'Input item')" 
                                        class="mt-3 px-4 py-2 text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                    + Tambah Input
                                </button>
                            </div>

                            {{-- OUTPUTS --}}
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Outputs</h3>
                                <div id="outputs-container" class="space-y-3">
                                    @php
                                        $outputs = old('outputs', $processDocument->outputs ?? ['']);
                                        if(empty($outputs)) $outputs = [''];
                                    @endphp
                                    @foreach($outputs as $index => $output)
                                    <input type="text" name="outputs[]" 
                                           value="{{ $output }}"
                                           placeholder="Output item {{ $index + 1 }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @endforeach
                                </div>
                                <button type="button" onclick="addField('outputs-container', 'outputs[]', 'Output item')" 
                                        class="mt-3 px-4 py-2 text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                    + Tambah Output
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Process Details --}}
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Process Details</h3>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Process Description</label>
                            <textarea name="process_description" rows="4"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('process_description', $processDocument->process_description) }}</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Activities</label>
                            <div id="activities-container" class="space-y-3">
                                @php
                                    $activities = old('activities', $processDocument->activities ?? ['']);
                                    if(empty($activities)) $activities = [''];
                                @endphp
                                @foreach($activities as $index => $activity)
                                <input type="text" name="activities[]" 
                                       value="{{ $activity }}"
                                       placeholder="Activity {{ $index + 1 }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @endforeach
                            </div>
                            <button type="button" onclick="addField('activities-container', 'activities[]', 'Activity')" 
                                    class="mt-3 px-4 py-2 text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                + Tambah Activity
                            </button>
                        </div>
                    </div>

                    {{-- Resources --}}
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Resources</h3>
                        <div id="resources-container" class="space-y-3">
                            @php
                                $resources = old('resources', $processDocument->resources ?? ['']);
                                if(empty($resources)) $resources = [''];
                            @endphp
                            @foreach($resources as $index => $resource)
                            <input type="text" name="resources[]" 
                                   value="{{ $resource }}"
                                   placeholder="Resource {{ $index + 1 }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @endforeach
                        </div>
                        <button type="button" onclick="addField('resources-container', 'resources[]', 'Resource')" 
                                class="mt-3 px-4 py-2 text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                            + Tambah Resource
                        </button>
                    </div>

                    {{-- KPIs & Monitoring --}}
                    <div class="border-b border-gray-200 pb-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            {{-- KPIs --}}
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">KPIs</h3>
                                <div id="kpis-container" class="space-y-3">
                                    @php
                                        $kpis = old('kpis', $processDocument->kpis ?? ['']);
                                        if(empty($kpis)) $kpis = [''];
                                    @endphp
                                    @foreach($kpis as $index => $kpi)
                                    <input type="text" name="kpis[]" 
                                           value="{{ $kpi }}"
                                           placeholder="KPI {{ $index + 1 }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @endforeach
                                </div>
                                <button type="button" onclick="addField('kpis-container', 'kpis[]', 'KPI')" 
                                        class="mt-3 px-4 py-2 text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                    + Tambah KPI
                                </button>
                            </div>

                            {{-- Monitoring Methods --}}
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Monitoring Methods</h3>
                                <div id="monitoring-container" class="space-y-3">
                                    @php
                                        $methods = old('monitoring_methods', $processDocument->monitoring_methods ?? ['']);
                                        if(empty($methods)) $methods = [''];
                                    @endphp
                                    @foreach($methods as $index => $method)
                                    <input type="text" name="monitoring_methods[]" 
                                           value="{{ $method }}"
                                           placeholder="Monitoring method {{ $index + 1 }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @endforeach
                                </div>
                                <button type="button" onclick="addField('monitoring-container', 'monitoring_methods[]', 'Monitoring method')" 
                                        class="mt-3 px-4 py-2 text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                    + Tambah Monitoring Method
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- References --}}
                    <div class="pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">References</h3>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Related Documents</label>
                            <select name="related_documents[]" multiple
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    size="5">
                                @foreach($availableDocuments as $doc)
                                <option value="{{ $doc->id }}" 
                                        {{ in_array($doc->id, old('related_documents', $relatedDocumentIds ?? [])) ? 'selected' : '' }}>
                                    {{ $doc->category_name }} - {{ $doc->title }}
                                </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-sm text-gray-500">Hold Ctrl (Cmd on Mac) to select multiple documents</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Regulations</label>
                            <div id="regulations-container" class="space-y-3">
                                @php
                                    $regulations = old('regulations', $processDocument->regulations ?? ['']);
                                    if(empty($regulations)) $regulations = [''];
                                @endphp
                                @foreach($regulations as $index => $regulation)
                                <input type="text" name="regulations[]" 
                                       value="{{ $regulation }}"
                                       placeholder="Regulation {{ $index + 1 }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @endforeach
                            </div>
                            <button type="button" onclick="addField('regulations-container', 'regulations[]', 'Regulation')" 
                                    class="mt-3 px-4 py-2 text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                + Tambah Regulation
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('business-process.flowchart', ['level' => $businessProcess->level, 'parent_id' => $businessProcess->parent_id]) }}" 
                       class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                        Kembali
                    </a>
                    <div class="flex space-x-3">
                        <button type="submit" name="generate_pdf" value="1"
                                class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                            Simpan & Generate PDF
                        </button>
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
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
function addField(containerId, fieldName, placeholder) {
    const container = document.getElementById(containerId);
    const fieldCount = container.querySelectorAll('input').length + 1;
    
    const input = document.createElement('input');
    input.type = 'text';
    input.name = fieldName;
    input.placeholder = `${placeholder} ${fieldCount}`;
    input.className = 'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500';
    
    container.appendChild(input);
}
</script>
@endpush
@endsection
