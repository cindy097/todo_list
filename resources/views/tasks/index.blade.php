@extends('layouts.app')

@section('content')

<div class="mb-8">

    <!-- Back Button -->
    <a href="{{ route('todolists.index') }}" 
        class="text-blue-600 font-medium hover:underline">
        ← Back to Lists
    </a>

    <!-- Header -->
    <div class="flex items-center justify-between mt-4">
        <h1 class="text-3xl font-bold text-gray-800">
            {{ $todolist->title }}
        </h1>

        <!-- Add Task Button -->
        <button 
            onclick="document.getElementById('addTask').showModal()"
            class="px-5 py-2.5 rounded-full font-semibold text-white 
                bg-gradient-to-r from-violet-500 to-blue-500 
                shadow-md hover:opacity-90 transition">
            + Add Task
        </button>
    </div>

    <!-- Description -->
    @if($todolist->description)
    <p class="text-gray-600 mt-2">{{ $todolist->description }}</p>
    @endif

</div>


<!-- TASK GRID -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- TODO COLUMN -->
    <div>
        <h2 class="text-xl font-semibold mb-3 text-gray-800">To Do</h2>

        <div id="todoColumn" class="space-y-4 bg-gray-50 p-4 rounded-xl min-h-[300px]"
             data-status="todo" data-list-id="{{ $todolist->id }}">

            @foreach ($tasks->where('status', 'todo') as $task)
                @include('tasks.partials.card', ['task' => $task])
            @endforeach

        </div>
    </div>

    <!-- IN PROGRESS COLUMN -->
    <div>
        <h2 class="text-xl font-semibold mb-3 text-gray-800">In Progress</h2>

        <div id="inprogressColumn" class="space-y-4 bg-gray-50 p-4 rounded-xl min-h-[300px]"
             data-status="in_progress" data-list-id="{{ $todolist->id }}">

            @foreach ($tasks->where('status', 'in_progress') as $task)
                @include('tasks.partials.card', ['task' => $task])
            @endforeach

        </div>
    </div>

    <!-- DONE COLUMN -->
    <div>
        <h2 class="text-xl font-semibold mb-3 text-gray-800">Done</h2>

        <div id="doneColumn" class="space-y-4 bg-gray-50 p-4 rounded-xl min-h-[300px]"
             data-status="done" data-list-id="{{ $todolist->id }}">

            @foreach ($tasks->where('status', 'done') as $task)
                @include('tasks.partials.card', ['task' => $task])
            @endforeach

        </div>
    </div>

</div>



<!-- MODAL: Add Task -->
<dialog id="addTask" class="rounded-2xl backdrop:bg-black/30 p-0">
    <form method="POST" action="{{ route('todolists.tasks.store', $todolist->id) }}" 
          class="p-6 w-80 space-y-4">
        @csrf

        <h2 class="text-xl font-semibold">Create Task</h2>

        <input name="title" type="text" placeholder="Task name" required
               class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500">

        <textarea name="description" placeholder="Description (optional)"
                  class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500"></textarea>

        <select name="priority" class="w-full border rounded-lg px-3 py-2">
            <option value="low">Low priority</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
        </select>

        <input name="deadline" type="date" 
               class="w-full border rounded-lg px-3 py-2">

        <div class="flex justify-end gap-3">
            <button type="button" onclick="addTask.close()" 
                    class="px-4 py-2 rounded-lg bg-gray-200">
                Cancel
            </button>

            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">
                Save
            </button>
        </div>
    </form>
</dialog>




<!-- MODAL: Edit Task -->
<dialog id="editTask" class="rounded-2xl backdrop:bg-black/30 p-0">
    <form method="POST" id="editTaskForm" class="p-6 w-80 space-y-4">
        @csrf
        @method('PUT')

        <h2 class="text-xl font-semibold">Edit Task</h2>

        <input id="task_title" name="title" type="text" required
               class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500">

        <textarea id="task_description" name="description"
                  class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500"></textarea>

        <select id="task_status" name="status"
                class="w-full border rounded-lg px-3 py-2">
            <option value="todo">To Do</option>
            <option value="in_progress">In Progress</option>
            <option value="done">Done</option>
        </select>

        <select id="task_priority" name="priority"
                class="w-full border rounded-lg px-3 py-2">
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>

        <input id="task_deadline" name="deadline" type="date" 
               class="w-full border rounded-lg px-3 py-2">

        <div class="flex justify-end gap-3">
            <button type="button" onclick="editTask.close()" 
                    class="px-4 py-2 rounded-lg bg-gray-200">
                Cancel
            </button>

            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">
                Update
            </button>
        </div>
    </form>
</dialog>


<script>
function openEditTask(id, title, description, status, priority, deadline) {
    document.getElementById('task_title').value = title;
    document.getElementById('task_description').value = description;
    document.getElementById('task_status').value = status;
    document.getElementById('task_priority').value = priority;
    document.getElementById('task_deadline').value = deadline;

    document.getElementById('editTaskForm').action = `/todolists/{{ $todolist->id }}/tasks/${id}`;

    document.getElementById('editTask').showModal();
}
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    
    const taskContainer = document.getElementById("taskContainer");
    const listId = taskContainer.dataset.listId;

    Sortable.create(taskContainer, {
        animation: 150,
        ghostClass: 'opacity-50',
        onEnd: function () {
            let order = [];
            taskContainer.querySelectorAll("[data-task-id]").forEach((el, index) => {
                order.push({
                    id: el.dataset.taskId,
                    position: index
                });
            });

            // Kirim ke backend
            fetch(`/todolists/${listId}/tasks/reorder`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order })
            });
        }
    });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {

    const columns = ["todoColumn", "inprogressColumn", "doneColumn"];

    columns.forEach(colId => {
        let column = document.getElementById(colId);

        Sortable.create(column, {
            group: "kanban",
            animation: 150,
            ghostClass: "opacity-50",
            onEnd: function (evt) {

                let newStatus = column.dataset.status;
                let listId = column.dataset.listId;

                let order = [];
                column.querySelectorAll("[data-task-id]").forEach((el, index) => {
                    order.push({
                        id: el.dataset.taskId,
                        status: newStatus,
                        position: index
                    });
                });

                fetch(`/todolists/${listId}/tasks/reorder-status`, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ order })
                });
            }
        });
    });

});
</script>

@endsection
