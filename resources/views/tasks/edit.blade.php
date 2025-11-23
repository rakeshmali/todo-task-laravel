@extends('layout')

@section('content')
<div class="card w-full">
    <section>
        <h2 class="text-lg font-semibold mb-4">Edit Task</h2>
        
        <form method="POST" action="{{ route('tasks.update', $task) }}" class="form grid gap-6">
            @csrf
            @method('PATCH')
            
            @if($currentFilter)
                <input type="hidden" name="status" value="{{ $currentFilter }}">
            @endif

            <div class="grid gap-2">
                <label for="edit_description">Description</label>
                <input 
                    type="text" 
                    id="edit_description" 
                    name="description" 
                    value="{{ old('description', $task->description) }}"
                    placeholder="describe the task..." 
                    tabindex="1" 
                    autofocus
                    class="@error('description', 'edit') border-red-500 @enderror"
                >
                @error('description', 'edit')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-2">
                <label for="edit_due_date">Due date</label>
                <input 
                    type="date" 
                    id="edit_due_date" 
                    name="due_date" 
                    value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
                    tabindex="2"
                    class="@error('due_date', 'edit') border-red-500 @enderror"
                >
                @error('due_date', 'edit')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn">Update Task</button>
                <a href="{{ route('tasks.index', $currentFilter ? ['status' => $currentFilter] : []) }}" class="btn-sm-outline">Cancel</a>
            </div>
        </form>
    </section>
</div>
@endsection

