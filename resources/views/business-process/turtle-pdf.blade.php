<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Turtle Diagram - {{ $processDocument->process_name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
        }
        
        .page {
            width: 100%;
            height: 100%;
            padding: 15px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .header h2 {
            font-size: 12px;
            color: #666;
        }
        
        .info-section {
            margin-bottom: 15px;
            padding: 8px;
            background: #f0f0f0;
            border: 1px solid #ccc;
        }
        
        .info-grid {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            width: 30%;
            font-weight: bold;
            padding: 3px;
        }
        
        .info-value {
            display: table-cell;
            padding: 3px;
        }
        
        /* Turtle Diagram Layout */
        .turtle-container {
            position: relative;
            width: 100%;
            height: 500px;
            border: 2px solid #333;
        }
        
        .turtle-section {
            position: absolute;
            border: 2px solid #666;
            padding: 8px;
        }
        
        .section-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 5px;
            text-align: center;
            padding: 3px;
            background: #333;
            color: white;
        }
        
        .section-content ul {
            list-style: none;
            padding-left: 0;
        }
        
        .section-content li {
            padding: 2px 0;
            font-size: 9px;
        }
        
        .section-content li:before {
            content: "• ";
            font-weight: bold;
        }
        
        /* Positioning */
        .inputs-section {
            top: 100px;
            left: 20px;
            width: 200px;
            height: 140px;
            background: #e8f5e9;
        }
        
        .outputs-section {
            top: 100px;
            right: 20px;
            width: 200px;
            height: 140px;
            background: #f3e5f5;
        }
        
        .process-section {
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 280px;
            min-height: 180px;
            background: #fff9c4;
        }
        
        .resources-section {
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            width: 300px;
            height: 100px;
            background: #ffe0b2;
        }
        
        .kpi-section {
            top: 20px;
            left: 20px;
            width: 180px;
            height: 70px;
            background: #ffebee;
        }
        
        .monitoring-section {
            top: 20px;
            right: 20px;
            width: 180px;
            height: 70px;
            background: #e3f2fd;
        }
        
        .references-section {
            margin-top: 15px;
            padding: 8px;
            border: 1px solid #ccc;
            background: #fafafa;
        }
        
        .reference-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .footer {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            font-size: 8px;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="page">
        {{-- Header --}}
        <div class="header">
            <h1>TURTLE DIAGRAM</h1>
            <h2>{{ $processDocument->process_name }}</h2>
        </div>
        
        {{-- Process Information --}}
        <div class="info-section">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Process Name:</div>
                    <div class="info-value">{{ $processDocument->process_name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Process Owner:</div>
                    <div class="info-value">{{ $processDocument->process_owner ?? '-' }}</div>
                </div>
                @if($processDocument->objectives)
                <div class="info-row">
                    <div class="info-label">Objectives:</div>
                    <div class="info-value">{{ $processDocument->objectives }}</div>
                </div>
                @endif
            </div>
        </div>
        
        {{-- Turtle Diagram --}}
        <div class="turtle-container">
            {{-- KPIs (Top Left) --}}
            <div class="turtle-section kpi-section">
                <div class="section-title">KPIs</div>
                <div class="section-content">
                    @if($processDocument->kpis && count($processDocument->kpis) > 0)
                        <ul>
                            @foreach($processDocument->kpis as $kpi)
                                @if(!empty($kpi))
                                <li>{{ $kpi }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p style="font-size: 8px; font-style: italic;">No KPIs defined</p>
                    @endif
                </div>
            </div>
            
            {{-- Monitoring (Top Right) --}}
            <div class="turtle-section monitoring-section">
                <div class="section-title">Monitoring</div>
                <div class="section-content">
                    @if($processDocument->monitoring_methods && count($processDocument->monitoring_methods) > 0)
                        <ul>
                            @foreach($processDocument->monitoring_methods as $method)
                                @if(!empty($method))
                                <li>{{ $method }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p style="font-size: 8px; font-style: italic;">No monitoring methods</p>
                    @endif
                </div>
            </div>
            
            {{-- Inputs (Left) --}}
            <div class="turtle-section inputs-section">
                <div class="section-title">INPUTS</div>
                <div class="section-content">
                    @if($processDocument->inputs && count($processDocument->inputs) > 0)
                        <ul>
                            @foreach($processDocument->inputs as $input)
                                @if(!empty($input))
                                <li>{{ $input }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p style="font-size: 8px; font-style: italic;">No inputs</p>
                    @endif
                </div>
            </div>
            
            {{-- Process (Center) --}}
            <div class="turtle-section process-section">
                <div class="section-title">PROCESS</div>
                <div class="section-content">
                    @if($processDocument->process_description)
                        <p style="margin-bottom: 5px; font-size: 9px;">{{ $processDocument->process_description }}</p>
                    @endif
                    
                    @if($processDocument->activities && count($processDocument->activities) > 0)
                        <p style="font-weight: bold; font-size: 9px; margin-top: 5px;">Activities:</p>
                        <ul>
                            @foreach($processDocument->activities as $activity)
                                @if(!empty($activity))
                                <li>{{ $activity }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
            
            {{-- Outputs (Right) --}}
            <div class="turtle-section outputs-section">
                <div class="section-title">OUTPUTS</div>
                <div class="section-content">
                    @if($processDocument->outputs && count($processDocument->outputs) > 0)
                        <ul>
                            @foreach($processDocument->outputs as $output)
                                @if(!empty($output))
                                <li>{{ $output }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p style="font-size: 8px; font-style: italic;">No outputs</p>
                    @endif
                </div>
            </div>
            
            {{-- Resources (Bottom) --}}
            <div class="turtle-section resources-section">
                <div class="section-title">RESOURCES</div>
                <div class="section-content">
                    @if($processDocument->resources && count($processDocument->resources) > 0)
                        <ul>
                            @foreach($processDocument->resources as $resource)
                                @if(!empty($resource))
                                <li>{{ $resource }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p style="font-size: 8px; font-style: italic;">No resources</p>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- References --}}
        <div class="references-section">
            <div class="reference-title">References</div>
            
            @if($relatedDocuments->count() > 0)
                <p style="font-weight: bold; font-size: 9px; margin-top: 5px;">Related Documents:</p>
                <ul style="list-style: none; padding-left: 10px;">
                    @foreach($relatedDocuments as $doc)
                    <li style="font-size: 8px; padding: 2px 0;">• {{ $doc->category_name }} - {{ $doc->title }}</li>
                    @endforeach
                </ul>
            @endif
            
            @if($processDocument->regulations && count($processDocument->regulations) > 0)
                <p style="font-weight: bold; font-size: 9px; margin-top: 5px;">Regulations:</p>
                <ul style="list-style: none; padding-left: 10px;">
                    @foreach($processDocument->regulations as $regulation)
                        @if(!empty($regulation))
                        <li style="font-size: 8px; padding: 2px 0;">• {{ $regulation }}</li>
                        @endif
                    @endforeach
                </ul>
            @endif
        </div>
        
        {{-- Footer --}}
        <div class="footer">
            <p>PT. Dirgantara Indonesia | Generated: {{ now()->format('d/m/Y H:i') }}</p>
            <p>Created by: {{ $processDocument->creator->name ?? '-' }} | Last Updated: {{ $processDocument->updated_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>
</body>
</html>
