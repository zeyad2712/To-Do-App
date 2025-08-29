@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header Section -->
                <div class="text-center mb-4">
                    <h1 class="display-5 fw-bold text-primary mb-2">
                        <i class="fas fa-tasks me-2"></i>Task Details
                    </h1>
                    <p class="text-muted">View and manage your task information</p>
                </div>

                <!-- Main Card -->
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-clipboard-list me-2"></i>
                                {{ $task->title }}
                            </h4>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('tasks.destroy', $task->id) }}"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this task?')">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <!-- Task Information Grid -->
                        <div class="row g-4">
                            <!-- Description -->
                            <div class="col-12">
                                <div class="info-section">
                                    <h6 class="text-primary fw-bold mb-2">
                                        <i class="fas fa-align-left me-2"></i>Description
                                    </h6>
                                    <p class="card-text bg-light p-3 rounded">
                                        {{ $task->description ? $task->description : 'No description provided' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Status and Priority Row -->
                            <div class="col-md-6">
                                <div class="info-section">
                                    <h6 class="text-primary fw-bold mb-2">
                                        <i class="fas fa-info-circle me-2"></i>Status
                                    </h6>
                                    <span
                                        class="badge fs-6 px-3 py-2 
                                                                                                                                                        @if($task->status === 'completed') bg-success
                                                                                                                                                        @elseif($task->status === 'in_progress') bg-warning
                                                                                                                                                        @else bg-secondary @endif">
                                        <i class="fas fa-circle me-1"></i>
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-section">
                                    <h6 class="text-primary fw-bold mb-2">
                                        <i class="fas fa-flag me-2"></i>Priority
                                    </h6>
                                    <span class="badge fs-6 px-3 py-2 
                                            @if($task->priority === 'High') bg-danger
                                            @elseif($task->priority === 'Medium') bg-warning
                                            @else bg-success @endif">
                                        <i class="fas fa-flag me-1"></i>
                                        {{ ucfirst($task->priority ? $task->priority : 'Medium') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Created By -->
                            <div class="col-12">
                                <div class="info-section">
                                    <h6 class="text-primary fw-bold mb-2">
                                        <i class="fas fa-user me-2"></i>Created by
                                    </h6>
                                    <div class="d-flex align-items-center bg-light p-3 rounded">
                                        <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                            style="width: 40px; height: 40px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <span class="fw-semibold">{{ $task->user->name }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Created Date -->
                            <div class="col-12">
                                <div class="info-section">
                                    <h6 class="text-primary fw-bold mb-2">
                                        <i class="fas fa-calendar me-2"></i>Created on
                                    </h6>
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $task->created_at->format('F j, Y \a\t g:i A') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Leave Comment -->
                            <div class="col-12">
                                <form method="POST" action="{{ route('comments.store', $task->id) }}" class="comment-form">
                                    @csrf
                                    <div class="form-group">
                                        <textarea class="form-control" name="content" rows="3"
                                            placeholder="Write your comment here..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-2">Submit Comment</button>
                                </form>
                            </div>

                            <!-- Comments table -->

                            <div class="col-12">
                                <div class="info-section">
                                    <h6 class="text-primary fw-bold mb-2">
                                        <i class="fas fa-comments me-2"></i>Comments
                                    </h6>

                                    @if ($task->comments->count() > 0)


                                        <table class="table table-bordered text-center">
                                            <thead>
                                                <tr>
                                                    <th>Comment</th>
                                                    <th>Created By</th>
                                                    <th>Created At</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($task->comments as $comment)
                                                    <tr>
                                                        <td>{{ $comment->content }}</td>
                                                        <td>{{ $comment->user->name }}</td>
                                                        <td>{{ $comment->created_at->format('F j, Y \a\t g:i A') }}</td>
                                                        <td class="d-flex align-items-center justify-content-center">
                                                            <a href="{{ route('comments.edit', $comment->id) }}"
                                                                class="btn btn-warning btn-sm">
                                                                <i class="fas fa-edit me-1"></i>Edit
                                                            </a>
                                                            <form method="POST"
                                                                action="{{ route('comments.destroy', $comment->id) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm">
                                                                    <i class="fas fa-trash me-1"></i>Delete
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                    @else
                                        <p class="text-muted">No comments yet</p>
                                    @endif

                                </div>
                            </div>



                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex align-items-center gap-2 mt-4 pt-3 border-top">
                            {{-- Back to Tasks button --}}
                            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Tasks
                            </a>

                            {{-- Assign me button --}}
                            {{-- <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                                Assign to me <i class="fas fa-user-plus"></i>
                            </a> --}}

                            {{-- Mark as Done button --}}
                            <form method="POST" action="{{ route('tasks.approve', $task->id) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check me-2"></i>Mark as Done
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>

        .info-section {
            margin-bottom: 1.5rem;
        }

        .info-section:last-child {
            margin-bottom: 0;
        }

        .card {
            border-radius: 15px;
            overflow: hidden;
        }

        .card-header {
            border-bottom: none;
        }

        .badge {
            border-radius: 8px;
            font-weight: 500;
        }

        .avatar {
            font-size: 14px;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 10px;
        }

        .btn-sm {
            padding: 0.25rem 0.75rem;
            font-size: 0.875rem;
        }

        form {
            box-shadow: none !important;
            background-color: transparent !important;
            width: fit-content !important;
            margin: 0 !important;
        }

        form:hover {
            transform: none !important;
            box-shadow: none !important;
        }

        .comment-form {
            box-shadow: none !important;
            background-color: transparent !important;
            width: 100% !important;
            margin: 0 !important;
        }

        .comment-form:hover {
            transform: none !important;
            box-shadow: none !important;
        }

        .display-5 {
            font-size: 2.5rem;
        }

        @media (max-width: 768px) {
            .display-5 {
                font-size: 2rem;
            }

            .card-body {
                padding: 1.5rem;
            }
        }
    </style>

@endsection