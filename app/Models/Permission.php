<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;
    public function employee()
    {
        return $this->belongsTo(Employee::class, "employee_id");
    }
    public function user()
    {
        return $this->belongsTo(User::class, "user_id");
    }
    public function getRequiredData(string $editUrl,string $statusUrl,string $srNo):\stdClass{
        $doc = new \stdClass();
            $doc->sectionName =Utility::getPermissionTypeName($this->sectionName) ;
            $doc->employee = $this->employee->name;
            $doc->user = $this->user->name;
            $doc->valid = $this->valid;
            $doc->startDate = $this->startDate;
            $doc->endDate = $this->endDate;
            $doc->editUrl = route($editUrl,$this);
            $doc->statusUrl = route($statusUrl,$this);
            $doc->srNo=$srNo;
        return $doc;
    }
}
