<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeVisitable extends Model
{
    use HasFactory;
    
    protected $table = 'employee_visitable';

    protected function setKeysForSaveQuery($query)
    {
        $query->where("employee_id", '=', $this->getAttribute("employee_id"))
            ->where("visitable_id", '=', $this->getAttribute("visitable_id"));

        return $query;
    }

    public function visitableCategory()
    {
        return $this->belongsTo(VisitableCategory::class, "category_id");
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, "employee_id");
    }

    public function visitable()
    {
        return $this->belongsTo(Visitable::class, "visitable_id");
    }
}
