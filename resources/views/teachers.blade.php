@extends('layouts.otika')
@section('title')
  Teachers 
@endsection
@section('content')
   <div class="col-lg-12" >

    <a href="{{route('teachers.create')}}" class="btn btn-primary">Create</a>
   </div>
   <div >
      <table class="table table-bordered table-hover">
          <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Number</th>
                <th>Email</th>
                <th>Son</th>
                <th>Grup</th>
                <th>Raqam</th>
                <th>image</th>
                <th>Active</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($teachers as $teacher)
            <tr>
                <td>{{$teacher->id}}</td>
                <td>{{$teacher->name}}</td>
                <td>{{$teacher->number}}</td>
                <td>{{$teacher->email}}</td>
                <td>{{$teacher->son}}</td>
                <td>{{$teacher->grup}}</td>
                <td>{{$teacher->raqam}}</td>
                <td><img src="images/{{$teacher->image}}"  width="100px"  alt="rasm"></td>
                <td>
                    <a href="{{route("teachers.show", $teacher->id)}}"  class="btn btn-info">View</a>
                    <a href="{{route("teachers.edit",$teacher->id)}}"  class="btn btn-primary">Edit</a>
                   <form   style="display:inline-block" action="{{route("teachers.destroy", $teacher->id)}}" method="POST">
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
@endsection