<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitableCategory extends Model
{
    use HasFactory;

    public function employeeVisitables(){
        return $this->hasMany(EmployeeVisitable::class, "category_id");
    }
    
    public static function getAllCategories() {
        $categories = VisitableCategory::all(["id","name"]);
        return $categories;
    }
}
