<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // List all employees (admin only)
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $employees = User::where('role', 'employee')->get();
        return response()->json($employees);
    }

    // Show single employee
    public function show(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $employee = User::where('role', 'employee')->findOrFail($id);
        return response()->json($employee);
    }

    // Update employee
    public function update(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $employee = User::where('role', 'employee')->findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,' . $employee->id,
            'is_active' => 'boolean',
        ]);

        $employee->update($request->only(['name', 'email', 'is_active']));

        return response()->json(['message' => 'Employee updated successfully']);
    }

    // Delete employee
    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $employee = User::where('role', 'employee')->findOrFail($id);
        $employee->delete();

        return response()->json(['message' => 'Employee deleted successfully']);
    }
}
