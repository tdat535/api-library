<?php

namespace App\Http\Controllers;

use App\Models\RefreshToken;
use App\Http\Requests\StoreRefreshTokenRequest;
use App\Http\Requests\UpdateRefreshTokenRequest;

class RefreshTokenController extends Controller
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
     * @param  \App\Http\Requests\StoreRefreshTokenRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRefreshTokenRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\RefreshToken  $refreshToken
     * @return \Illuminate\Http\Response
     */
    public function show(RefreshToken $refreshToken)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RefreshToken  $refreshToken
     * @return \Illuminate\Http\Response
     */
    public function edit(RefreshToken $refreshToken)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateRefreshTokenRequest  $request
     * @param  \App\Models\RefreshToken  $refreshToken
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRefreshTokenRequest $request, RefreshToken $refreshToken)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RefreshToken  $refreshToken
     * @return \Illuminate\Http\Response
     */
    public function destroy(RefreshToken $refreshToken)
    {
        //
    }
}
