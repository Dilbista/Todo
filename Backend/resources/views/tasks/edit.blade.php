
@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')

<div class="topbar">
    <div>
        <h1>Edit Task ✏️</h1>
        <p>Update your task information.</p>
    </div>
    <div class="avatar">DB</div>
</div>

<div class="content-card" style="max-width:750px;">

    <h2 class="section-title">Update Task Details</h2>

    <form action="{{ route('tasks.update', $task) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="field">
            <label>Task Title</label>

            <input type="text"
                   name="title"
                   value="{{ old('title', $task->title) }}"
                   required>

            @error('title')
                <div class="errors">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label>Description</label>

            <textarea name="description">{{ old('description', $task->description) }}</textarea>

            @error('description')
                <div class="errors">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-grid">

            <div class="field">
                <label>Priority</label>

                <select name="priority">
                    <option value="low"
                        {{ old('priority', $task->priority) === 'low' ? 'selected' : '' }}>
                        Low
                    </option>

                    <option value="medium"
                        {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="high"
                        {{ old('priority', $task->priority) === 'high' ? 'selected' : '' }}>
                        High
                    </option>
                </select>
            </div>

            <div class="field">
                <label>Due Date</label>

                <input type="date"
                       name="due_date"
                       value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
            </div>

        </div>

        <button type="submit" class="btn">
            Save Changes
        </button>

        <a href="{{ route('tasks.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
