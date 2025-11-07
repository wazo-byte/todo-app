@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>My Tasks</h2>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add New Task
            </a>
        </div>

        @if($tasks->count() > 0)
            <div class="row">
                @foreach($tasks as $task)
                    <div class="col-md-6 mb-3">
                        <div class="card task-card {{ $task->completed ? 'border-success' : '' }}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="card-title {{ $task->completed ? 'completed' : '' }}">
                                        {{ $task->title }}
                                    </h5>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('tasks.show', $task) }}">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('tasks.edit', $task) }}">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('tasks.toggle-complete', $task) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-{{ $task->completed ? 'times' : 'check' }} me-1"></i>
                                                        {{ $task->completed ? 'Mark Incomplete' : 'Mark Complete' }}
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('tasks.destroy', $task) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" 
                                                            onclick="return confirm('Are you sure?')">
                                                        <i class="fas fa-trash me-1"></i>Delete
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                
                                @if($task->description)
                                    <p class="card-text {{ $task->completed ? 'completed' : '' }}">
                                        {{ Str::limit($task->description, 100) }}
                                    </p>
                                @endif

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">
                                        Created: {{ $task->created_at->format('M d, Y') }}
                                    </small>
                                    @if($task->due_date)
                                        <span class="badge bg-{{ $task->due_date->isPast() ? 'danger' : 'warning' }}">
                                            Due: {{ $task->due_date->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>

                                @if($task->completed)
                                    <div class="mt-2">
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Completed
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                <h4>No tasks yet</h4>
                <p class="text-muted">Get started by creating your first task!</p>
                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Create Your First Task
                </a>
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Task Statistics</h5>
            </div>
            <div class="card-body">
                @php
                    $totalTasks = $tasks->count();
                    $completedTasks = $tasks->where('completed', true)->count();
                    $pendingTasks = $totalTasks - $completedTasks;
                @endphp
                <div class="mb-3">
                    <strong>Total Tasks:</strong> {{ $totalTasks }}
                </div>
                <div class="mb-3">
                    <strong>Completed:</strong> 
                    <span class="text-success">{{ $completedTasks }}</span>
                </div>
                <div class="mb-3">
                    <strong>Pending:</strong> 
                    <span class="text-warning">{{ $pendingTasks }}</span>
                </div>
                
                @if($totalTasks > 0)
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar bg-success" 
                             style="width: {{ ($completedTasks / $totalTasks) * 100 }}%">
                            {{ round(($completedTasks / $totalTasks) * 100) }}%
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection