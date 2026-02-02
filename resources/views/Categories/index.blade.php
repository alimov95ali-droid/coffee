@extends('layouts.otika')
@section('content')
<div class="col-lg-12" >

    <a href="{{route('categories.create')}}" class="btn btn-primary">Create</a>
   </div>
   <div >
      <table class="table table-bordered table-hover">
          <thead>
            <tr>
                <th>Id</th>
                <th>name_uz</th>
                <th>name_ru</th>
                <th>slug</th>
                <th>meta_title</th>
                <th>meta_description</th>
                <th>meta_keywords</th>
                <th>Created_at</th>
                <th>Updated_at</th>
                <th>action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($categoriess as $categories)
            <tr>
                <td>{{$categories->id}}</td>
                <td>{{$categories->name_uz}}</td>
                <td>{{$categories->name_ru}}</td>
                <td>{{$categories->slug}}</td>
                <td>{{ $categories->meta_description }}</td>
                <td>{{$categories->meta_title}}</td>
                <td>{{$categories->meta_keywords}}</td>
                <td>{{$categories->created_at}}</td>
                <td>{{$categories->updated_at}}</td>
                <td>
                    <a href="{{route("categories.show", $categories->id)}}"  class="btn btn-info">View</a>
                    <a href="{{route("categories.edit",$categories->id)}}"  class="btn btn-primary">Edit</a>
                   <form   style="display:inline-block" action="{{route("categories.destroy", $categories->id)}}" method="POST">
                    @csrf
                    @method("DELETE")
                    <x-button type="danger" text="Delete"/>
                   </form>
                </td>
            </tr> 
            @endforeach
          </tbody>
      </table>
   </div>
   </div>  
   <div class="card-footer text-right">
    <nav class="d-inline-block">
      {{ $categoriess->links() }}
    </nav>
   </div>
@endsection