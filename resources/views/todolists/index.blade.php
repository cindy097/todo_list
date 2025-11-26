@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-white px-6 py-10">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            My To-Do Lists
        </h1>

        <!-- Button Tambah List -->
        <button 
            onclick="openModal('addListModal')"
            class="px-5 py-2.5 rounded-full font-semibold text-white 
                bg-gradient-to-r from-violet-500 to-blue-500 
                shadow-md hover:opacity-90 transition">
            + Add New List
        </button>
    </div>


    <!-- Grid List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($lists as $list)
        <div class="rounded-2xl p-5 bg-white border border-gray-200 shadow hover:shadow-lg transition">

            <!-- Warna mini indicator -->
            <div class="w-3 h-3 rounded-full mb-3"
                style="background-color: {{ ['#8B5CF6','#0EA5E9','#22C55E','#F59E0B','#EC4899'][$list->id % 5] }};">
            </div>

            <!-- Nama List -->
            <h2 class="text-xl font-semibold text-gray-800 mb-2">
                {{ $list->title }}
            </h2>

            <!-- Deskripsi -->
            @if($list->description)
                <p class="text-gray-600 text-sm mb-4">
                    {{ $list->description }}
                </p>
            @endif

            <!-- Status -->
            <span class="inline-block text-xs px-3 py-1 rounded-full 
                {{ $list->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                {{ ucfirst($list->status) }}
            </span>

            <!-- Buttons -->
            <div class="flex items-center justify-between mt-5">
                
                <!-- Open tasks -->
                <a href="{{ route('todolists.tasks.index', $list->id) }}" 
                    class="text-blue-600 font-medium hover:underline">
                    Open
                </a>

                <!-- Edit -->
                <button 
                    onclick="openEditList({{ $list->id }}, '{{ $list->title }}', '{{ $list->description }}', '{{ $list->status }}')"
                    class="text-yellow-600 font-medium hover:underline">
                    Edit
                </button>

                <!-- Delete -->
                <form action="{{ route('todolists.destroy', $list->id) }}" method="POST" 
                      onsubmit="return confirm('Hapus list ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 font-medium hover:underline">
                        Delete
                    </button>
                </form>
            </div>

        </div>
        @endforeach

    </div>
</div>



<!-- ===================================================== -->
<!--                    ADD LIST MODAL                     -->
<!-- ===================================================== -->

<div id="addListModal"
     class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 hidden">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6 space-y-4">

        <h2 class="text-xl font-semibold">Create New List</h2>

        <form method="POST" action="{{ route('todolists.store') }}" class="space-y-4">
            @csrf

            <input name="title" type="text" placeholder="List name" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">

            <textarea name="description" placeholder="Description (optional)"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"></textarea>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('addListModal')" 
                    class="px-4 py-2 rounded-lg bg-gray-200">Cancel</button>

                <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">
                    Save
                </button>
            </div>
        </form>

    </div>
</div>



<!-- ===================================================== -->
<!--                    EDIT LIST MODAL                    -->
<!-- ===================================================== -->

<div id="editListModal"
     class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 hidden">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6 space-y-4">
        
        <h2 class="text-xl font-semibold">Edit List</h2>

        <form method="POST" id="editListForm" class="space-y-4">
            @csrf
            @method('PUT')

            <input id="edit_title" name="title" type="text" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">

            <textarea id="edit_description" name="description"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"></textarea>

            <select id="edit_status" name="status"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="active">Active</option>
                <option value="archived">Archived</option>
            </select>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('editListModal')" 
                    class="px-4 py-2 rounded-lg bg-gray-200">Cancel</button>

                <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">
                    Update
                </button>
            </div>

        </form>

    </div>
</div>



<!-- ===================================================== -->
<!--                        SCRIPT                         -->
<!-- ===================================================== -->

<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}

// buka modal edit
function openEditList(id, title, description, status) {
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_description').value = description ?? '';
    document.getElementById('edit_status').value = status;

    document.getElementById('editListForm').action = `/todolists/${id}`;

    openModal('editListModal');
}
</script>

@endsection
