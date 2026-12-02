
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="topbar">
    <div>
        <h1>My Dashboard 👋</h1>
        <p>Manage your daily tasks and stay productive.</p>
    </div>
    <div class="avatar">DB</div>
</div>

@if(session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif

<div class="stats">

    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <p>Total Tasks</p>
        <h2>{{ $total }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <p>Pending Tasks</p>
        <h2>{{ $pending }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <p>Completed Tasks</p>
        <h2>{{ $completed }}</h2>
    </div>

</div>

{{-- CREATE TASK --}}

<div class="content-card">

    <h2 class="section-title">＋ Add New Task</h2>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div class="field">
            <label>Task Title</label>
            <input
                type="text"
                name="title"
                placeholder="What do you need to do?"
                value="{{ old('title') }}"
                required
            >
            @error('title')
                <div class="errors">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label>Description</label>
            <textarea
                name="description"
                placeholder="Add task details..."
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="errors">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-grid">

            <div class="field">
                <label>Priority</label>
                <select name="priority" required>
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </div>

            <div class="field">
                <label>Due Date</label>
                <input type="date" name="due_date"
                       value="{{ old('due_date') }}">
            </div>

            <div class="field" style="display:flex;align-items:end;">
                <button class="btn" type="submit">
                    + Create Task
                </button>
            </div>

        </div>

    </form>

</div>

{{-- TASK LIST --}}

<div class="content-card">

    <div class="task-toolbar">
        <h2 class="section-title" style="margin:0;">
            My Tasks ({{ $tasks->count() }})
        </h2>

        <form method="GET" action="{{ route('tasks.index') }}"
              style="display:flex;gap:8px;flex:1;max-width:350px;">
            <input
                class="search"
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search tasks..."
            >
            @if(request('filter'))
                <input type="hidden" name="filter"
                       value="{{ request('filter') }}">
            @endif
            <button class="btn" type="submit">Search</button>
        </form>
    </div>

    <div class="filter-links" style="margin-bottom:22px;">

        <a href="{{ route('tasks.index', request()->only('search')) }}"
           class="{{ !request('filter') ? 'active' : '' }}">
            All Tasks
        </a>

        <a href="{{ route('tasks.index', array_merge(request()->only('search'), ['filter' => 'pending'])) }}"
           class="{{ request('filter') === 'pending' ? 'active' : '' }}">
            Pending
        </a>

        <a href="{{ route('tasks.index', array_merge(request()->only('search'), ['filter' => 'completed'])) }}"
           class="{{ request('filter') === 'completed' ? 'active' : '' }}">
            Completed
        </a>

    </div>

    <div class="task-list">

        @forelse($tasks as $task)

            <div class="task {{ $task->is_completed ? 'completed' : '' }}">

                <div class="task-left">

                    <form action="{{ route('tasks.toggle', $task) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <input
                            class="task-check"
                            type="checkbox"
                            onchange="this.form.submit()"
                            {{ $task->is_completed ? 'checked' : '' }}
                            aria-label="Mark task complete"
                        >
                    </form>

                    <div class="task-info">

                        <h3>{{ $task->title }}</h3>

                        @if($task->description)
                            <p>{{ $task->description }}</p>
                        @endif

                        <p>
                            📅
                            {{ $task->due_date
                                ? $task->due_date->format('M d, Y')
                                : 'No due date' }}
                        </p>

                        <span class="badge {{ $task->priority }}">
                            {{ $task->priority }} priority
                        </span>

                        @if($task->is_completed)
                            <span class="badge low">Completed</span>
                        @else
                            <span class="badge medium">Pending</span>
                        @endif

                    </div>

                </div>

                <div class="task-actions">

                    <a href="{{ route('tasks.edit', $task) }}">
                        ✏ Edit
                    </a>

                    <form action="{{ route('tasks.destroy', $task) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this task?')">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger" type="submit">
                            Delete
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="empty">
                <div style="font-size:40px;margin-bottom:12px;">📝</div>
                <h3>No tasks found</h3>
                <p style="margin-top:8px;">
                    Create your first task and start being productive!
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection
