<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    // 🔹 Admin can view and filter tasks
    public function index(Request $request)
    {
        // Admin can view all tasks and filter them
        $tasks = Task::query();

        // Filtering by employee
        if ($request->has('user_id')) {
            $tasks->where('user_id', $request->user_id);
        }

        // Filtering by status
        if ($request->has('status')) {
            $tasks->where('status', $request->status);
        }

        // Filtering by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $tasks->whereBetween('created_at', [
                $request->start_date, 
                $request->end_date
            ]);
        }

        $tasks = $tasks->get();

        return response()->json($tasks);
    }

    // 🔹 Create a task (employee can create their own tasks)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'status' => 'required|in:green,yellow,red',
        ]);

        $task = Task::create([
            'user_id' => auth()->id(), // Automatically assigns task to the logged-in employee
            'title' => $request->title,
            'status' => $request->status,
            'reason' => $request->reason,
        ]);

        return response()->json(['message' => 'Task created successfully', 'task' => $task]);
    }

    // 🔹 View task (employee can only view their own tasks)
    public function show($id)
    {
        $task = Task::where('id', $id)
                    ->where('user_id', auth()->id()) // Employee can only see their own tasks
                    ->firstOrFail();

        return response()->json($task);
    }

    // 🔹 Update task status (employee can update their tasks only within 24 hours)
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        // Check if the task belongs to the logged-in user
        if ($task->user_id !== auth()->id()) {
            return response()->json(['message' => 'You can only edit your own tasks'], 403);
        }

        // Check if employee is trying to update within 24 hours
        if ($task->created_at->diffInHours(Carbon::now()) > 24) {
            return response()->json(['message' => 'You can only edit the task within 24 hours of creation'], 400);
        }

        // Update the task's status and reason
        $task->update([
            'status' => $request->status,
            'reason' => $request->reason,
        ]);

        return response()->json(['message' => 'Task updated successfully', 'task' => $task]);
    }

    // 🔹 Delete task (admin only)
    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        // Admin can delete any task
        if (auth()->user()->role === 'admin') {
            $task->delete();
            return response()->json(['message' => 'Task deleted successfully']);
        }

        return response()->json(['message' => 'You do not have permission to delete this task'], 403);
    }
}
