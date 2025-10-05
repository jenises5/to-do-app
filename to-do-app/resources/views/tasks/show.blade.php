@extends('layouts.app')

@section('title', 'Task Details')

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
    
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="gradient-bg p-6 text-white">
            <div class="flex items-start justify-between">
                <div class="flex items-start gap-4">
                    <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="checkbox-custom w-10 h-10 rounded-lg border-2 {{ $task->is_completed ? 'bg-white border-white' : 'border-white border-opacity-50 hover:border-opacity-100' }} flex items-center justify-center shadow-lg">
                            @if($task->is_completed)
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                </svg>
                            @endif
                        </button>
                    </form>
                    <div>
                        <h2 class="text-3xl font-bold mb-2 {{ $task->is_completed ? 'line-through opacity-75' : '' }}">
                            {{ $task->title }}
                        </h2>
                        <span class="px-4 py-1 rounded-full text-sm font-semibold {{ $task->is_completed ? 'bg-green-100 bg-opacity-30 text-green-100' : 'bg-yellow-100 bg-opacity-30 text-yellow-100' }}">
                            {{ $task->is_completed ? '✓ Completed' : '○ In Progress' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-6">
            @if($task->description)
                <div>
                    <h3 class="text-gray-700 font-semibold text-lg mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                        </svg>
                        Description
                    </h3>
                    <p class="text-gray-600 leading-relaxed bg-gray-50 p-4 rounded-xl">{{ $task->description }}</p>
                </div>
            @endif
            
            <div class="grid md:grid-cols-2 gap-6">
                @if($task->due_date)
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-5 rounded-xl border border-blue-100">
                        <h3 class="text-gray-700 font-semibold mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Due Date
                        </h3>
                        <p class="text-gray-800 font-medium text-lg">{{ $task->due_date->format('F d, Y') }}</p>
                    </div>
                @endif
                
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-5 rounded-xl border border-purple-100">
                    <h3 class="text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>