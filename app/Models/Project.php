<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Project extends Model
{
     use HasFactory;
     public $timestamps = false;
     protected $table = 'project';// 
    protected $primaryKey = 'project_id';


    protected $fillable = [// security mass  assignment  safety check 
        'project_name',
        'department_id'
    ];


    /* ELOQUENT RELATIONSHIP:
         many-to-One - Maraming project ang nasa isang department.
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
