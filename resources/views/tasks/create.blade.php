@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h3 class="mb-0">
                            <i class="fas fa-plus-circle me-2"></i>
                            Create New Task
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('tasks.store') }}" class="needs-validation" novalidate>
                            @csrf

                            <!-- Title Field -->
                            <div class="mb-4">
                                <label for="title" class="form-label fw-bold">
                                    <i class="fas fa-heading me-2 text-primary"></i>Task Title
                                </label>
                                <input id="title" type="text"
                                    class="form-control form-control-lg @error('title') is-invalid @enderror" name="title"
                                    required autocomplete="off" placeholder="Enter task title..."
                                    value="{{ old('title') }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description Field -->
                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">
                                    <i class="fas fa-align-left me-2 text-primary"></i>Description
                                </label>
                                <textarea name="description" id="description"
                                    class="form-control @error('description') is-invalid @enderror" rows="4"
                                    placeholder="Describe your task..."
                                    style="resize: vertical;">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Priority Field -->
                            <div class="mb-4">
                                <label for="priority" class="form-label fw-bold">
                                    <i class="fas fa-flag me-2 text-primary"></i>Priority Level
                                </label>
                                <select name="priority" id="priority"
                                    class="form-select form-select-lg @error('priority') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('priority') == '' ? 'selected' : '' }}>Select Priority
                                    </option>
                                    <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>
                                        <i class="fas fa-exclamation-triangle"></i> High Priority
                                    </option>
                                    <option value="Medium" {{ old('priority') == 'Medium' ? 'selected' : '' }}>
                                        <i class="fas fa-minus-circle"></i> Medium Priority
                                    </option>
                                    <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>
                                        <i class="fas fa-check-circle"></i> Low Priority
                                    </option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2 d-md-flex justify-content-center align-items-center">
                                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-lg me-md-2">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg"
                                    onclick="this.disabled=true; this.form.submit();">
                                    <i class="fas fa-save me-2"></i>Create Task
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        form {
            width: fit-content;
            box-shadow: none !important;
        }

        form:hover {
            transform: none !important;
            box-shadow: none !important;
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

        .btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            margin-top: 0
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-outline-secondary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            transform: translateY(-1px);
        }

        .form-label {
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .invalid-feedback {
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Priority option styling */
        .form-select option {
            padding: 0.5rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }

            .d-md-flex {
                flex-direction: column;
            }
        }

        /* Animation for form elements */
        .form-control,
        .form-select {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Custom scrollbar for textarea */
        textarea::-webkit-scrollbar {
            width: 8px;
        }

        textarea::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        textarea::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        textarea::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>

    <script>
        // Form validation
        (function () {
            'use strict';
            window.addEventListener('load', function () {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Priority selection enhancement
        document.getElementById('priority').addEventListener('change', function () {
            const selectedValue = this.value;
            const selectElement = this;

            // Remove existing priority classes
            selectElement.classList.remove('border-danger', 'border-warning', 'border-success');

            // Add appropriate border color based on priority
            if (selectedValue === 'High') {
                selectElement.classList.add('border-danger');
            } else if (selectedValue === 'Medium') {
                selectElement.classList.add('border-warning');
            } else if (selectedValue === 'Low') {
                selectElement.classList.add('border-success');
            }
        });
    </script>
@endsection