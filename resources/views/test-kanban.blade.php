@extends('layouts.app')

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

<style>
.test-card { 
    background:white; 
    border:1px solid #ccc; 
    padding:10px; 
    border-radius:8px;
    cursor:grab;
}
</style>

<h1 class="text-2xl font-bold mb-4">Test Kanban</h1>

<div class="grid grid-cols-3 gap-4">
    <div id="col1" class="p-4 bg-gray-100 rounded-lg min-h-[200px]">
        <div class="test-card" data-id="1">Task 1</div>
        <div class="test-card" data-id="2">Task 2</div>
    </div>

    <div id="col2" class="p-4 bg-gray-100 rounded-lg min-h-[200px]">
        <div class="test-card" data-id="3">Task 3</div>
    </div>

    <div id="col3" class="p-4 bg-gray-100 rounded-lg min-h-[200px]">
        <div class="test-card" data-id="4">Task 4</div>
    </div>
</div>

<script>
['col1','col2','col3'].forEach(id=>{
    new Sortable(document.getElementById(id),{
        group:'test',
        animation:150
    })
});
</script>
@endsection
