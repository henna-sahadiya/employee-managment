<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class EmployeeController extends Controller
{
    public function index()
    {
        return view('employees.index');
    }

    public function list()
    {
        $data = Employee::latest()->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('avatar', function ($row) {
                if ($row->avatar) {
                    return '<img src="' . asset('uploads/avatars/' . $row->avatar) . '" width="40" class="rounded-circle">';
                }
                return '<img src="https://ui-avatars.com/api/?name=' . urlencode($row->full_name) . '" width="40" class="rounded-circle">';
            })
            ->addColumn('action', function ($row) {
                return '
                    <button onclick="editEmployee(' . $row->id . ')" class="btn btn-sm btn-info">Edit</button>
                    <button onclick="deleteEmployee(' . $row->id . ')" class="btn btn-sm btn-danger">Delete</button>
                ';
            })
            ->rawColumns(['avatar', 'action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $employee = new Employee();
        $employee->full_name = $request->full_name;
        $employee->email = $request->email;
        $employee->mobile = $request->mobile;
        $employee->department = $request->department;
        $employee->designation = $request->designation;

        if ($request->hasFile('avatar')) {
            $file = $request->avatar;
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/avatars'), $filename);
            $employee->avatar = $filename;
        }

        $employee->save();

        return response()->json(['message' => 'Employee created']);
    }

    public function show($id)
    {
        return Employee::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->full_name = $request->full_name;
        $employee->email = $request->email;
        $employee->mobile = $request->mobile;
        $employee->department = $request->department;
        $employee->designation = $request->designation;

        if ($request->hasFile('avatar')) {
            $file = $request->avatar;
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/avatars'), $filename);
            $employee->avatar = $filename;
        }

        $employee->save();

        return response()->json(['message' => 'Employee updated']);
    }

    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
