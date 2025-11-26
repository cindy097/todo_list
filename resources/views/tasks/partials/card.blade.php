<div class="task-card rounded-xl p-4 bg-white border border-gray-200 shadow 
            hover:shadow-lg transition cursor-grab"
     data-task-id="{{ $task->id }}">

    <h3 class="text-lg font-semibold text-gray-800">{{ $task->title }}</h3>

    @if($task->description)
        <p class="text-gray-600 text-sm mt-1">{{ $task->description }}</p>
    @endif

    <div class="mt-3 flex flex-wrap gap-2">

        <span class="px-2 py-1 text-xs rounded-full 
            @if($task->priority == 'low') bg-teal-100 text-teal-700
            @elseif($task->priority == 'medium') bg-amber-100 text-amber-700
            @else bg-rose-100 text-rose-700 @endif">
            {{ ucfirst($task->priority) }}
        </span>

        @if($task->deadline)
            <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-700">
                {{ \Carbon\Carbon::parse($task->deadline)->format('d M') }}
            </span>
        @endif
    </div>

    <div class="flex justify-end gap-3 mt-4">

        <!-- EDIT BUTTON: FIXED -->
        <button 
            onclick="openEditTask({{ $task->id }}, '{{ $task->title }}', '{{ $task->description }}', '{{ $task->status }}', '{{ $task->priority }}', '{{ $task->deadline }}')"
            class="text-yellow-600 text-sm font-medium hover:underline">
            Edit
        </button>



        <!-- DELETE -->
        <form action="{{ route('todolists.tasks.destroy', [$task->todo_list_id, $task->id]) }}"
              method="POST" onsubmit="return confirm('Hapus task?')">
            @csrf
            @method('DELETE')
        <button class="delete-btn text-red-600 text-sm font-medium hover:underline pointer-events-auto">
        Delete
        </button>


        </form>
    </div>

</div>
