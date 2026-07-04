<!DOCTYPE html>
<html>
<head>
    <title>Livewire Test</title>
    @livewireStyles
</head>
<body>
    <h1>Livewire Component Test</h1>
    
    <h2>Test Component</h2>
    @livewire('test-component')
    
    <h2>Business Process Flowchart Component</h2>
    @livewire('business-process-flowchart', ['level' => 0, 'parentId' => null])
    
    @livewireScripts
</body>
</html>
