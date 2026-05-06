<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Employee extends Model
{
     use HasFactory;
     public $timestamps = false;
    protected $primaryKey = 'employee_id';// identification(primary Key), protected ( only the class and children can change) 
    protected $fillable = [ // for user input, safety.
        'employee_name',
        'email',
        'salary',
        'hire_date',
        'department_id'
    ];


    /* ELOQUENT RELATIONSHIP:
       many-to-One - Maraming employee ang nasa isang department.
    */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}


