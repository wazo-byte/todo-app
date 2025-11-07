@extends('layouts.app')

@section('title', 'View Task')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Task Details</h4>
                    <div>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h3 class="card-title {{ $task->completed ? 'completed' : '' }}">{{ $task->title }}</h3>
                
                @if($task->completed)
                    <span class="badge bg-success mb-3">
                        <i class="fas fa-check me-1"></i>Completed
                    </span>
                @else
                    <span class="badge bg-warning mb-3">
                        <i class="fas fa-clock me-1"></i>Pending
                    </span>
                @endif

                @if($task->description)
                    <div class="mb-4">
                        <h5>Description:</h5>
                        <p class="card-text">{{ $task->description }}</p>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <strong>Created:</strong><br>
                            {{ $task->created_at->format('F d, Y \a\t h:i A') }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <strong>Last Updated:</strong><br>
                            {{ $task->updated_at->format('F d, Y \a\t h:i A') }}
                        </div>
                    </div>
                </div>

                @if($task->due_date)
                    <div class="mb-3">
                        <strong>Due Date:</strong><br>
                        <span class="text-{{ $task->due_date->isPast() ? 'danger' : 'dark' }}">
                            {{ $task->due_date->format('F d, Y \a\t h:i A') }}
                        </span>
                    </div>
                @endif

                <div class="mt-4">
                    <form action="{{ route('tasks.toggle-complete', $task) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-{{ $task->completed ? 'warning' : 'success' }}">
                            <i class="fas fa-{{ $task->completed ? 'times' : 'check' }} me-1"></i>
                            {{ $task->completed ? 'Mark Incomplete' : 'Mark Complete' }}
                        </button>
                    </form>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Tasks
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection