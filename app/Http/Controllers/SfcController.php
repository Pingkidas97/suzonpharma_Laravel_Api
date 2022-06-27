<?php
namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Sfc;
use App\Models\Utility;
use Illuminate\Http\Request;

class SfcController extends Controller
{

    public function showsfc(Request $request, Sfc $sfc = null)
    {
        if ($sfc == null) {
            $page = $request->page;
            $search = strtolower($request->search);
            if ($page == null)
                $page = 1;
            $count = 10;
            $sfcs = Sfc::all();
            if ($search != null) {
                $sfcs = $sfcs->filter(function ($emp, $i) use ($search) {
                    return strpos($emp->distance, $search) !== false || strpos(strtolower($emp->Location1->name), $search) !== false || strpos(strtolower($emp->Location2->name), $search) !== false;
                });
            }
            $lastPage = ($sfcs->count() % $count == 0) ? intdiv($sfcs->count(), $count) : intdiv($sfcs->count(), $count) + 1;

            $sfcs = $sfcs->values()
                ->skip(($page - 1) * $count)
                ->take($count)
                ->all();
            $emps = collect();
            $lastno = ($page - 1) * $count;
            foreach ($sfcs as $sfc) {
                $lastno ++;
                $editUrl = "admin.sfc.show";
                $emps = $emps->concat([
                    $sfc->getRequiredData($editUrl, $lastno)
                ]);
            }

            $parameters = array();
            if (! empty($search)) {
                $parameters["search"] = $search;
            }
            $editUrl = "admin.sfc.show";

            return response()->json([
                "sfcs" => $emps,
                "pagination" => Utility::getPagination($page, $lastPage, $parameters, $editUrl),
                "type" => "sfcs",
                "dashboardUrl" => route("admin.dashboard"),
                "searchUrl" => route("admin.sfc.show"),
                'locations' => Location::all(),
                "storeUrl" => route("admin.sfc.store"),
                "search" => $request->search,
                "csrf" => csrf_token()
            ], 201);
        }
        return response()->json([
            'sfc' => $sfc,
            "type" => "sfc",
            "dashboardUrl" => route("admin.dashboard"),
            "url" => route("admin.sfc.store", $sfc),
            'locations' => Location::all(),
            "csrf" => csrf_token()
        ], 201);
    }

    public function getDistance(Request $request,Location $l1,Location $l2)
    {
        $distance = Sfc::where([
            [
                "location_id1",
                "=",
                $l1->id
            ],
            [
                "location_id2",
                "=",
                $l2->id
            ]
        ])->orWhere([
            [
                "location_id1",
                "=",
                $l2->id
            ],
            [
                "location_id2",
                "=",
                $l1->id
            ]
        ])->get('distance')->first();
        if($distance==null){
            $distance=0;
        }else{
            $distance = $distance->distance;
        }
        return response()->json([
            'distance' => $distance,'type'=>'showDistance','url'=>route('employee.sfc.distance')
        ]);
    }
    public function storesfc(Request $request, Sfc $sfc = null)
    {
        $rules = [
            'location_id1' => 'required|exists:locations,id|integer',
            'location_id2' => 'required|exists:locations,id|integer|different:location_id1',
            'distance' => 'required|numeric|min:1'
        ];
        $rulemsg = [
            'location_id2.different' => "Both the location must be different."
        ];
        $values = $request->validate($rules, $rulemsg);
        $query = Sfc::where([
            [
                "location_id1",
                "=",
                $values["location_id1"]
            ],
            [
                "location_id2",
                "=",
                $values["location_id2"]
            ]
        ])->orWhere([
            [
                "location_id1",
                "=",
                $values["location_id2"]
            ],
            [
                "location_id2",
                "=",
                $values["location_id1"]
            ]
        ]);
        if ($sfc != null) {
            $query = $query->where("id", "<>", $sfc->id);
        }
        if ($query->get()->count() > 0) {
            return response()->json([
                'message' => "The given data was invalid.",
                "errors" => [
                    "location_id2" => "SFC for choosen locations already exists."
                ]
            ], 422);
        }

        if ($sfc == null) {
            $sfc = new Sfc();
        }

        $sfc->location_id1 = $values["location_id1"];
        $sfc->location_id2 = $values["location_id2"];
        $sfc->distance = $values["distance"];
        $sfc->save();
        $msg = 'Great! SFC Successfully Stored ';
        return response()->json([
            'message' => $msg
        ], 201);
    }
}
