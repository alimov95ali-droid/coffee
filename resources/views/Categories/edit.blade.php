@extends('layouts.otika')

@section('content')
    <form action="{{ route("categories.update", $categories->id)}}" method="POST">
        @csrf
        @method("PUT")
        <div class="mb-3"> 
           <lable for="1">Name_uz:</lable>
           <input type="text"  class="form-control" value="{{ $categories->name_uz }}" name="name_uz" placeholder="name_uz" id="1">
        </div>
        <div class="mb-3"> 
            <lable for="2">Name_ru:</lable>
            <input type="text"  class="form-control" value="{{ $categories->name_ru }}" name="name_ru" placeholder="name_ru" id="2">
        </div>
        <div class="mb-3"> 
            <lable for="3">Meta_title</lable>
            <input type="text"  class="form-control" value="{{ $categories->meta_title }}" name="meta_title" placeholder="meta_title" id="3">
        </div>
        <div class="mb-3"> 
            <lable for="4">Meta_keywords</lable>
            <input type="text"  class="form-control" value="{{ $categories->meta_keywords }}" name="meta_keywords" placeholder="meta_keywords" id="4">
        </div>
        <div class="mb-3"> 
            <lable for="5">Meta_keywords</lable>
            <input type="text"  class="form-control" value="{{ $categories->meta_description }}" name="meta_description" placeholder="meta_description" id="5">
        </div>
        <div class="mb-3"> 
            <input type="submit" value="submit" class="form-control">
        </div>
    </form>
@endsection