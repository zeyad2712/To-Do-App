@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h3 class="mb-0">
                            <i class="fas fa-edit me-2"></i>Edit Task
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('tasks.update', $task->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="title" class="form-label fw-bold">
                                    <i class="fas fa-tag me-2 text-primary"></i>Title
                                </label>
                                <input id="title" type="text"
                                    class="form-control form-control-lg @error('title') is-invalid @enderror" name="title"
                                    value="{{ old('title', $task->title) }}" placeholder="Enter task title..." required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">
                                    <i class="fas fa-align-left me-2 text-primary"></i>Description
                                </label>
                                <textarea name="description" id="description"
                                    class="form-control @error('description') is-invalid @enderror" rows="4"
                                    placeholder="Enter task description...">{{ old('description', $task->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="priority" class="form-label fw-bold">
                                    <i class="fas fa-flag me-2 text-primary"></i>Priority
                                </label>
                                <select name="priority" id="priority"
                                    class="form-select form-select-lg @error('priority') is-invalid @enderror">
                                    <option value="High" {{ $task->priority == 'High' ? 'selected' : '' }}>
                                        <i class="fas fa-exclamation-triangle text-danger"></i> High
                                    </option>
                                    <option value="Medium" {{ $task->priority == 'Medium' ? 'selected' : '' }}>
                                        <i class="fas fa-minus text-warning"></i> Medium
                                    </option>
                                    <option value="Low" {{ $task->priority == 'Low' ? 'selected' : '' }}>
                                        <i class="fas fa-check text-success"></i> Low
                                    </option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end align-items-center">
                                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-lg me-md-2">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>Update Task
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* .container {
                    min-height: 85vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 2rem 0;
                } */

        .card {
            border-radius: 15px;
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            border-radius: 15px 15px 0 0 !important;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-control-lg,
        .form-select-lg {
            padding: 0.75rem 1rem;
            font-size: 1.1rem;
        }

        form {
            width: fit-content;
            box-shadow: none !important;
            transition: none !important;

        }

        form:hover {
            box-shadow: none !important;
            transform: none !important;
        }

        .btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            margin-top: 0;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-outline-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
        }

        .form-label {
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .text-primary {
            color: #667eea !important;
        }

        /* Priority color indicators */
        .form-select option[value="High"] {
            color: #dc3545;
        }

        .form-select option[value="Medium"] {
            color: #ffc107;
        }

        .form-select option[value="Low"] {
            color: #28a745;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .btn-lg {
                padding: 0.5rem 1rem;
                font-size: 1rem;
            }
        }
    </style>
@endsection