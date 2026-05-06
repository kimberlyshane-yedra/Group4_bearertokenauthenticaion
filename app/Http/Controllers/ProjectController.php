<?php


namespace App\Http\Controllers;
use App\Models\Project;
use App\Models\Department;
use App\Models\Employee;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class ProjectController extends Controller
{
 public function index(){
       $query = Project::query();
            if (request()->has('start_with')) {
                $query->where('project_name', 'like', request('start_with') . '%');
            }
            if (request()->has('end_with')) {
                $query->where('project_name', 'like', '%' . request('end_with'));
            }
           $projects = $query->get();
           if ($projects->isEmpty()) {
            return response()->json(['message' => 'No Projects Found'], 404);
           
        }
         return response()->json($projects);
        }


        public function store(Request $request)
        {
       $validated = $request->validate([
            'project_name' => 'required|string|max:100|unique:projects,project_name',
            'department_id' => 'required|exists:departments,department_id'
        ]);


        $project = Project::create($validated);
        return response()->json(['message' => 'Project Added', 'data' => $project], 201);
        }
   
        public function show(string $id)
        {
            $project = Project::with('department')->find($id);
       
        if (!$project) {
            return response()->json(['message' => 'Project Not Found'], 404);
        }


        }
   
        public function update(Request $request, string $id)
        {
         $project = Project::find($id);
        if (!$project) return response()->json(['message' => 'Project Not Found'], 404);


        $project->update($request->all());
        return response()->json(['message' => 'Project Updated', 'data' => $project]);
        }
   
        public function destroy(string $id)
        {
            $project = Project::find($id);
            if (!$project) {
                return response()->json(['message' => 'Project Not Found'], 404);
            }


            $project->delete();
            return response()->json(['message' => 'Project Deleted']);
        }}
