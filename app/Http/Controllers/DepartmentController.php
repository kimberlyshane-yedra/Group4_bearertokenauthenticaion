<?php


namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Http\Controllers\Controller;




class DepartmentController extends Controller
{
        public function index()
        {
            $query = Department::query();
            if (request()->has('start_with')) {// check url
                $query->where('department_name', 'like', request('start_with') . '%');// start with letter
            }
            if (request()->has('end_with')) {
                $query->where('department_name', 'like', '%' . request('end_with'));// end with letter
            }
           $departments = $query->get();
           if ($departments->isEmpty()) {// pag wala nakuha
            return response()->json(['message' => 'No Departments Found'], 404);//Not found
           
        }
         return response()->json($departments);// return as  json 
        }


        public function store(Request $request)//add
        {
       $validated = $request->validate([
            'department_name' => 'required|string|max:100|unique:departments,department_name'
        ]);


        $dept = Department::create($validated);
        return response()->json(['message' => 'Department Added', 'data' => $dept], 201);// suuccessful
        }
   
        public function show(string $id)//by id and  specific 
        {
            $dept = Department::with(['employees', 'projects'])->find($id);// get departments and every employees and project links to it 
       
        if (!$dept) {
            return response()->json(['message' => 'Department Not Found'], 404);
        }
//"department_info": { "department_id": 1, "department_name": "IT Department", "employees": [...], "projects": [...] }, "analytics": { "employee_count": 50, "average_salary": 45000, "total_projects": 5 } 
        // ANALYTICS
        return response()->json([
            'department_info' => $dept,
            'analytics' => [
                'employee_count' => $dept->employees->count(),// counts number of employees in dept id
                'average_salary' => $dept->employees->avg('salary'),// per department
                'total_projects' => $dept->projects->count(),// in dept also
            ]
        ]);
        }


        public function update(Request $request, string $id)// request containing what the user sent, id  is the address which to open
        {
         $dept = Department::find($id);// based by id
        if (!$dept) return response()->json(['message' => 'DepartmentNot Found'], 404);// if wala match


        $dept->update($request->all());// all data changed 
        return response()->json(['message' => 'Department Updated', 'data' => $dept]);
        }
   


        public function destroy(string $id)// delete by id
        {
            $dept = Department::find($id);
            if (!$dept) {
                return response()->json(['message' => 'Department Not Found'], 404);
            }


            $dept->delete();
            return response()->json(['message' => 'Department Deleted']);
        }
//"average_salary": 45000 


        public function employeeCount($id)
        {
            $dept = Department::with('employees')->find($id);
            if (!$dept) return response()->json(['message' => 'Department Not Found'], 404);


            return response()->json(['employee_count' => $dept->employees->count()]);
        }


        public function averageSalary($id)
        {
            $dept = Department::with('employees')->find($id);
            if (!$dept) return response()->json(['message' => 'Department Not Found'], 404);


            return response()->json(['average_salary' => $dept->employees->avg('salary')]);
        }


        public function totalProjects($id)
        {
            $dept = Department::with('projects')->find($id);
            if (!$dept) return response()->json(['message' => 'Department Not Found'], 404);


            return response()->json(['total_projects' => $dept->projects->count()]);
        }


}




