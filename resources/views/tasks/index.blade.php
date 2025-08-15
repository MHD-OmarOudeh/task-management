@extends('layouts.app')

@section('title', 'Tasks List')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-list"></i> Tasks List</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> Add New Task
    </a>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('tasks.index') }}">
            <div class="row">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search tasks..." 
                           value="{{ $search }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tasks List -->
@if($tasks->count() > 0)
    <div class="row">
        @foreach($tasks as $task)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">{{ $task->name }}</h6>
                    <span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'warning' : 'secondary') }}">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                </div>
                <div class="card-body">
                    @if($task->description)
                        <p class="card-text">{{ Str::limit($task->description, 100) }}</p>
                    @endif
                    @if($task->due_date)
                        <p class="text-muted small">
                            <i class="fas fa-calendar"></i> 
                            Due Date: {{ $task->due_date->format('Y-m-d') }}
                        </p>
                    @endif
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <div>
                        <a href="{{ route('tasks.show', $task) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this task?')" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $tasks->appends(['search' => $search])->links() }}
    </div>
@else
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle"></i> No tasks available at the moment.
        <a href="{{ route('tasks.create') }}" class="btn btn-primary ms-2">
            Add First Task
        </a>
    </div>
@endif
@endsection