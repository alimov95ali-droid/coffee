<?php
namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Category;
use App\Models\Teg;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $posts=Post::all();
       return view("Posts.index", compact("posts"));  
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    { 
        $categorys=Category::all();
        $tegs=Teg::all();
        return view('Posts.create', compact("categorys","tegs"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    { 
        $info=$request->all();
        if ($request->hasFile("image")) {
        $file=$request->file("image");
        $fileName=time()."-".$file->getClientOriginalName();
        $file->move('images/img/', $fileName);
        $info['image']=$fileName;
       }
       $info['slug']=Str::slug($request->title_uz);
       $post=Post::create($info);
       $post->tegs()->attach($request->tegs);
       return redirect()->route("posts.index");
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $posts=Post::FindOrFail($id);
        return view("Posts.show", compact("posts"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    { 
        $tegs=Teg::all();
        $categorys=Category::all();
        $posts=Post::FindOrFail($id);
        return view("Posts.edit", compact("posts","categorys", "tegs"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $posts=Post::FindOrFail($id);
        $info=$request->all();
        if(empty($request->is_special)){
          $info['is_special']=0;
        }
        if ($request->hasFile('image')) {
           $file=$request->file("image");
           $file_name=time()."-".$file->getClientOriginalName();
           $file->move("images/img", $file_name);
           $info['image']=$file_name;
        }
        $posts->update($info);
        $posts->tegs()->sync($request->tegs);
        return redirect()->route("posts.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       
        Post::destroy($id);
        return redirect()->route("posts.index");
    }
}
