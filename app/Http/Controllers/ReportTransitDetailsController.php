<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportTransitDetailsRequest;
use App\Http\Requests\UpdateReportTransitDetailsRequest;
use App\Models\ReportTransitDetails;

class ReportTransitDetailsController extends Controller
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
     * @param  \App\Http\Requests\StoreReportTransitDetailsRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreReportTransitDetailsRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ReportTransitDetails  $reportTransitDetails
     * @return \Illuminate\Http\Response
     */
    public function show(ReportTransitDetails $reportTransitDetails)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ReportTransitDetails  $reportTransitDetails
     * @return \Illuminate\Http\Response
     */
    public function edit(ReportTransitDetails $reportTransitDetails)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateReportTransitDetailsRequest  $request
     * @param  \App\Models\ReportTransitDetails  $reportTransitDetails
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateReportTransitDetailsRequest $request, ReportTransitDetails $reportTransitDetails)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ReportTransitDetails  $reportTransitDetails
     * @return \Illuminate\Http\Response
     */
    public function destroy(ReportTransitDetails $reportTransitDetails)
    {
        //
    }
}
