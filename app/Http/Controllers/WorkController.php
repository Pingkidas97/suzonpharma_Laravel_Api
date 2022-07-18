<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Utility;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkController extends Controller
{

    public function showWork(Request $request, Work $work = null)
    {
        if ($work == null) {
            $page = $request->page;
            $search = strtolower($request->search);
            if ($page == null)
                $page = 1;
            $count = 10;
            $works = Work::all();
            if ($search != null) {
                $works = $works->filter(function ($emp, $i) use ($search) {
                    return strpos(strtolower($emp->name), $search) !== false;
                });
            }
            $lastPage = ($works->count() % $count == 0) ? intdiv($works->count(), $count) : intdiv($works->count(), $count) + 1;

            $works = $works->values()
                ->skip(($page - 1) * $count)
                ->take($count)
                ->all();
            $wrks = collect();
            $lastno = ($page - 1) * $count;
            foreach ($works as $work) {
                $editUrl = "admin.work.show";
                $lastno ++;
                $wrks = $wrks->concat([
                    $work->getRequiredData($editUrl, $lastno)
                ]);
            }

            $parameters = array();
            if (! empty($search)) {
                $parameters["search"] = $search;
            }
            $editUrl = "admin.work.show";

            return response()->json([
                "works" => $wrks,
                "pagination" => Utility::getPagination($page, $lastPage, $parameters, $editUrl),
                "type" => "workList",
                "dashboardUrl" => route("admin.dashboard"),
                "searchUrl" => route("admin.work.show"),
                "storeUrl" => route("admin.work.store"),
                "search" => $request->search,
                "csrf" => csrf_token()
            ], 201);

            // return response()->json(["works"=>($works->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($works->count() == 0)?0:intval($page),"type"=>"workList","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.work.show"),"csrf"=>csrf_token(),"search"=> $request->search],201);
        }
        return response()->json([
            'work' => $work,
            "type" => "work",
            "dashboardUrl" => route("admin.dashboard"),
            "url" => route("admin.work.show"),
            "csrf" => csrf_token()
        ], 201);
    }

    public function storeWork(Request $request, Work $work = null)
    {
        $rules = [
            'name' => 'required|string|max:255|unique:works,name' . (isset($work) ? "," . $work->id : "")
        ];
        $deesignationmsg = [
            'name.required' => 'Name is required'
        ];
        $values = $request->validate($rules, $deesignationmsg);
        if ($work == null) {
            $work = new Work();
        }

        $work->name = $values["name"];
        $work->save();
        // $msg1 = 'Mail Sent Successfully';
        $msg = 'Great! Work Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }

    public function destroyWork(Work $work)
    {
        if ($work->employees->count() > 0) {
            return back()->with('error', 'Employees are Allocated in this role!');
        }
        $work->delete();
        return response()->json([
            'Message' => 'Designation delete successfully'
        ], 201);
    }

    public function getWorkDetails(Request $request, Work $work)
    {
        if (isset($request->lat)) {
            $geoLocation["lat"] = $request->lat;
            $geoLocation["long"] = $request->long;
        }
        $fieldworks = $work->fieldWork;
        $user = Auth::user();
        if (get_class($user) == Employee::class) {
            $returnArray = Utility::getFieldWorkDetails($fieldworks, $user, $work->id, $geoLocation ?? null);
            // $responseArray["type"]="fieldDetails";
            return response()->json([
                "type" => "fieldDetails",
                "content" => $returnArray
            ], 201);
        } else {
            return response('You Are Not Authorized To Create Plan')->json(401);
        }
    }

    public function getWorkDetailsReport(Request $request, Work $work)
    {
        $fieldworks = $work->reportFieldWork;
        if (isset($request->lat)) {
            $geoLocation["lat"] = $request->lat;
            $geoLocation["long"] = $request->long;
        }
        $user = Auth::user();
        if (get_class($user) == Employee::class) {
            $returnArray = Utility::getFieldWorkDetails($fieldworks, $user, $work->id, $geoLocation ?? null);
            // $responseArray["type"]="fieldDetails";
            return response()->json([
                "type" => "reportfieldDetails",
                "content" => $returnArray
            ], 201);
        } else {
            return response('You Are Not Authorized To Create Plan')->json(401);
        }
    }
}
