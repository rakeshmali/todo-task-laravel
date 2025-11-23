@extends('layout')

@section('content')
<div class="card w-full">
    <section>
        <form method="POST" action="{{ route('tasks.store') }}" class="form grid gap-6">
            @csrf
            <div class="grid gap-2">
                <label for="task_description">Description</label>
                <div class="grid grid-cols-[1fr_180px] gap-2">
                    <input 
                        type="text" 
                        id="task_description" 
                        name="description" 
                        value="{{ old('description') }}"
                        placeholder="describe the task..." 
                        tabindex="1" 
                        autofocus
                        class="@error('description') border-red-500 @enderror"
                    >
                    <button type="submit" class="btn" tabindex="3">Add</button>
                </div>
                @error('description')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-2">
                <label for="task_due_date">Due date</label>
                <input 
                    type="date" 
                    id="task_due_date" 
                    name="due_date" 
                    value="{{ old('due_date') }}"
                    tabindex="2"
                    class="@error('due_date') border-red-500 @enderror"
                >
                @error('due_date')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </form>
    </section>

    <hr>

    <section>
        <form method="GET" action="{{ route('tasks.index') }}" class="form flex gap-2 mb-6">
            <label for="filter_status">Filter tasks</label>
            <select id="filter_status" name="status">
                <option value="" {{ $currentFilter === '' ? 'selected' : '' }}>All</option>
                <option value="open" {{ $currentFilter === 'open' ? 'selected' : '' }}>Open</option>
                <option value="overdue" {{ $currentFilter === 'overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
            <button type="submit" class="btn">Filter</button>
        </form>

        <ul class="grid gap-4">
            @forelse($tasks as $task)
                <li class="flex items-center gap-4">
                    <div class="flex flex-col gap-1 mr-auto">
                        @if($task->done)
                            <p class="text-sm font-medium leading-none line-through">
                                {{ $task->description }}
                            </p>
                            @if($task->due_date)
                                <p class="text-sm font-muted leading-none line-through">
                                    {{ $task->due_date->format('d-m-Y') }}
                                </p>
                            @endif
                        @else
                            <a href="{{ route('tasks.edit', $task) }}{{ $currentFilter ? '?status=' . $currentFilter : '' }}" 
                               class="text-sm font-medium leading-none hover:underline cursor-pointer">
                                {{ $task->description }}
                            </a>
                            @if($task->due_date)
                                <a href="{{ route('tasks.edit', $task) }}{{ $currentFilter ? '?status=' . $currentFilter : '' }}" 
                                   class="text-sm font-muted leading-none hover:underline cursor-pointer">
                                    {{ $task->due_date->format('d-m-Y') }}
                                </a>
                            @endif
                        @endif
                    </div>

                    @if(!$task->done)
                        <form method="POST" action="{{ route('tasks.update', $task) }}{{ $currentFilter ? '?status=' . $currentFilter : '' }}" class="form">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="done" value="1">
                            <button type="submit" class="btn-sm-outline">Done</button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="text-sm text-muted">No tasks found.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
