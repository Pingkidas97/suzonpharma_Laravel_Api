<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSfcRequest;
use App\Http\Requests\UpdateSfcRequest;
use App\Models\Sfc;

class SfcController extends Controller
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
     * @param  \App\Http\Requests\StoreSfcRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSfcRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Sfc  $sfc
     * @return \Illuminate\Http\Response
     */
    public function show(Sfc $sfc)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Sfc  $sfc
     * @return \Illuminate\Http\Response
     */
    public function edit(Sfc $sfc)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateSfcRequest  $request
     * @param  \App\Models\Sfc  $sfc
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSfcRequest $request, Sfc $sfc)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Sfc  $sfc
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sfc $sfc)
    {
        //
    }
}
