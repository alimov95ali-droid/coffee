<?php

namespace App\Http\Controllers;

use App\Models\Teg;
use Illuminate\Http\Request;

class TegController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tegs=Teg::all();
        return view("Tegs.index",['tegs'=>$tegs]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("Tegs.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Teg $tegs)
    {
        $info=$request->all();
        $info["slug"]=\Str::slug($request->name_uz);
        $tegs->create($info);
        return redirect()->route("tegs.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Teg $teg)
    {
        return view("Tegs.show",['teg'=>$teg]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teg $teg)
    {
        return view("Tegs.edit",['teg'=>$teg]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teg $teg)
    {
        $info['slug']=\Str::slug($request->name_uz);
        $teg->update($info);
        return redirect()->route("tegs.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Teg $teg)
    {
        $teg->destroy($request->all());
        return redirect()->route("tegs.index");
    }
}
