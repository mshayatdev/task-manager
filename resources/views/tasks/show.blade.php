<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Task Detail</h2>
            <a href="{{ route('tasks.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Back to Tasks</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-start mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h3>
                    <div class="flex gap-2">
                        @can('update', $task)
                        <a href="{{ route('tasks.edit', $task->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm">Edit</a>
                        @endcan
                        @can('delete', $task)
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                              onsubmit="return confirm('Delete karna chahte ho?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-sm">Delete</button>
                        </form>
                        @endcan
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Status</p>
                        @php $statusColors = ['pending'=>'yellow','in_progress'=>'blue','completed'=>'green']; @endphp
                        <span class="mt-1 px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-{{ $statusColors[$task->status] ?? 'gray' }}-100 text-{{ $statusColors[$task->status] ?? 'gray' }}-800">
                            {{ ucfirst(str_replace('_',' ',$task->status)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Priority</p>
                        @php $priColors = ['low'=>'green','medium'=>'yellow','high'=>'red']; @endphp
                        <span class="mt-1 px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-{{ $priColors[$task->priority] ?? 'gray' }}-100 text-{{ $priColors[$task->priority] ?? 'gray' }}-800">
                            {{ ucfirst($task->priority) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Assigned To</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $task->assignedTo?->name ?? 'Unassigned' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Created By</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $task->createdBy?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Due Date</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $task->due_date ? $task->due_date->format('d M Y') : 'No deadline' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Created At</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $task->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>

                @if($task->description)
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase mb-2">Description</p>
                    <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 whitespace-pre-wrap">{{ $task->description }}</div>
                </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
