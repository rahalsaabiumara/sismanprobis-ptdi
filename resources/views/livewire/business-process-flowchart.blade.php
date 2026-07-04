<div>
    {{-- Custom Styles --}}
    <style>
        .process-node:hover .node-content {
            box-shadow: 0 4px 8px rgba(0,0,0,0.2) !important;
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }
        
        .process-node.dragging {
            opacity: 0.8;
            cursor: grabbing !important;
        }
        
        .process-node.connection-mode {
            cursor: pointer !important;
        }
        
        .process-node.admin-movable {
            cursor: move !important;
        }
        
        .process-node.connection-mode:hover .node-content {
            box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.3) !important;
            transform: scale(1.05);
        }
        
        .process-node.connection-source .node-content {
            box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.6) !important;
            animation: pulse 2s infinite;
        }
        
        /* Diamond shape styling - compact size */
        .node-content.diamond {
            transform: rotate(45deg) !important;
            border-radius: 0 !important;
            width: 130px !important;
            height: 130px !important;
            min-width: 130px !important;
            max-width: 130px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
        }
        
        /* Prevent rotation reset during drag */
        .process-node.dragging .node-content.diamond {
            transform: rotate(45deg) !important;
        }
        
        .node-content.diamond .diamond-inner {
            transform: rotate(-45deg) !important;
            width: 100px;
            height: 100px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }
        
        .node-content.diamond .diamond-inner .font-semibold {
            font-size: 9px !important;
            line-height: 1.1 !important;
            margin-bottom: 3px !important;
        }
        
        .node-content.diamond .diamond-inner .text-xs {
            display: none; /* Hide description in diamond */
        }
        
        /* Always show diamond buttons - Visio style */
        .node-content.diamond .diamond-inner > div:last-child {
            margin-top: 3px;
            display: flex !important;
            flex-direction: column !important;
            gap: 2px !important;
        }
        
        .node-content.diamond .diamond-inner button,
        .node-content.diamond .diamond-inner a {
            font-size: 10px !important;
            padding: 4px 8px !important;
            line-height: 1.3 !important;
            min-height: 20px !important;
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        
        .node-content.diamond .diamond-inner .flex {
            display: flex !important;
            gap: 1px !important;
        }
        
        .node-content.diamond .diamond-inner .space-y-1 {
            gap: 2px;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        #flowchart-canvas {
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }
        
        .connection-line {
            filter: drop-shadow(0 1px 2px rgba(0,0,0,0.1));
            pointer-events: none;
        }
        
        svg {
            z-index: 1;
        }
        
        .process-node {
            z-index: 10;
        }
        
        .connection-label {
            paint-order: stroke fill;
            stroke: white;
            stroke-width: 3px;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        
        /* Delete connection button - always visible for admin */
        .connection-delete {
            cursor: pointer;
            pointer-events: all;
        }
        
        .connection-delete circle {
            transition: all 0.2s;
        }
        
        .connection-delete:hover circle {
            fill: #dc2626 !important;
            r: 12;
        }
        
        .connection-delete:hover text {
            font-size: 14px;
        }
    </style>
    
    {{-- Toolbar - Visible for ALL users --}}
    <div class="bg-white rounded-lg shadow-md p-4 mb-4">
        <div class="space-y-3">
            {{-- First Row: Process Selector --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3 flex-1">
                    <label class="text-sm font-medium text-gray-700 whitespace-nowrap">Select Process:</label>
                    <select wire:model="currentLevel" wire:change="changeLevel"
                            class="flex-1 max-w-md px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                        <option value="all">All Processes</option>
                        <optgroup label="Level 0 - Business Core">
                            @foreach($allProcesses as $process)
                                @if($process->level == 0)
                                    <option value="0-{{ $process->id }}">{{ $process->name }}</option>
                                @endif
                            @endforeach
                        </optgroup>
                        <optgroup label="Level 1 - Main Process">
                            @foreach($allProcesses as $process)
                                @if($process->level == 1)
                                    <option value="1-{{ $process->id }}">{{ $process->name }}</option>
                                @endif
                            @endforeach
                        </optgroup>
                        <optgroup label="Level 2 - Sub Process">
                            @foreach($allProcesses as $process)
                                @if($process->level == 2)
                                    <option value="2-{{ $process->id }}">{{ $process->name }}</option>
                                @endif
                            @endforeach
                        </optgroup>
                        <optgroup label="Level 3 - Activities">
                            @foreach($allProcesses as $process)
                                @if($process->level == 3)
                                    <option value="3-{{ $process->id }}">{{ $process->name }}</option>
                                @endif
                            @endforeach
                        </optgroup>
                        <optgroup label="Level 4 - Tasks">
                            @foreach($allProcesses as $process)
                                @if($process->level == 4)
                                    <option value="4-{{ $process->id }}">{{ $process->name }}</option>
                                @endif
                            @endforeach
                        </optgroup>
                    </select>
                </div>
            </div>

            {{-- Second Row: Admin Controls and View Controls --}}
            <div class="flex items-center justify-between border-t pt-3">
                <div class="flex items-center space-x-2">
                    {{-- Admin-only controls --}}
                    @if($user->isAdmin())
                        <button wire:click="openCreateModal" 
                                class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition-colors">
                            Add Process
                        </button>
                        <button wire:click="autoLayout" 
                                class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg transition-colors">
                            Auto Layout
                        </button>
                        <button wire:click="toggleConnectionMode" 
                                class="px-3 py-2 {{ $connectionMode ? 'bg-purple-600 hover:bg-purple-700' : 'bg-gray-600 hover:bg-gray-700' }} text-white text-sm rounded-lg transition-colors">
                            {{ $connectionMode ? 'Connection Mode (Active)' : 'Add Connection' }}
                        </button>
                    @endif
                </div>
                
                {{-- Zoom controls - Visible for ALL users --}}
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-gray-500 mr-2">Zoom:</span>
                    <button onclick="zoomOut()" 
                            class="px-3 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm rounded-lg transition-colors">
                        -
                    </button>
                    <button onclick="resetZoom()" 
                            class="px-3 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm rounded-lg transition-colors">
                        Reset
                    </button>
                    <button onclick="zoomIn()" 
                            class="px-3 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm rounded-lg transition-colors">
                        +
                    </button>
                </div>
            </div>

            {{-- Status/Info Messages --}}
            @if($user->isAdmin() && $connectionMode)
                <div class="bg-purple-50 border border-purple-200 text-purple-700 px-3 py-2 rounded-lg text-sm">
                    Connection Mode Active: Click first process, then click second process to create connection
                </div>
            @endif
        </div>
        
        @if(session('info'))
            <div class="mt-3 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-2 rounded-lg text-sm">
                {{ session('info') }}
            </div>
        @endif
    </div>

    {{-- Flowchart Canvas --}}
    <div class="bg-white rounded-lg shadow-md overflow-auto" id="canvas-wrapper" style="max-height: 80vh;">
        <div class="flowchart-container p-6" id="flowchart-canvas" style="min-height: 600px; min-width: 1200px; position: relative; background: linear-gradient(0deg, transparent 24%, rgba(200, 200, 200, 0.05) 25%, rgba(200, 200, 200, 0.05) 26%, transparent 27%, transparent 74%, rgba(200, 200, 200, 0.05) 75%, rgba(200, 200, 200, 0.05) 76%, transparent 77%, transparent), linear-gradient(90deg, transparent 24%, rgba(200, 200, 200, 0.05) 25%, rgba(200, 200, 200, 0.05) 26%, transparent 27%, transparent 74%, rgba(200, 200, 200, 0.05) 75%, rgba(200, 200, 200, 0.05) 76%, transparent 77%, transparent); background-size: 50px 50px; transform-origin: top left; transition: transform 0.2s ease;">
            @if(count($processes) > 0)
                @foreach($processes as $process)
                    <div class="process-node {{ $connectionMode ? 'connection-mode' : '' }} {{ $connectionFromId == $process['id'] ? 'connection-source' : '' }}" 
                         data-id="{{ $process['id'] }}"
                         style="position: absolute; 
                                left: {{ $process['position_x'] }}px; 
                                top: {{ $process['position_y'] }}px;
                                z-index: 10;
                                transition: box-shadow 0.2s;"
                         @if($connectionMode && $user->isAdmin())
                            wire:click="selectForConnection({{ $process['id'] }})"
                         @endif>
                        
                        <div class="node-content {{ $process['shape'] }}" 
                             style="background-color: {{ $process['color'] }}20; 
                                    border: 2px solid {{ $process['color'] }}; 
                                    {{ $process['shape'] !== 'diamond' ? 'padding: 15px 20px;' : '' }}
                                    border-radius: {{ $process['shape'] === 'rectangle' ? '8px' : ($process['shape'] === 'circle' ? '50%' : '0') }};
                                    {{ $process['shape'] !== 'diamond' ? 'min-width: 150px; max-width: 200px;' : '' }}
                                    text-align: center;
                                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                    background: linear-gradient(135deg, {{ $process['color'] }}15, {{ $process['color'] }}30);
                                    {{ $process['shape'] !== 'diamond' ? 'display: flex; flex-direction: column;' : '' }}">
                            
                            @if($process['shape'] === 'diamond')
                                <div class="diamond-inner">
                            @endif
                            
                            @if($connectionMode && $connectionFromId == $process['id'])
                                <div class="absolute -top-2 -right-2 bg-purple-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold animate-bounce">
                                    1
                                </div>
                            @endif
                            <div class="font-semibold text-gray-900 mb-1" style="font-size: 13px; line-height: 1.3;">
                                {{ $process['name'] }}
                            </div>
                            
                            @if($process['description'])
                                <div class="text-xs text-gray-600 mb-2" style="font-size: 10px;">
                                    {{ Str::limit($process['description'], 50) }}
                                </div>
                            @endif
                            
                            {{-- Action Buttons - Stacked vertically inside the box --}}
                            <div class="flex flex-col space-y-1 mt-2">
                                {{-- Row 1: Expand and Delete Expand --}}
                                @if(($level < 4 && isset($process['children']) && count($process['children']) > 0) || ($user->isAdmin() && $level < 4 && isset($process['children']) && count($process['children']) > 0))
                                <div class="flex justify-center space-x-1">
                                    {{-- Expand to next level if has children - VISIBLE FOR ALL --}}
                                    @if($level < 4 && isset($process['children']) && count($process['children']) > 0)
                                        <button wire:click="expandToChildren({{ $process['id'] }})" 
                                                class="flex-1 px-2 py-1 bg-green-500 hover:bg-green-600 text-white text-xs rounded transition-colors"
                                                title="Expand to child processes">
                                            Expand
                                        </button>
                                    @endif
                                    
                                    {{-- Delete Expand (Remove all children) - ADMIN ONLY --}}
                                    @if($user->isAdmin() && $level < 4 && isset($process['children']) && count($process['children']) > 0)
                                        <button wire:click="deleteExpand({{ $process['id'] }})" 
                                                onclick="return confirm('Delete all {{ count($process['children']) }} child processes of {{ addslashes($process['name']) }}?')"
                                                class="flex-1 px-2 py-1 bg-orange-500 hover:bg-orange-600 text-white text-xs rounded transition-colors"
                                                title="Delete all child processes">
                                            Del Exp
                                        </button>
                                    @endif
                                </div>
                                @endif
                                
                                {{-- Row 2: View Document --}}
                                @if(isset($process['process_document']) && $process['process_document'])
                                <div class="flex justify-center">
                                    <a href="{{ route('business-process.document.show', $process['id']) }}" 
                                       class="w-full px-2 py-1 bg-blue-500 hover:bg-blue-600 text-white text-xs rounded transition-colors text-center"
                                       title="View Turtle Diagram">
                                        View Doc
                                    </a>
                                </div>
                                @endif
                                
                                {{-- ADMIN ONLY CONTROLS --}}
                                @if($user->isAdmin())
                                    {{-- Row 3: Add and Edit --}}
                                    <div class="flex justify-center space-x-1">
                                        {{-- Add child process --}}
                                        @if($level < 4)
                                            <button wire:click="openCreateChildModal({{ $process['id'] }})" 
                                                    class="flex-1 px-2 py-1 bg-purple-500 hover:bg-purple-600 text-white text-xs rounded transition-colors"
                                                    title="Add Child Process">
                                                Add
                                            </button>
                                        @endif
                                        
                                        {{-- Edit Process --}}
                                        <button wire:click="openEditModal({{ $process['id'] }})" 
                                                class="flex-1 px-2 py-1 bg-yellow-500 hover:bg-yellow-600 text-white text-xs rounded transition-colors"
                                                title="Edit Process">
                                            Edit
                                        </button>
                                    </div>
                                    
                                    {{-- Row 4: Document and Delete --}}
                                    <div class="flex justify-center space-x-1">
                                        {{-- Edit/Create Turtle Document --}}
                                        <a href="{{ route('business-process.document.edit', $process['id']) }}" 
                                           class="flex-1 px-2 py-1 bg-indigo-500 hover:bg-indigo-600 text-white text-xs rounded transition-colors text-center"
                                           title="Edit Turtle Diagram">
                                            Document
                                        </a>
                                        
                                        {{-- Delete Process --}}
                                        <button wire:click="deleteProcess({{ $process['id'] }})" 
                                                onclick="return confirm('Delete this process and all its children?')"
                                                class="flex-1 px-2 py-1 bg-red-500 hover:bg-red-600 text-white text-xs rounded transition-colors"
                                                title="Delete Process">
                                            Delete
                                        </button>
                                    </div>
                                @endif
                            </div>
                            
                            @if($process['shape'] === 'diamond')
                                </div>{{-- Close diamond-inner --}}
                            @endif
                        </div>
                    </div>
                @endforeach
                
                {{-- SVG for connections --}}
                <svg id="connections-svg" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 5; overflow: visible;">
                    {{-- Arrow marker --}}
                    <defs>
                        <marker id="arrowhead" markerWidth="10" markerHeight="10" refX="9" refY="3" orient="auto">
                            <polygon points="0 0, 10 3, 0 6" fill="#2563eb"/>
                        </marker>
                    </defs>
                    
                    @foreach($connections as $connection)
                        @php
                            // Find from and to processes
                            $fromProcess = collect($processes)->firstWhere('id', $connection['from_process_id']);
                            $toProcess = collect($processes)->firstWhere('id', $connection['to_process_id']);
                            
                            if ($fromProcess && $toProcess) {
                                // Define node dimensions - shape-specific
                                // For diamond shapes, use the rotated diagonal size
                                $fromWidth = $fromProcess['shape'] === 'diamond' ? 130 : 175;
                                $fromHeight = $fromProcess['shape'] === 'diamond' ? 130 : 80;
                                $toWidth = $toProcess['shape'] === 'diamond' ? 130 : 175;
                                $toHeight = $toProcess['shape'] === 'diamond' ? 130 : 80;
                                
                                // Calculate center points of nodes
                                $x1Center = $fromProcess['position_x'] + ($fromWidth / 2);
                                $y1Center = $fromProcess['position_y'] + ($fromHeight / 2);
                                $x2Center = $toProcess['position_x'] + ($toWidth / 2);
                                $y2Center = $toProcess['position_y'] + ($toHeight / 2);
                                
                                // Count all connections from this source
                                $fromConnectionCount = 0;
                                $fromConnectionIndex = 0;
                                foreach ($connections as $idx => $conn) {
                                    if ($conn['from_process_id'] == $connection['from_process_id']) {
                                        if ($conn === $connection) $fromConnectionIndex = $fromConnectionCount;
                                        $fromConnectionCount++;
                                    }
                                }
                                
                                // Count all connections to this target
                                $toConnectionCount = 0;
                                $toConnectionIndex = 0;
                                foreach ($connections as $idx => $conn) {
                                    if ($conn['to_process_id'] == $connection['to_process_id']) {
                                        if ($conn === $connection) $toConnectionIndex = $toConnectionCount;
                                        $toConnectionCount++;
                                    }
                                }
                                
                                // Calculate attachment point offsets to spread arrows
                                $fromAttachOffset = $fromConnectionCount > 1 ? 
                                    ($fromConnectionIndex - ($fromConnectionCount - 1) / 2) * 20 : 0;
                                $toAttachOffset = $toConnectionCount > 1 ? 
                                    ($toConnectionIndex - ($toConnectionCount - 1) / 2) * 20 : 0;
                                
                                // Count arrows between same nodes for route offset
                                $arrowIndex = 0;
                                $sameRouteCount = 0;
                                foreach ($connections as $idx => $conn) {
                                    if ($conn['from_process_id'] == $connection['from_process_id'] && 
                                        $conn['to_process_id'] == $connection['to_process_id']) {
                                        if ($conn === $connection) $arrowIndex = $sameRouteCount;
                                        $sameRouteCount++;
                                    }
                                }
                                
                                // Check for reverse connection (dual connection support)
                                $hasReverseConnection = false;
                                foreach ($connections as $conn) {
                                    if ($conn['from_process_id'] == $connection['to_process_id'] && 
                                        $conn['to_process_id'] == $connection['from_process_id']) {
                                        $hasReverseConnection = true;
                                        break;
                                    }
                                }
                                
                                // For bi-directional connections, zero out attachment offsets to prevent merging
                                if ($hasReverseConnection) {
                                    // Instead, apply offset directly to edge calculations
                                    $biDirectionalOffset = 15; // Offset on the box edge itself
                                    $fromAttachOffset = ($x2Center > $x1Center) ? $biDirectionalOffset : -$biDirectionalOffset;
                                    $toAttachOffset = ($x2Center > $x1Center) ? $biDirectionalOffset : -$biDirectionalOffset;
                                }
                                
                                // Calculate route offset based on whether there are multiple arrows or bi-directional
                                $baseOffset = 40;
                                if ($hasReverseConnection) {
                                    // For bi-directional, always use fixed offset (no calculation based on arrow index)
                                    // Forward direction gets positive, backward gets negative
                                    // We'll determine this after we know the direction
                                    $routeOffset = 0; // Will be set later
                                } else {
                                    // For multiple arrows in same direction, spread them
                                    $routeOffset = $sameRouteCount > 1 ? ($arrowIndex - ($sameRouteCount - 1) / 2) * $baseOffset : 0;
                                }
                                
                                // Calculate direction vector
                                $dx = $x2Center - $x1Center;
                                $dy = $y2Center - $y1Center;
                                $distance = sqrt($dx * $dx + $dy * $dy);
                                
                                if ($distance > 0) {
                                    // Normalize direction vector
                                    $ndx = $dx / $distance;
                                    $ndy = $dy / $distance;
                                    
                                    // Calculate edge points with significant padding to avoid overlap
                                    $padding = 15; // Reduced padding for cleaner arrows
                                    
                                    // Start from edge of first box with attachment offset
                                    if (abs($ndx) > abs($ndy)) {
                                        // Horizontal direction dominates
                                        if ($ndx > 0) {
                                            // Going right
                                            $x1 = $x1Center + ($fromWidth / 2) + $padding;
                                            $y1 = $y1Center + $fromAttachOffset;
                                        } else {
                                            // Going left
                                            $x1 = $x1Center - ($fromWidth / 2) - $padding;
                                            $y1 = $y1Center + $fromAttachOffset;
                                        }
                                    } else {
                                        // Vertical direction dominates
                                        if ($ndy > 0) {
                                            // Going down
                                            $x1 = $x1Center + $fromAttachOffset;
                                            $y1 = $y1Center + ($fromHeight / 2) + $padding;
                                        } else {
                                            // Going up
                                            $x1 = $x1Center + $fromAttachOffset;
                                            $y1 = $y1Center - ($fromHeight / 2) - $padding;
                                        }
                                    }
                                    
                                    // End at edge of second box with attachment offset
                                    if (abs($ndx) > abs($ndy)) {
                                        // Horizontal direction dominates
                                        if ($ndx > 0) {
                                            // Arriving from left
                                            $x2 = $x2Center - ($toWidth / 2) - $padding;
                                            $y2 = $y2Center + $toAttachOffset;
                                        } else {
                                            // Arriving from right
                                            $x2 = $x2Center + ($toWidth / 2) + $padding;
                                            $y2 = $y2Center + $toAttachOffset;
                                        }
                                    } else {
                                        // Vertical direction dominates
                                        if ($ndy > 0) {
                                            // Arriving from top
                                            $x2 = $x2Center + $toAttachOffset;
                                            $y2 = $y2Center - ($toHeight / 2) - $padding;
                                        } else {
                                            // Arriving from bottom
                                            $x2 = $x2Center + $toAttachOffset;
                                            $y2 = $y2Center + ($toHeight / 2) + $padding;
                                        }
                                    }
                                } else {
                                    // Same position (shouldn't happen, but handle it)
                                    $x1 = $x1Center;
                                    $y1 = $y1Center;
                                    $x2 = $x2Center;
                                    $y2 = $y2Center;
                                }
                                
                                // For bi-directional connections, set offset based on direction
                                if ($hasReverseConnection) {
                                    // Don't use route offset for bi-directional - already handled by attachment offset
                                    $routeOffset = 0;
                                }
                                
                                // Calculate label position (midpoint)
                                $labelX = ($x1 + $x2) / 2;
                                $labelY = ($y1 + $y2) / 2;
                            } else {
                                $x1 = $y1 = $x2 = $y2 = $labelX = $labelY = 0;
                            }
                        @endphp
                        
                        @if($fromProcess && $toProcess)
                            @php
                                // Use orthogonal routing for clean flowchart arrows
                                $dx = $x2 - $x1;
                                $dy = $y2 - $y1;
                                
                                // Determine arrow direction and routing
                                $isGoingRight = $dx > 0;
                                $isGoingDown = $dy > 0;
                                $isBackward = $x2 < $x1; // Detect backward/loop arrows
                                
                                // Create orthogonal path with rounded corners
                                if (abs($dx) < 20 && abs($dy) > 20) {
                                    // Straight vertical with route offset (horizontal separation)
                                    $x1Offset = $x1 + $routeOffset;
                                    $x2Offset = $x2 + $routeOffset;
                                    $pathData = "M {$x1Offset} {$y1} L {$x2Offset} {$y2}";
                                } elseif (abs($dy) < 20 && abs($dx) > 20) {
                                    // Straight horizontal with route offset (vertical separation)
                                    $y1Offset = $y1 + $routeOffset;
                                    $y2Offset = $y2 + $routeOffset;
                                    $pathData = "M {$x1} {$y1Offset} L {$x2} {$y2Offset}";
                                } else {
                                    // Standard orthogonal routing with route offset
                                    $midX = $x1 + ($dx / 2);
                                    $midY = $y1 + ($dy / 2);
                                    
                                    // For horizontal arrows, offset vertically; for vertical arrows, offset horizontally
                                    if (abs($dx) > abs($dy)) {
                                        // Horizontal-dominant arrow - offset vertically
                                        $midYOffset = $midY + $routeOffset;
                                        $pathData = "M {$x1} {$y1} L {$midX} {$y1} L {$midX} {$y2} L {$x2} {$y2}";
                                    } else {
                                        // Vertical-dominant arrow - offset horizontally
                                        $midXOffset = $midX + $routeOffset;
                                        $pathData = "M {$x1} {$y1} L {$midXOffset} {$y1} L {$midXOffset} {$y2} L {$x2} {$y2}";
                                    }
                                }
                            @endphp
                            
                            <path d="{{ $pathData }}" 
                                  stroke="{{ $connection['line_type'] === 'dashed' ? '#6366f1' : '#2563eb' }}" 
                                  stroke-width="2"
                                  stroke-dasharray="{{ $connection['line_type'] === 'dashed' ? '8,4' : '0' }}"
                                  fill="none"
                                  marker-end="url(#arrowhead)"
                                  stroke-linejoin="round"
                                  stroke-linecap="round"
                                  class="connection-line" 
                                  data-from="{{ $connection['from_process_id'] }}" 
                                  data-to="{{ $connection['to_process_id'] }}"
                                  data-connection-id="{{ $loop->index }}"
                                  opacity="0.9"/>
                            
                            {{-- Delete connection button (admin only) - Always visible --}}
                            @if($user->isAdmin())
                                <g class="connection-delete" 
                                   style="pointer-events: all;"
                                   onclick="event.stopPropagation(); if(confirm('Delete this connection?')) Livewire.find('{{ $_instance->getId() }}').call('deleteConnection', {{ $connection['from_process_id'] }}, {{ $connection['to_process_id'] }})">
                                    <circle cx="{{ $labelX }}" cy="{{ $labelY + 15 }}" r="10" fill="#ef4444" stroke="white" stroke-width="2" opacity="0.95"/>
                                    <line x1="{{ $labelX - 4 }}" y1="{{ $labelY + 11 }}" x2="{{ $labelX + 4 }}" y2="{{ $labelY + 19 }}" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                    <line x1="{{ $labelX + 4 }}" y1="{{ $labelY + 11 }}" x2="{{ $labelX - 4 }}" y2="{{ $labelY + 19 }}" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                </g>
                            @endif
                            
                            @if(isset($connection['label']) && $connection['label'])
                                <text x="{{ $labelX }}" y="{{ $labelY - 5 }}" 
                                      fill="#1e40af" 
                                      font-size="12" 
                                      font-weight="600"
                                      text-anchor="middle"
                                      class="connection-label">
                                    {{ $connection['label'] }}
                                </text>
                            @endif
                        @endif
                    @endforeach
                </svg>
            @else
                <div class="flex items-center justify-center h-full text-center">
                    <div>
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Proses</h3>
                        @if($user->isAdmin())
                            <p class="text-gray-600 mb-4">Mulai dengan menambahkan proses pertama</p>
                            <button wire:click="openCreateModal" 
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                                + Tambah Proses
                            </button>
                        @else
                            <p class="text-gray-600 mb-4">Belum ada proses bisnis yang tersedia di level ini</p>
                            <p class="text-sm text-gray-500">Hubungi administrator untuk menambahkan proses</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Create Modal --}}
    @if($showCreateModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="p-6">
                <h3 class="text-xl font-bold mb-4">
                    @if($parentId)
                        Tambah Child Process (Level {{ $level + 1 }})
                    @else
                        Tambah Proses Baru (Level {{ $level }})
                    @endif
                </h3>
                
                @if($parentId)
                    @php
                        $parentProcess = collect($processes)->firstWhere('id', $parentId);
                    @endphp
                    <div class="bg-blue-50 border border-blue-200 p-3 rounded-lg mb-4">
                        <p class="text-sm text-gray-600">Parent Process:</p>
                        <p class="font-semibold text-gray-900">{{ $parentProcess['name'] ?? 'N/A' }}</p>
                    </div>
                @endif
                
                <form wire:submit.prevent="createProcess">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Proses *</label>
                            <input type="text" wire:model="name" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                   required>
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea wire:model="description" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                                <select wire:model="department" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">Pilih Department</option>
                                    <option value="DOA">DOA</option>
                                    <option value="SK">SK</option>
                                    <option value="Umum">Umum</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Shape</label>
                                <select wire:model="shape" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="rectangle">Rectangle</option>
                                    <option value="circle">Circle</option>
                                    <option value="diamond">Diamond</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Position X</label>
                                <input type="number" wire:model="positionX" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Position Y</label>
                                <input type="number" wire:model="positionY" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Warna</label>
                                <input type="color" wire:model="color" 
                                       class="w-full h-10 border border-gray-300 rounded-lg">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" wire:click="closeModals" 
                                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- Edit Modal --}}
    @if($showEditModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="p-6">
                <h3 class="text-xl font-bold mb-4">Edit Proses</h3>
                
                <form wire:submit.prevent="updateProcess">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Proses *</label>
                            <input type="text" wire:model="name" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                   required>
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea wire:model="description" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                                <select wire:model="department" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="">Pilih Department</option>
                                    <option value="DOA">DOA</option>
                                    <option value="SK">SK</option>
                                    <option value="Umum">Umum</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Shape</label>
                                <select wire:model="shape" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="rectangle">Rectangle</option>
                                    <option value="circle">Circle</option>
                                    <option value="diamond">Diamond</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Warna</label>
                                <input type="color" wire:model="color" 
                                       class="w-full h-10 border border-gray-300 rounded-lg">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" wire:click="closeModals" 
                                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            Update
                        </button>
                        <button type="button" wire:click="deleteProcess" 
                                onclick="return confirm('Yakin ingin menghapus proses ini?')"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                            Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- Connection Modal --}}
    @if($showConnectionModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-lg w-full mx-4">
            <div class="p-6">
                <h3 class="text-xl font-bold mb-4">Buat Koneksi Proses</h3>
                
                @php
                    $fromProcess = collect($processes)->firstWhere('id', $connectionFromId);
                    $toProcess = collect($processes)->firstWhere('id', $connectionToId);
                @endphp
                
                <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-4">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <p class="text-sm text-gray-600">Dari:</p>
                            <p class="font-semibold text-gray-900">{{ $fromProcess['name'] ?? 'N/A' }}</p>
                        </div>
                        <div class="px-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </div>
                        <div class="flex-1 text-right">
                            <p class="text-sm text-gray-600">Ke:</p>
                            <p class="font-semibold text-gray-900">{{ $toProcess['name'] ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                
                <form wire:submit.prevent="createConnection">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Label (Opsional)</label>
                            <input type="text" wire:model="connectionLabel" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                   placeholder="Contoh: Input, Output, Proses, dll">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Garis</label>
                            <select wire:model="connectionLineType" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="solid">Solid (—)</option>
                                <option value="dashed">Dashed (- - -)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" wire:click="closeModals" 
                                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                            Buat Koneksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
// Global variables for drag state
let draggedNode = null;
let isDragging = false;
let startX = 0;
let startY = 0;
let initialLeft = 0;
let initialTop = 0;
let dragInitialized = false;
let resizeListenerAdded = false;

// Global function to update all connection lines
function updateFlowchartConnections() {
    const canvas = document.getElementById('flowchart-canvas');
    const svg = document.getElementById('connections-svg');
    
    if (!canvas || !svg) {
        console.warn('Canvas or SVG not found');
        return;
    }
    
    const lines = svg.querySelectorAll('.connection-line');
    const labels = svg.querySelectorAll('.connection-label');
    
    if (lines.length === 0) {
        return; // No connections to update
    }
    
    lines.forEach(line => {
        const fromId = line.getAttribute('data-from');
        const toId = line.getAttribute('data-to');
        
        if (!fromId || !toId) return; // Skip if missing data
        
        const fromNode = document.querySelector(`.process-node[data-id="${fromId}"]`);
        const toNode = document.querySelector(`.process-node[data-id="${toId}"]`);
        
        if (!fromNode || !toNode) return; // Skip if nodes don't exist
        
        // Use offsetLeft/offsetTop for actual position (not scaled)
        const fromLeft = parseFloat(fromNode.style.left) || fromNode.offsetLeft;
        const fromTop = parseFloat(fromNode.style.top) || fromNode.offsetTop;
        const fromWidth = fromNode.offsetWidth;
        const fromHeight = fromNode.offsetHeight;
        
        const toLeft = parseFloat(toNode.style.left) || toNode.offsetLeft;
        const toTop = parseFloat(toNode.style.top) || toNode.offsetTop;
        const toWidth = toNode.offsetWidth;
        const toHeight = toNode.offsetHeight;
        
        // Count all connections FROM this source node
        const allFromLines = svg.querySelectorAll(`.connection-line[data-from="${fromId}"]`);
        const fromConnectionIndex = Array.from(allFromLines).indexOf(line);
        const fromConnectionCount = allFromLines.length;
        
        // Count all connections TO this target node
        const allToLines = svg.querySelectorAll(`.connection-line[data-to="${toId}"]`);
        const toConnectionIndex = Array.from(allToLines).indexOf(line);
        const toConnectionCount = allToLines.length;
        
        // Check for reverse connection (dual connection) early
        const reverseLines = svg.querySelectorAll(`.connection-line[data-from="${toId}"][data-to="${fromId}"]`);
        const hasReverseConnection = reverseLines.length > 0;
        
        // Calculate center points using actual positions (needed for bi-directional offset)
        const x1Center = fromLeft + fromWidth / 2;
        const y1Center = fromTop + fromHeight / 2;
        const x2Center = toLeft + toWidth / 2;
        const y2Center = toTop + toHeight / 2;
        
        // Calculate attachment point offsets
        let fromAttachOffset = fromConnectionCount > 1 ? 
            (fromConnectionIndex - (fromConnectionCount - 1) / 2) * 20 : 0;
        let toAttachOffset = toConnectionCount > 1 ? 
            (toConnectionIndex - (toConnectionCount - 1) / 2) * 20 : 0;
        
        // For bi-directional connections, zero out attachment offsets to prevent merging
        if (hasReverseConnection) {
            // Instead, apply offset directly to edge calculations
            const biDirectionalOffset = 15; // Offset on the box edge itself
            fromAttachOffset = (x2Center > x1Center) ? biDirectionalOffset : -biDirectionalOffset;
            toAttachOffset = (x2Center > x1Center) ? biDirectionalOffset : -biDirectionalOffset;
        }
            
        // Calculate direction vector
        const dx = x2Center - x1Center;
        const dy = y2Center - y1Center;
        const distance = Math.sqrt(dx * dx + dy * dy);
        
        let x1, y1, x2, y2;
        
        if (distance > 0) {
            // Normalize direction vector
            const ndx = dx / distance;
            const ndy = dy / distance;
            
            // Add significant padding to prevent arrow overlap with boxes
            const padding = 15; // Reduced padding for cleaner arrows
            
            // Calculate edge points for start node with attachment offset
            if (Math.abs(ndx) > Math.abs(ndy)) {
                // Horizontal direction dominates
                if (ndx > 0) {
                    // Going right
                    x1 = x1Center + (fromWidth / 2) + padding;
                    y1 = y1Center + fromAttachOffset;
                } else {
                    // Going left
                    x1 = x1Center - (fromWidth / 2) - padding;
                    y1 = y1Center + fromAttachOffset;
                }
            } else {
                // Vertical direction dominates
                if (ndy > 0) {
                    // Going down
                    x1 = x1Center + fromAttachOffset;
                    y1 = y1Center + (fromHeight / 2) + padding;
                } else {
                    // Going up
                    x1 = x1Center + fromAttachOffset;
                    y1 = y1Center - (fromHeight / 2) - padding;
                }
            }
            
            // Calculate edge points for end node with attachment offset
            if (Math.abs(ndx) > Math.abs(ndy)) {
                // Horizontal direction dominates
                if (ndx > 0) {
                    // Arriving from left
                    x2 = x2Center - (toWidth / 2) - padding;
                    y2 = y2Center + toAttachOffset;
                } else {
                    // Arriving from right
                    x2 = x2Center + (toWidth / 2) + padding;
                    y2 = y2Center + toAttachOffset;
                }
            } else {
                // Vertical direction dominates
                if (ndy > 0) {
                    // Arriving from top
                    x2 = x2Center + toAttachOffset;
                    y2 = y2Center - (toHeight / 2) - padding;
                } else {
                    // Arriving from bottom
                    x2 = x2Center + toAttachOffset;
                    y2 = y2Center + (toHeight / 2) + padding;
                }
            }
        } else {
            // Same position (shouldn't happen)
            x1 = x1Center;
            y1 = y1Center;
            x2 = x2Center;
            y2 = y2Center;
        }
        
        // Use orthogonal routing for clean flowchart arrows
        const pathDx = x2 - x1;
        const pathDy = y2 - y1;
        
        // Count arrows between same nodes for route offset
        const connectionId = line.getAttribute('data-connection-id') || '0';
        const allSimilarLines = svg.querySelectorAll(`.connection-line[data-from="${fromId}"][data-to="${toId}"]`);
        const arrowIndex = Array.from(allSimilarLines).indexOf(line);
        const sameRouteCount = allSimilarLines.length;
        
        // Calculate route offset based on whether there are multiple arrows or bi-directional
        const baseOffset = 40;
        let routeOffset;
        if (hasReverseConnection) {
            // Don't use route offset for bi-directional - already handled by attachment offset
            routeOffset = 0;
        } else {
            // For multiple arrows in same direction, spread them
            routeOffset = sameRouteCount > 1 ? (arrowIndex - (sameRouteCount - 1) / 2) * baseOffset : 0;
        }
        
        let pathData;
        if (Math.abs(pathDx) < 20 && Math.abs(pathDy) > 20) {
            // Straight vertical with route offset (horizontal separation)
            const x1Offset = x1 + routeOffset;
            const x2Offset = x2 + routeOffset;
            pathData = `M ${x1Offset} ${y1} L ${x2Offset} ${y2}`;
        } else if (Math.abs(pathDy) < 20 && Math.abs(pathDx) > 20) {
            // Straight horizontal with route offset (vertical separation)
            const y1Offset = y1 + routeOffset;
            const y2Offset = y2 + routeOffset;
            pathData = `M ${x1} ${y1Offset} L ${x2} ${y2Offset}`;
        } else {
            // Standard orthogonal routing with route offset
            const midX = x1 + (pathDx / 2);
            const midY = y1 + (pathDy / 2);
            
            // For horizontal arrows, offset vertically; for vertical arrows, offset horizontally
            if (Math.abs(pathDx) > Math.abs(pathDy)) {
                // Horizontal-dominant arrow - offset vertically
                const midYOffset = midY + routeOffset;
                pathData = `M ${x1} ${y1} L ${midX} ${y1} L ${midX} ${y2} L ${x2} ${y2}`;
            } else {
                // Vertical-dominant arrow - offset horizontally
                const midXOffset = midX + routeOffset;
                pathData = `M ${x1} ${y1} L ${midXOffset} ${y1} L ${midXOffset} ${y2} L ${x2} ${y2}`;
            }
        }
        
        line.setAttribute('d', pathData);
    });
    
    // Update label positions and delete buttons
    labels.forEach(label => {
        const prevPath = label.previousElementSibling;
        const nextSibling = label.nextElementSibling;
        
        if (prevPath && prevPath.tagName === 'path') {
            const dAttr = prevPath.getAttribute('d');
            if (dAttr) {
                // Parse the path to get start and end points
                const matches = dAttr.match(/M\s*([\d.\-]+)\s+([\d.\-]+).*\s+([\d.\-]+)\s+([\d.\-]+)$/);
                if (matches) {
                    const x1 = parseFloat(matches[1]);
                    const y1 = parseFloat(matches[2]);
                    const x2 = parseFloat(matches[3]);
                    const y2 = parseFloat(matches[4]);
                    
                    const midX = (x1 + x2) / 2;
                    const midY = (y1 + y2) / 2;
                    
                    label.setAttribute('x', midX);
                    label.setAttribute('y', midY - 5);
                    
                    // Update delete button position if it exists
                    if (nextSibling && nextSibling.classList && nextSibling.classList.contains('connection-delete')) {
                        const circle = nextSibling.querySelector('circle');
                        const lines = nextSibling.querySelectorAll('line');
                        
                        if (circle) {
                            circle.setAttribute('cx', midX);
                            circle.setAttribute('cy', midY + 15);
                            
                            // Update X icon lines
                            if (lines.length >= 2) {
                                lines[0].setAttribute('x1', midX - 4);
                                lines[0].setAttribute('y1', midY + 11);
                                lines[0].setAttribute('x2', midX + 4);
                                lines[0].setAttribute('y2', midY + 19);
                                
                                lines[1].setAttribute('x1', midX + 4);
                                lines[1].setAttribute('y1', midY + 11);
                                lines[1].setAttribute('x2', midX - 4);
                                lines[1].setAttribute('y2', midY + 19);
                            }
                        }
                    }
                }
            }
        }
    });
}

function initFlowchart() {
    const canvas = document.getElementById('flowchart-canvas');
    
    if (!canvas) return;
    
    // Add admin-movable class to process nodes if user is admin
    @if($user->isAdmin())
        const nodes = canvas.querySelectorAll('.process-node:not(.connection-mode)');
        nodes.forEach(node => {
            node.classList.add('admin-movable');
        });
    @endif
    
    // Wait for Livewire to finish rendering before updating connections
    // Force reflow before updating
    setTimeout(() => {
        const svg = document.getElementById('connections-svg');
        if (svg) void svg.offsetHeight; // Force reflow
        updateFlowchartConnections();
    }, 50);
    
    setTimeout(() => {
        updateFlowchartConnections();
    }, 150);
    
    setTimeout(() => {
        updateFlowchartConnections();
    }, 400);    // Enable drag for admin users
    const isAdmin = {{ $user->isAdmin() ? 'true' : 'false' }};
    const connectionMode = {{ $connectionMode ? 'true' : 'false' }};
    
    if (!isAdmin || connectionMode) return;  // Disable drag in connection mode
    
    // Use event delegation - attach listeners to canvas only once
    if (!dragInitialized) {
        dragInitialized = true;
        
        // Mousedown on canvas (event delegation)
        canvas.addEventListener('mousedown', function(e) {
            // Find the closest process-node parent
            let node = e.target.closest('.process-node');
            if (!node) return;
            
            // Don't start drag if clicking on a button or link (or any child element within them)
            let targetElement = e.target;
            while (targetElement && targetElement !== node) {
                if (targetElement.tagName === 'BUTTON' || targetElement.tagName === 'A') {
                    return;
                }
                targetElement = targetElement.parentElement;
            }
            
            e.preventDefault();
            isDragging = false;
            draggedNode = node;
            
            const canvasRect = canvas.getBoundingClientRect();
            startX = e.clientX;
            startY = e.clientY;
            
            // Get current position
            initialLeft = parseInt(node.style.left) || 0;
            initialTop = parseInt(node.style.top) || 0;
            
            draggedNode.style.zIndex = '1000';
            draggedNode.classList.add('dragging');
            
            // Add overlay to prevent text selection
            const overlay = document.createElement('div');
            overlay.id = 'drag-overlay';
            overlay.style.cssText = 'position: fixed; inset: 0; z-index: 999; cursor: grabbing;';
            document.body.appendChild(overlay);
        });
        
        // Mousemove on document
        document.addEventListener('mousemove', function(e) {
            if (!draggedNode) return;
            
            const deltaX = e.clientX - startX;
            const deltaY = e.clientY - startY;
            
            // Consider it dragging if moved more than 5px
            if (Math.abs(deltaX) > 5 || Math.abs(deltaY) > 5) {
                isDragging = true;
            }
            
            if (!isDragging) return;
            
            e.preventDefault();
            
            // Account for zoom level when calculating new position
            let newLeft = initialLeft + (deltaX / currentZoom);
            let newTop = initialTop + (deltaY / currentZoom);
            
            // Allow boxes to be placed anywhere with minimal bounds checking
            // Just prevent negative positions
            const padding = 20;
            
            newLeft = Math.max(padding, newLeft);
            newTop = Math.max(padding, newTop);
            
            draggedNode.style.left = newLeft + 'px';
            draggedNode.style.top = newTop + 'px';
            
            // Update connections in real-time
            updateFlowchartConnections();
        });
        
        // Mouseup on document
        document.addEventListener('mouseup', function(e) {
            if (!draggedNode) return;
            
            const overlay = document.getElementById('drag-overlay');
            if (overlay) overlay.remove();
            
            if (isDragging) {
                const nodeId = draggedNode.dataset.id;
                const x = parseInt(draggedNode.style.left);
                const y = parseInt(draggedNode.style.top);
                
                // Call Livewire method to save position (without re-rendering)
                @this.call('updatePosition', nodeId, x, y);
            }
            
            if (draggedNode) {
                draggedNode.style.zIndex = '10';
                draggedNode.classList.remove('dragging');
            }
            
            draggedNode = null;
            isDragging = false;
        });
        
        // Update connections on window resize - only add once
        if (!resizeListenerAdded) {
            resizeListenerAdded = true;
            window.addEventListener('resize', updateFlowchartConnections);
            
            // Add scroll event listener to canvas wrapper for arrow updates
            const canvasWrapper = document.getElementById('canvas-wrapper');
            if (canvasWrapper) {
                canvasWrapper.addEventListener('scroll', function() {
                    updateFlowchartConnections();
                });
            }
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    initFlowchart();
    
    // Force a reflow to ensure all boxes have calculated their final heights
    const nodes = document.querySelectorAll('.process-node');
    nodes.forEach(node => {
        // Force browser to recalculate layout
        void node.offsetHeight;
    });
    
    // Initial connection updates with progressive delays and immediate first update
    updateFlowchartConnections(); // Immediate first call
    setTimeout(updateFlowchartConnections, 50);
    setTimeout(updateFlowchartConnections, 150);
    setTimeout(updateFlowchartConnections, 400);
    setTimeout(updateFlowchartConnections, 800);
    setTimeout(updateFlowchartConnections, 1500);
    
    // Restore saved view state after a short delay to ensure Livewire is ready
    setTimeout(function() {
        const savedLevel = localStorage.getItem('flowchart_currentLevel');
        
        if (savedLevel && savedLevel !== 'all') {
            // Use Livewire to change the level
            const selectElement = document.querySelector('select[wire\\:model="currentLevel"]');
            if (selectElement && selectElement.value !== savedLevel) {
                @this.set('currentLevel', savedLevel);
                @this.call('changeLevel');
            }
        }
    }, 100);
});

// Re-initialize after Livewire updates
document.addEventListener('livewire:load', function() {
    Livewire.hook('message.processed', (message, component) => {
        initFlowchart();
        
        // Force reflow before updating connections
        const nodes = document.querySelectorAll('.process-node');
        nodes.forEach(node => {
            void node.offsetHeight;
        });
        
        // Update connections after Livewire update with progressive delays
        updateFlowchartConnections(); // Immediate
        setTimeout(updateFlowchartConnections, 50);
        setTimeout(updateFlowchartConnections, 100);
        setTimeout(updateFlowchartConnections, 300);
        setTimeout(updateFlowchartConnections, 600);
        setTimeout(updateFlowchartConnections, 1200);
    });
});

// Listen for saveFlowchartState event from Livewire
window.addEventListener('saveFlowchartState', function(event) {
    if (event.detail && event.detail.level !== undefined) {
        localStorage.setItem('flowchart_currentLevel', event.detail.level);
        if (event.detail.parentId !== undefined) {
            localStorage.setItem('flowchart_parentId', event.detail.parentId);
        }
    }
});

// Zoom functionality
let currentZoom = 1;
const zoomStep = 0.1;
const minZoom = 0.5;
const maxZoom = 2;

function zoomIn() {
    if (currentZoom < maxZoom) {
        currentZoom += zoomStep;
        applyZoom();
    }
}

function zoomOut() {
    if (currentZoom > minZoom) {
        currentZoom -= zoomStep;
        applyZoom();
    }
}

function resetZoom() {
    currentZoom = 1;
    applyZoom();
}

function applyZoom() {
    const canvas = document.getElementById('flowchart-canvas');
    const wrapper = document.getElementById('canvas-wrapper');
    const svg = document.getElementById('connections-svg');
    if (canvas && wrapper) {
        canvas.style.transform = `scale(${currentZoom})`;
        
        // Adjust wrapper to accommodate zoomed canvas
        // When zoomed out, the visual size is smaller but we want more space
        // When zoomed in, the visual size is larger
        const baseWidth = 1200;
        const baseHeight = 600;
        
        // Set canvas dimensions based on zoom - inverse relationship
        // When zoom is 0.5 (zoomed out), canvas should be 2x bigger to have more space
        const scaledWidth = baseWidth / currentZoom;
        const scaledHeight = baseHeight / currentZoom;
        
        canvas.style.minWidth = `${scaledWidth}px`;
        canvas.style.minHeight = `${scaledHeight}px`;
        
        // Update SVG viewBox to cover entire canvas area
        if (svg) {
            svg.setAttribute('viewBox', `0 0 ${scaledWidth} ${scaledHeight}`);
            svg.style.width = '100%';
            svg.style.height = '100%';
        }
        
        // Update arrow connections after zoom change
        setTimeout(updateFlowchartConnections, 50);
        setTimeout(updateFlowchartConnections, 150);
    }
}
</script>
@endpush
