<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Department extends Model
{
  use HasFactory;// allow create dummy data in seeders
    public $timestamps = false;
    protected $primaryKey = 'department_id';
    protected $fillable = ['department_name'];


    public function employees()
    {
        return $this->hasMany(Employee::class, 'department_id', 'department_id');// one department have many employee
    }


    public function projects()
    {
        return $this->hasMany(Project::class, 'department_id', 'department_id');
    }  
}









