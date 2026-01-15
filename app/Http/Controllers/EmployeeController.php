<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {


        $employees = User::with('department')->get(); // Eager loading department
        if (request()->search) {
            $employees = User::searchByName(request()->search)
                ->orderByDesc('id')
                ->paginate(8);
        } else {
            $employees = User::orderByDesc('id')
                ->paginate(3);
        }
        // $employees = User::orderByDesc('id')->paginate(8);
        return view('LEMS.admin.employee.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $depts=Department::all();
        return view('LEMS.admin.employee.create',compact('depts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'department_id' => 'nullable|exists:departments,id', // Ensure department ID is valid
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'department_id' => $request->department_id, // Store department_id

        ]);

        return redirect()->route('employees.index')
            ->with('msg', 'Employee Created Successfully')
            ->with('type', 'success');
    }


    public function show(string $id): View
    {
        $employees = User::findOrFail($id);
        return view('LEMS.admin.employee.show', compact('employees'));
    }




    public function edit(string $id)
    {
        $employees = User::findOrFail($id);
        $depts=Department::all();

        return view('LEMS.admin.employee.edit', compact('employees','depts'));
    }


    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8',
        ]);

        $employee = User::findOrFail($id);
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'department_id'=>$request->department_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $employee->update($data);

        return redirect()->route('employees.index')
            ->with('msg', 'Employee Updated Successfully')
            ->with('type', 'success');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employees = User::findOrFail($id);
        $employees->destroy($id);
        return redirect()->route('employees.index')
            ->with('msg', 'Employee Deleted Successfully')
            ->with('type', 'danger');
    }
}
