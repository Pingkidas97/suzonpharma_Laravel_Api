<?php

namespace App\Http\Controllers;

use App\Models\Chemist;
use App\Models\Utility;
use Illuminate\Http\Request;

class ChemistController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Chemist  $chemist
     * @return \Illuminate\Http\Response
     */
    public function show(Chemist $chemist)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Chemist  $chemist
     * @return \Illuminate\Http\Response
     */
    public function edit(Chemist $chemist)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Chemist  $chemist
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Chemist $chemist)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Chemist  $chemist
     * @return \Illuminate\Http\Response
     */
    public function destroy(Chemist $chemist)
    {
        //
    }
    public function showEmployee(Request $request,Chemist $chemist=null)
    {
        if($chemist==null)
        {
            $page=$request->page;
            $search=strtolower ($request->search);
            if($page == null)$page = 1;
            $count = 6;
            $chemists=Chemist::all();
            if($search!=null){
                $chemists = $chemists->filter(function($emp, $i)use($search){
                    // dump($emp, $emp->headQuarter, $emp->designation, $emp->creator);
                    return strpos(strtolower($emp->name), $search)!==false||strpos(strtolower($emp->email), $search)!==false||strpos($emp->phone, $search)!==false;
                });
            }
            $lastPage = ($chemists->count()%$count == 0)? intdiv($chemists->count(), $count):intdiv($chemists->count(), $count)+1;

            $chemists=$chemists->values()->skip(($page-1)*$count)->take($count)->all();
            $emps = collect();
            $lastno=($page-1)*$count;
            foreach($chemists as $chemist){
                $lastno++;
                $editUrl = "admin.chemist.show";
                $statusUrl = "admin.chemist.status";
                $emps=$emps->concat([$chemist->getRequiredData($editUrl,$statusUrl,$lastno)]);
            }

            $parameters = array();
            if(!empty($search)){
                $parameters["search"] = $search;
            }
            $editUrl = "admin.chemist.show";

            return response()->json(["chemists"=>$emps,"pagination"=>Utility::getPagination($page,$lastPage,$parameters,$editUrl),"type"=>"chemistList","dashboardUrl"=>route("admin.dashboard"),"searchUrl"=>route("admin.chemist.show"),"storeUrl"=>route("admin.chemist.store"),"csrf"=>csrf_token()],201);

            // return response()->json(["chemists"=>($chemists->values()->skip(($page-1)*$count)->take($count)->all()),"lastPage"=>$lastPage, "currentPage"=>($chemists->count() == 0)?0:intval($page),"type"=>"employeeList","dashboardUrl"=>route("admin.dashboard"),"url"=>route("admin.chemist.show"),"csrf"=>csrf_token(),"locations"=>Location::all(),"designations"=>Deesignation::all(),"managers"=>chemist::all(),"search"=> $request->search],201);

            //return response()->json(['chemists'=>chemist::all()],201);
        }

        return response()->json(['chemist'=>$chemist,"type"=>"chemist","dashboardUrl"=>route("admin.dashboard"),'locations'=>Location::all(),"designations"=>Deesignation::all(),"managers"=>chemist::all(),"url"=>route("admin.chemist.show"),"csrf"=>csrf_token()],201);
    }

    public function storeEmployee(Request $request ,chemist $chemist=null)
    {
            $rules=[
                'name' => 'required|string|max:255',
                'phone' => 'required|digits_between:10,15|unique:chemists,phone'.(isset($chemist)?",".$chemist->id:""),
                'email' => 'required|email|max:255|unique:chemists,email'.(isset($chemist)?",".$chemist->id:""),
                'doj'=> 'required|date',
                'location_id'=> 'required|exists:locations,id|integer',
                'designation_id'=> 'required|exists:deesignations,id|integer',
                'manager_id'=> 'required|exists:chemists,id|integer',
                'status'=> 'nullable',
                ];
            // $employeemsg=[
            //     'name.required' => 'Name is required',
            //     'role.required' => 'Role is required'
            // ];
            // $values = $request->validate($rules, $employeemsg);
            $values = $request->validate($rules);
            if($chemist==null)
            {
                $chemist = new chemist;
                $details['pwd']=Utility::generatePassword();
                $details['email']=$request->email;
                Mail::to($request->email)->send(new employeeMail($details));
                $chemist->password=Hash::make($details['pwd']);
                // $chemist->password=Hash::make('1234');
                if (Mail::failures()) {
                    dd(Mail::failures());
                    return response()->Fail('Sorry! Please try again latter');
                }

            }

            $chemist->name = $values["name"];
            $chemist->phone = $values["phone"];
            $chemist->doj = $values["doj"];
            $chemist->email = $values["email"];
            $chemist->status = $values["status"]??1;
            $chemist->designation()->associate(Deesignation::find($values["designation_id"]));
            $chemist->manager()->associate(chemist::find($values["manager_id"]));
            $chemist->headQuarter()->associate(Location::find($values["location_id"]));
            $chemist->creator()->associate(Auth::user());
            $chemist->save();
            $msg1='Mail Sent Successfully';
            $msg='Great! chemist Successfully Store ';
            return response()->json(['message'=>$msg,'email'=>$msg1],201);


    }
    public function statusEmployee(Employee $employee)
    {
        $employee->status=($employee->status=='1')? '0':'1';
        $employee->save();
       return response()->json(['message'=>'Status Update Succesfully'],201);

    }

}
