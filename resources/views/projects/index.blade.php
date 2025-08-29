@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-1 text-dark fw-bold">
                        <i class="fas fa-tasks me-2 text-primary"></i>
                        Project Management
                    </h1>
                    <p class="text-muted mb-0">Manage and track your projects efficiently</p>
                </div>
                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-lg shadow-sm">
                    <i class="fas fa-plus me-2"></i>
                    Add New Project
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold text-dark">
                            <i class="fas fa-list me-2 text-primary"></i>
                            Project List
                        </h5>
                        <span class="badge bg-primary rounded-pill">{{ $projects->count() ? 0 : $projects->count() }} Projects</span>
                    </div>
                </div>
                {{-- <div class="card-body p-0 fade-in">
                    @if($tasks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 px-4 py-3 text-muted fw-semibold" style="width: 5%">#</th>
                                        <th class="border-0 px-4 py-3 text-muted fw-semibold" style="width: 20%">Title</th>
                                        <th class="border-0 px-4 py-3 text-muted fw-semibold" style="width: 30%">Description</th>
                                        <th class="border-0 px-4 py-3 text-muted fw-semibold" style="width: 10%">Status</th>
                                        <th class="border-0 px-4 py-3 text-muted fw-semibold" style="width: 10%">Priority</th>
                                        <th class="border-0 px-4 py-3 text-muted fw-semibold" style="width: 15%">Created by</th>
                                        <th class="border-0 px-4 py-3 text-muted fw-semibold text-center" style="width: 10%">Created At</th>
                                        <th class="border-0 px-4 py-3 text-muted fw-semibold text-center" style="width: 10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tasks as $task) 
                                        <tr class="border-bottom">
                                            <td class="px-4 py-3">
                                                <span class="fw-bold text-primary">#{{ $task->id }}</span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="fw-bold text-dark">{{ $task->title }}</div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="text-muted" style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    {{ $task->description ?: 'No description' }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-3">
                                                @if($task->status === 'completed')
                                                    <span class="badge bg-success rounded-pill">
                                                        <i class="fas fa-check me-1"></i>Completed
                                                    </span>
                                                @elseif($task->status === 'in_progress')
                                                    <span class="badge bg-warning rounded-pill">
                                                        <i class="fas fa-clock me-1"></i>In Progress
                                                    </span>
                                                @elseif ($task->status === 'approved')
                                                    <span class="badge bg-success rounded-pill">
                                                        <i class="fas fa-check me-1"></i>Approved
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary rounded-pill">
                                                        <i class="fas fa-circle me-1"></i>Pending
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                @if($task->priority === 'High')
                                                    <span class="badge bg-danger rounded-pill">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>High
                                                    </span>
                                                @elseif($task->priority === 'Medium')
                                                    <span class="badge bg-warning rounded-pill">
                                                        <i class="fas fa-minus me-1"></i>Medium
                                                    </span>
                                                @else
                                                    <span class="badge bg-info rounded-pill">
                                                        <i class="fas fa-arrow-down me-1"></i>Low
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-2">
                                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                            <span class="text-white fw-bold">{{ substr($task->user->name, 0, 1) }}</span>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold text-dark">{{ $task->user->name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <div class="text-muted">{{ $task->created_at->format('F j, Y \a\t g:i A') }}</div>
                                            </td>
                                            <td class="px-4 py-3 d-flex align-items-center justify-content-center">
                                                <div class="d-flex gap-1 justify-content-center align-items-center border-none ">
                                                    @if($task->status !== 'completed')
                                                        <form method="POST" action="{{ route('tasks.approve', $task->id) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-success btn-sm" title="Mark as Complete">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                    <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-outline-primary btn-sm" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-warning btn-sm" title="Edit Task">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete Task" 
                                                                onclick="return confirm('Are you sure you want to delete this task?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            {{ $tasks->links('pagination::bootstrap-5') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-tasks fa-3x text-muted"></i>
                            </div>
                            <h5 class="text-muted mb-2">No tasks found</h5>
                            <p class="text-muted mb-3">Get started by creating your first task</p>
                            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                Create Your First Task
                            </a>
                        </div>
                    @endif
                </div> --}}
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    
    .table {
        font-size: 0.9rem;
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .btn-sm {
        padding: 0.375rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.5rem 0.75rem;
    }
    
    .avatar-sm {
        display: inline-block;
    }
    
    .table-responsive {
        border-radius: 0 0 12px 12px;
    }
    
    .card-header {
        border-radius: 12px 12px 0 0 !important;
    }

    form {
            box-shadow: none !important;
            padding: 0 !important; 
        }

        form:hover {
            transform: scale(1.03);
            box-shadow: none !important;
        }
    
    /* Custom hover effects */
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }

    /* The Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.8rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.375rem;
            font-size: 0.7rem;
        }
        
        .badge {
            font-size: 0.7rem;
            padding: 0.375rem 0.5rem;
        }
    }
</style>
@endsection