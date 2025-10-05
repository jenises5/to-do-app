@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="max-w-3xl mx-auto animate-slide-in">
    <div class="mb-6">
        <a href="{{ route('tasks.index') }}" class="text-purple-600 hover:text-purple-800 font-medium flex items-center gap-2 transition duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Tasks
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Edit Task</h2>
            <p class="text-gray-600">Update your task details</p>
        </div>
        
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-6">
                <label for="title" class="block text-gray-800 font-semibold mb-3 text-lg">Task Title *</label>
                <input 
                    type="text" 
                    name="title" 
                    id="title" 
                    class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition duration-200 @error('title') border-red-500 @enderror"
                    placeholder="What needs to be done?"
                    value="{{ old('title', $task->title) }}"
                    required
                >
                @error('title')
                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label for="description" class="block text-gray-800 font-semibold mb-3 text-lg">Description</label>
                <textarea 
                    name="description" 
                    id="description" 
                    rows="5"
                    class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition duration-200 resize-none"
                    placeholder="Add more details about your task..."
                >{{ old('description', $task->description) }}</textarea>
                <p class="text-gray-500 text-sm mt-2">Optional: Provide additional context or notes</p>
            </div>
            
            <div class="mb-8">
                <label for="due_date" class="block text-gray-800 font-semibold mb-3 text-lg">Due Date</label>
                <input 
                    type="date" 
                    name="due_date" 
                    id="due_date" 
                    class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition duration-200"
                    value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                >
                <p class="text-gray-500 text-sm mt-2">Optional: Set a deadline for this task</p>
            </div>
            
            <div class="flex gap-4">
                <button type="submit" class="flex-1 gradient-bg text-white px-8 py-4 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition duration-300 font-semibold text-lg">
                    Update Task
                </button>
                <a href="{{ route('tasks.index') }}" class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition duration-300 font-semibold">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection