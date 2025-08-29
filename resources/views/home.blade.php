@php
    use App\Models\Task;
@endphp
@extends('layouts.app')

@section('content')
    <div class="home-container">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">
                    Welcome back, <span class="highlight">{{ Auth::user()->name ?? 'Guest' }}</span>
                </h1>
                <p class="hero-subtitle">Let's organize your day and boost your productivity</p>
            </div>
            <div class="hero-illustration">
                <i class="fas fa-tasks"></i>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card total-tasks">
                    <div class="stat-icon">
                        <i class="fas fa-list-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ Auth::user() ? Auth::user()->tasks()->count() : 0 }}</h3>
                        <p class="stat-label">Total Tasks</p>
                    </div>
                </div>

                <div class="stat-card completed-tasks">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">
                            {{ Auth::user() ? Auth::user()->tasks()->where('status', 'completed')->count() : 0 }}
                        </h3>
                        <p class="stat-label">Completed</p>
                    </div>
                </div>

                <div class="stat-card pending-tasks">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">
                            {{ Auth::user() ? Auth::user()->tasks()->where('status', 'pending')->count() : 0 }}
                        </h3>
                        <p class="stat-label">Pending</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Tasks Section -->
        @auth
            <div class="content-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-history"></i>
                        Recent Tasks
                    </h2>
                    <a href="{{ route('tasks.index') }}" class="view-all-link">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="tasks-container">
                    @forelse (Auth::user()->tasks()->orderBy('created_at', 'desc')->take(3)->get() as $task)
                        <div class="task-card">
                            <div class="task-header">
                                <h4 class="task-title">{{ $task->title }}</h4>
                                <span class="task-status status-{{ $task->status }}">
                                    Status: {{ ucfirst($task->status) }}
                                </span>
                            </div>
                            <div class="task-details">
                                <div class="task-meta">
                                    <span class="priority-badge priority-{{ $task->priority }}">
                                        <i class="fas fa-flag"></i>
                                        Priority: {{ ucfirst($task->priority) }}
                                    </span>
                                    <span class="task-date">
                                        <i class="fas fa-calendar"></i>
                                        Created At: {{ $task->created_at->format('M d, Y') }}
                                    </span>
                                </div>
                                <a href="{{ route('tasks.show', $task->id) }}" class="task-action-btn">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h3>No tasks yet</h3>
                            <p>Start by creating your first task</p>
                            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Create Task
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        @endauth

        <!-- Quick Actions Section -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </h2>
            </div>

            <div class="actions-grid">
                <a href="{{ route('tasks.create') }}" class="action-card create-task">
                    <div class="action-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <h3>Add New Task</h3>
                    <p>Create a new task to organize your day</p>
                </a>

                <a href="{{ route('tasks.index') }}" class="action-card view-tasks">
                    <div class="action-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <h3>View All Tasks</h3>
                    <p>See all your tasks and manage them</p>
                </a>
            </div>
        </div>
    </div>
@endsection

<style>
    .home-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Hero Section */
    .hero-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(135deg, rgb(136, 158, 255) 0%, rgb(41, 80, 255) 100%);
        color: white;
        padding: 3rem 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .highlight {
        background: linear-gradient(45deg, #ffd700, #ffed4e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0;
    }

    .hero-illustration {
        font-size: 4rem;
        opacity: 0.8;
        position: relative;
        z-index: 1;
    }

    /* Stats Section */
    .stats-section {
        margin-bottom: 2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }

    .total-tasks .stat-icon {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .completed-tasks .stat-icon {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
    }

    .pending-tasks .stat-icon {
        background: linear-gradient(135deg, #fa709a, #fee140);
    }

    .stat-content {
        flex: 1;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        color: #2d3748;
    }

    .stat-label {
        margin: 0;
        color: #718096;
        font-weight: 500;
    }

    /* Content Sections */
    .content-section {
        margin-bottom: 2rem;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .view-all-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        transition: all 0.3s ease;
    }

    .view-all-link:hover {
        color: #5a67d8;
        transform: translateX(3px);
    }

    /* Tasks Container */
    .tasks-container {
        display: grid;
        gap: 1rem;
    }

    .task-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .task-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .task-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .task-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
        flex: 1;
    }

    .task-status {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        text-transform: uppercase;
    }

    .status-completed {
        background: #c6f6d5;
        color: #22543d;
    }

    .status-pending {
        background: #fef5e7;
        color: #744210;
    }

    .task-details {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .task-meta {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .priority-badge {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .priority-high {
        background: #fed7d7;
        color: #c53030;
    }

    .priority-medium {
        background: #fef5e7;
        color: #744210;
    }

    .priority-low {
        background: #c6f6d5;
        color: #22543d;
    }

    .task-date {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        color: #718096;
        font-size: 0.9rem;
    }

    .task-action-btn {
        background: #667eea;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        transition: all 0.3s ease;
    }

    .task-action-btn:hover {
        background: #5a67d8;
        color: white;
        transform: translateY(-1px);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #718096;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state h3 {
        margin-bottom: 0.5rem;
        color: #2d3748;
    }

    .empty-state p {
        margin-bottom: 1.5rem;
    }

    /* Actions Grid */
    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .action-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        text-decoration: none;
        color: inherit;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, transparent 0%, rgba(102, 126, 234, 0.05) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .action-card:hover::before {
        opacity: 1;
    }

    .action-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        margin: 0 auto 1rem;
    }

    .create-task .action-icon {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .view-tasks .action-icon {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
    }

    .action-card h3 {
        font-size: 1.2rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .action-card p {
        color: #718096;
        margin: 0;
        font-size: 0.9rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-section {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .hero-title {
            font-size: 2rem;
        }

        .hero-illustration {
            font-size: 3rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .actions-grid {
            grid-template-columns: 1fr;
        }

        .task-header {
            flex-direction: column;
            gap: 0.5rem;
        }

        .task-details {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        .task-meta {
            flex-direction: column;
            gap: 0.5rem;
        }
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-section,
    .stat-card,
    .task-card,
    .action-card {
        animation: fadeInUp 0.6s ease forwards;
    }

    .stat-card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .stat-card:nth-child(2) {
        animation-delay: 0.2s;
    }

    .stat-card:nth-child(3) {
        animation-delay: 0.3s;
    }

    .task-card:nth-child(1) {
        animation-delay: 0.4s;
    }

    .task-card:nth-child(2) {
        animation-delay: 0.5s;
    }

    .task-card:nth-child(3) {
        animation-delay: 0.6s;
    }

    .action-card:nth-child(1) {
        animation-delay: 0.7s;
    }

    .action-card:nth-child(2) {
        animation-delay: 0.8s;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add hover effects for interactive elements
        const interactiveElements = document.querySelectorAll('.task-card, .action-card, .stat-card');
        interactiveElements.forEach(element => {
            element.addEventListener('mouseenter', function () {
                this.style.transform = 'translateY(-5px)';
            });

            element.addEventListener('mouseleave', function () {
                this.style.transform = 'translateY(0)';
            });
        });

        // Counter animation function
        function animateCounter(element, target, duration = 2000) {
            const start = 0;
            const increment = target / (duration / 32); // 60fps
            let current = start;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current);
            }, 16);
        }

        // Animate statistics counters
        const statNumbers = document.querySelectorAll('.stat-number');
        statNumbers.forEach(stat => {
            const targetValue = parseInt(stat.textContent);
            stat.textContent = '0';

            // Use Intersection Observer to trigger animation when element is visible
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target, targetValue);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            observer.observe(stat);
        });
    });
</script>