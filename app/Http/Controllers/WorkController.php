<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    public function showWork(Request $request ,Work $Work=null)
    {

        if($Work==null)
        {
            $page=$request->page;
            $search= $request->search;
            if($page == null)$page = 1;
            $count = 6;
            $works=Work::all();
            if($search!=null){
                $works = $works->filter(function($emp, $i)use($search){
                    // dump($emp, $emp->headQuarter, $emp->designation, $emp->creator);
                    return strpos($emp->name, $search)!==false;
                });
            }
            $lastPage = ($works->count()%$count == 0)? intdiv($works->count(), $count):intdiv($works->count(), $count)+1;
            return response()->json(["works"=>($works->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($works->count() == 0)?0:intval($page),"type"=>"deesignationList","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.Work.show"),"csrf"=>csrf_token(),"search"=> $request->search],201);
        }
        return response()->json(['Work'=>$Work,"type"=>"Work","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.Work.show"),"csrf"=>csrf_token()],201);


        // if($Work==null)
        // {
        //     return response()->json(['designations'=>Work::all()],201);
        // }
        // return response()->json(['designations'=>$Work],201);
    }

    public function storeWork(Request $request ,Work $Work=null)
    {

            $rules=[
                'name' => 'required|string|max:255|unique:works,name'.(isset($Work)?",".$Work->id:""),
                ];
            $deesignationmsg=[
                'name.required' => 'Name is required'
            ];
            $values = $request->validate($rules, $deesignationmsg);
            if($Work==null)
            {
                $Work = new Work();

            }

            $Work->name = $values["name"];
            $Work->save();
            $msg1='Mail Sent Successfully';
            $msg='Great! Work Successfully Stored ';
            return response()->json(['message'=>$msg],201);


    }
    public function destroyWork(Work $Work)
    {
        if($Work->employees->count()>0)
        {
            return back()->with('error', 'Employees are Allocated in this role!');
        }
        $Work->delete();
        return response()->json(['Message'=>'Designation delete successfully'],201);
    }
}
