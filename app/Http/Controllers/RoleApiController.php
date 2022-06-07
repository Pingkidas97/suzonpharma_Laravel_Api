<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Utility;
use Illuminate\Http\Request;

class RoleApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

}