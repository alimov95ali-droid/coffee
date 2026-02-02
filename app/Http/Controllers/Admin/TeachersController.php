<?php

namespace App\Http\Controllers\Admin;
use App\Http\Requests\StoreValidateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
class TeachersController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $teachers = Teacher::all();
        return view("teachers",["teachers"=>$teachers]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Teacher $teachers)
    {
        $info=$request->all();
        if ($request->hasFile("image")) {
           $file=$request->file("image");
           $fileName=time()."-". $file->getClientOriginalName();
           $file->move('images/', $fileName);
           $info['image']=$fileName;
        }
        $teachers->create($info);
        return redirect()->route("teachers.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $teachers=Teacher::findOrFail($id);
        return view('show', compact('teachers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $teachers=Teacher::findOrFail($id);
        return view('edit', compact('teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $teachers=Teacher::findOrFail($id);
        $info=$request->all();
        if ($request->hasFile("image")) {
           $file=$request->file("image");
           $fileName=time()."-". $file->getClientOriginalName();
           $file->move('images/', $fileName);
           $info['image']=$fileName;
        }
        $teachers->update($info);
        return redirect()->route("teachers.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       Teacher::destroy($id);
       return redirect()->route("teachers.index");  
    }
}
