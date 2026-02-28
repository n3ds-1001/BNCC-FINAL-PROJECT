<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\Employee; 

class EmployeeController extends Controller
{
    public function index(){
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function create(){ 
        return view('employees.create');
    }

    public function store(Request $request){
        $request ->validate([
            'name' => 'required|min:5|max:20',
            'age' => 'required|integer|min:20|max:99',
            'address' => 'required|min:10|max:40',
            'phonenum' => 'required|regex:/^08[0-9]{7,10}$/',
        ]);

    Employee::create($request->all());
    return redirect()->route('employees.index');
    }

    public function show(Employee $employee){
        return view('employees.show',compact("employee"));
    }

    public function edit(Employee $employee){
    return view('employees.edit',compact("employee"));
    }

    public function update(Request $request, Employee $employee){
        $request ->validate([
            'name' => 'required|min:5|max:20',
            'age' => 'required|integer|min:20|max:99',
            'address' => 'required|min:10|max:40',
            'phonenum' => 'required|regex:/^08[0-9]{7,10}$/',
        ]);

        $employee->update($request->all());
        return redirect()->route('employees.index');
    }

    public function destroy(Employee $employee){
        $employee->delete();
        return redirect()->route('employees.index');
    }
}
