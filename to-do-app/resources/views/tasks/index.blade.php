@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-4xl font-bold text-gray-800 mb-2">My Tasks</h2>
            <p class="text-gray-600">{{ $tasks->count() }} {{ $tasks->count() === 1 ? 'task' : 'tasks' }} in total</p>
        </div>
        <a href="{{ route('tasks.create') }}" class="gradient-bg text-white px-8 py-3 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition duration-300 font-semibold flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Task
        </a>
    </div>

    @if($tasks->isEmpty())
        <div class="bg-white rounded-2xl shadow-xl p-12 text-center animate-slide-in">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <h3 class="text-2xl font-semibold text-gray-700 mb-2">No tasks yet</h3>
            <p class="text-gray-500 mb-6">Start your productivity journey by creating your first task!</p>
            <a href="{{ route('tasks.create') }}" class="inline-block gradient-bg text-white px-6 py-3 rounded-lg hover:shadow-lg transition duration-300">
                Create Your First Task
            </a>
        </div>
    @else
        <div class="grid gap-5">
            @foreach($tasks as $task)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl card-hover p-6 border-l-4 {{ $task->is_completed ? 'border-green-500 bg-opacity-60' : 'border-purple-500' }} animate-slide-in">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 flex items-start gap-4">
                            <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="checkbox-custom mt-1 w-7 h-7 rounded-lg border-2 {{ $task->is_completed ? 'bg-gradient-to-r from-green-400 to-green-600 border-green-600' : 'border-gray-300 hover:border-purple-500' }} flex items-center justify-center shadow-md">
                                    @if($task->is_completed)
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @endif
                                </button>
                            </form>
                            
                            <div class="flex-1">
                                <h3 class="text-xl font-bold {{ $task->is_completed ? 'line-through text-gray-500' : 'text-gray-800' }} mb-1">
                                    {{ $task->title }}
                                </h3>
                                
                                @if($task->description)
                                    <p class="text-gray-600 mb-3 {{ $task->is_completed ? 'line-through' : '' }}">
                                        {{ Str::limit($task->description, 100) }}
                                    </p>
                                @endif
                                
                                <div class="flex flex-wrap gap-3 items-center">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $task->is_completed ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700' }}">
                                        {{ $task->is_completed ? '✓ Completed' : '○ Pending' }}
                                    </span>
                                    
                                    @if($task->due_date)
                                        <span class="flex items-center gap-1 text-sm text-gray-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $task->due_date->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-2">
                            <a href="{{ route('tasks.show', $task) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition duration-200" title="View">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            <a href="{{ route('tasks.edit', $task) }}" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition duration-200" title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition duration-200" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection