@extends('layouts.app')

@section('title', 'View Task')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-eye"></i> Task Details</h4>
                <span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'warning' : 'secondary') }} fs-6">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </span>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h5 class="text-primary">{{ $task->name }}</h5>
                </div>

                @if($task->description)
                    <div class="mb-3">
                        <h6>Description:</h6>
                        <p class="text-muted">{{ $task->description }}</p>
                    </div>
                @endif

                <div class="row">
                    @if($task->due_date)
                        <div class="col-md-6">
                            <h6>Due Date:</h6>
                            <p><i class="fas fa-calendar"></i> {{ $task->due_date->format('Y-m-d') }}</p>
                        </div>
                    @endif
                    <div class="col-md-6">
                        <h6>Created At:</h6>
                        <p><i class="fas fa-clock"></i> {{ $task->created_at->format('Y-m-d H:i') }}</p>
                    </div>
                </div>

                @if($task->updated_at != $task->created_at)
                    <div class="mb-3">
                        <h6>Last Updated:</h6>
                        <p><i class="fas fa-edit"></i> {{ $task->updated_at->format('Y-m-d H:i') }}</p>
                    </div>
                @endif
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <div>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this task?')" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection