@extends('layouts.otika')

@section('content')
    <div class="col-lg-2">
        <a href="{{ route("categories.index") }} " class="btn btn-primary">Back</a> 
    </div>
    <div>
    <table class="table table-bordered table-hover">
       <tr>
        <th>Id<td>{{ $category->id }}</td></th>
        <th>Name_uz<td>{{ $category->name_uz}}</td></th>
        <th>Name_ru<td>{{ $category->name_ru}}</td></th>
        <th>Meta_keywords<td>{{ $category->meta_keywords}}</td></th>
        <th>Meta_description<td>{{ $category->meta_description}}</td></th>
        <th>Meta_title<td>{{ $category->meta_title}}</td></th>
       </tr>
    </table>
  </div>
@endsection