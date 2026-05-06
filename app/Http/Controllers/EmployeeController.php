<?php


namespace App\Http\Controllers;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class EmployeeController extends Controller
{
   public function index()
        {
            $query = Employee::query();
            if (request()->has('start_with')) {
                $query->where('employee_name', 'like', request('start_with') . '%');
            }
            if (request()->has('end_with')) {
                $query->where('employee_name', 'like', '%' . request('end_with'));
            }
            if (request()->has('min_salary')) {// has is boolean method kung nag exist be si min_salary sa url
                $query->where('salary', '>=', request('min_salary'));
            }
            if (request()->has('max_salary')) {
                $query->where('salary', '<=', request('max_salary'));
            }
           $employees = $query->get();
           if ($employees->isEmpty()) {// not found
            return response()->json(['message' => 'No Employees Found'], 404);
           
        }
         return response()->json($employees);
        }
        public function store(Request $request)
        {
       $validated = $request->validate([// echeck data sent by user, missing anime and already used.
            'employee_name' => 'required|string|max:100|unique:employees,employee_name',
            'email' => 'required|email|unique:employees, email',
            'salary' => 'required|numeric|min:0',
            'hire_date' => 'required|date',
            'department_id' => 'required|exists:departments,department_id'
        ]);


        $employee = Employee::create($validated);
        return response()->json(['message' => 'Employee Added', 'data' => $employee], 201);
        }
   
        public function show(string $id)
        {
            $employee = Employee::with('department')->find($id);
       
        if (!$employee) {
            return response()->json(['message' => 'Employee Not Found'], 404);
        }


        return response()->json($employee);
        }
   
        public function update(Request $request, string $id)
        {
         $employee = Employee::find($id);
        if (!$employee) return response()->json(['message' => 'Employee Not Found'], 404);


        $employee->update($request->all());
        return response()->json(['message' => 'Employee Updated', 'data' => $employee]);
        }
   
        public function destroy(string $id)
        {
            $employee = Employee::find($id);
            if (!$employee) {
                return response()->json(['message' => 'Employee Not Found'], 404);
            }


            $employee->delete();
            return response()->json(['message' => 'Employee Deleted']);
        }  
}
