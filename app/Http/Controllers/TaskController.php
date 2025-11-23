<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', '');
        
        $tasks = Task::filterByStatus($status)
            ->orderedByUrgency()
            ->get();

        return view('tasks.index', [
            'tasks' => $tasks,
            'currentFilter' => $status,
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        Task::create($request->validated());

        // Preserve filter state if present
        $status = $request->query('status', '');
        $redirectUrl = route('tasks.index');
        
        if ($status) {
            $redirectUrl .= '?status=' . $status;
        }

        return redirect($redirectUrl)
            ->with('success', 'Task created successfully.');
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        // Preserve filter state in redirect
        $status = $request->query('status', '');
        
        // If updating from edit form (has description or due_date), redirect to index
        // so the list updates to the correct state (especially when due date changes)
        if ($request->has('description') || $request->has('due_date')) {
            // This is an edit form submission
            $redirectUrl = route('tasks.index');
            if ($status) {
                $redirectUrl .= '?status=' . $status;
            }
            return redirect($redirectUrl)
                ->with('success', 'Task updated successfully.');
        }

        // This is marking as done
        $redirectUrl = route('tasks.index');
        if ($status) {
            $redirectUrl .= '?status=' . $status;
        }

        return redirect($redirectUrl)
            ->with('success', 'Task updated successfully.');
    }

    public function edit(Request $request, Task $task)
    {
        $status = $request->query('status', '');

        return view('tasks.edit', [
            'task' => $task,
            'currentFilter' => $status,
        ]);
    }
}
