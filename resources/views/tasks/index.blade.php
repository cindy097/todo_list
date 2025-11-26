
@extends('layouts.app')

@section('content')

<div class="mb-8">
    <a href="{{ route('todolists.index') }}" class="text-blue-600 font-medium hover:underline">
        ← Back to Lists
    </a>

    <div class="flex items-center justify-between mt-4">
        <h1 class="text-3xl font-bold text-gray-800">{{ $todolist->title }}</h1>

        <button onclick="openModal('addTaskModal')"
            class="px-5 py-2.5 rounded-full font-semibold text-white 
                   bg-gradient-to-r from-violet-500 to-blue-500 
                   shadow-md hover:opacity-90 transition">
            + Add Task
        </button>
    </div>

    @if($todolist->description)
        <p class="text-gray-600 mt-2">{{ $todolist->description }}</p>
    @endif
</div>

<!-- KANBAN -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div>
        <h2 class="text-xl font-semibold mb-3">To Do</h2>
        <div id="todoColumn" class="kanban-column space-y-4 bg-gray-50 p-4 rounded-xl min-h-[300px]"
             data-status="todo" data-list-id="{{ $todolist->id }}">
            @foreach($tasks->where('status','todo')->sortBy('position') as $task)
                @include('tasks.partials.card', ['task'=>$task])
            @endforeach
        </div>
    </div>

    <div>
        <h2 class="text-xl font-semibold mb-3">In Progress</h2>
        <div id="inprogressColumn" class="kanban-column space-y-4 bg-gray-50 p-4 rounded-xl min-h-[300px]"
             data-status="in_progress" data-list-id="{{ $todolist->id }}">
            @foreach($tasks->where('status','in_progress')->sortBy('position') as $task)
                @include('tasks.partials.card', ['task'=>$task])
            @endforeach
        </div>
    </div>

    <div>
        <h2 class="text-xl font-semibold mb-3">Done</h2>
        <div id="doneColumn" class="kanban-column space-y-4 bg-gray-50 p-4 rounded-xl min-h-[300px]"
             data-status="done" data-list-id="{{ $todolist->id }}">
            @foreach($tasks->where('status','done')->sortBy('position') as $task)
                @include('tasks.partials.card', ['task'=>$task])
            @endforeach
        </div>
    </div>

</div>


<!-- ADD MODAL -->
<div id="addTaskModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center hidden">
    <div class="bg-white max-w-md w-full rounded-2xl shadow-xl p-6 space-y-4">
        <h2 class="text-xl font-semibold">Create Task</h2>

        <form method="POST" action="{{ route('todolists.tasks.store', $todolist->id) }}" class="space-y-4">
            @csrf

            <input name="title" placeholder="Task name" required
                   class="w-full border rounded-lg px-3 py-2">

            <textarea name="description" placeholder="Description (optional)"
                      class="w-full border rounded-lg px-3 py-2"></textarea>

            <select name="priority" class="w-full border rounded-lg px-3 py-2">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>

            <input type="date" name="deadline" class="w-full border rounded-lg px-3 py-2">

            <div class="flex justify-end gap-3">
                <button onclick="closeModal('addTaskModal')" type="button" class="px-4 py-2 bg-gray-200 rounded-lg">Cancel</button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">Save</button>
            </div>
        </form>
    </div>
</div>


<!-- EDIT MODAL -->
<div id="editTaskModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center hidden">
    <div class="bg-white max-w-md w-full rounded-2xl shadow-xl p-6 space-y-4">
        <h2 class="text-xl font-semibold">Edit Task</h2>

        <form method="POST" id="editTaskForm" class="space-y-4">
            @csrf
            @method('PUT')

            <input id="task_title" name="title" required class="w-full border rounded-lg px-3 py-2">
            <textarea id="task_description" name="description" class="w-full border rounded-lg px-3 py-2"></textarea>

            <select id="task_status" name="status" class="w-full border rounded-lg px-3 py-2">
                <option value="todo">To Do</option>
                <option value="in_progress">In Progress</option>
                <option value="done">Done</option>
            </select>

            <select id="task_priority" name="priority" class="w-full border rounded-lg px-3 py-2">
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>

            <input id="task_deadline" type="date" name="deadline" class="w-full border rounded-lg px-3 py-2">

            <div class="flex justify-end gap-3">
                <button onclick="closeModal('editTaskModal')" type="button" class="px-4 py-2 bg-gray-200 rounded-lg">Cancel</button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">Update</button>
            </div>
        </form>
    </div>
</div>


<!-- SortableJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

<script>
function openModal(id){ document.getElementById(id).classList.remove('hidden'); }
function closeModal(id){ document.getElementById(id).classList.add('hidden'); }

function openEditTask(id, title, description, status, priority, deadline){
    document.getElementById('task_title').value = title ?? '';
    document.getElementById('task_description').value = description ?? '';
    document.getElementById('task_status').value = status ?? 'todo';
    document.getElementById('task_priority').value = priority ?? 'medium';
    document.getElementById('task_deadline').value = deadline ?? '';

    document.getElementById('editTaskForm').action =
        "/todolists/{{ $todolist->id }}/tasks/" + id;

    openModal('editTaskModal');
}
</script>


<!-- SORTABLE KANBAN -->
<script>
document.addEventListener('DOMContentLoaded', () => {

    const columns = document.querySelectorAll('.kanban-column');

    columns.forEach(col => {
        Sortable.create(col, {
            group: 'kanban',
            animation: 150,
            ghostClass: 'opacity-50',

            // cegah tombol Edit/Delete ikut drag
            filter: ".edit-btn, .delete-btn",
            preventOnFilter: false,

            onAdd(evt) {
                updateTaskPosition(evt);
            },
            onUpdate(evt) {
                updateTaskPosition(evt);
            }
        });
    });

});
</script>

<script>
function updateTaskPosition(evt) {
    const item = evt.item;
    const taskId = item.dataset.taskId;

    const newStatus = evt.to.dataset.status;
    const listId = evt.to.dataset.listId;

    // hitung posisi baru
    const newPosition = [...evt.to.children].indexOf(item);

    fetch(`/todolists/${listId}/tasks/${taskId}/reorder`, {
        method: 'POST',
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            status: newStatus,
            position: newPosition
        })
    });
}
</script>

@endsection
