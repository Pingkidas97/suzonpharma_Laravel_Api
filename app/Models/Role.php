<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $fillable = [
        'role_name',
        'manage_employee',
        'view_reports',
        'create_emp_role',
        'create_admin_role',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function getRequiredData(string $editUrl,string $srNo):\stdClass{
        $emps = new \stdClass();
        $emps->id = $this->id;
        $emps->name = $this->name;
        $emps->editUrl = route($editUrl,$this);
        $emps->srNo=$srNo;
        return $emps;
    }
}
