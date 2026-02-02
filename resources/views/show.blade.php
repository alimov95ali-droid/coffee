
@extends('layouts.otika')
@section('title')
  Show 
@endsection
@section('content')
   <div class="col-lg-2">
    <a href="{{route('teachers.index')}}" class="btn btn-primary">Back</a>
   </div>
   <div>
    <table class="table table-bordered table-hover">
        <tr>
            <th>Id<td>{{$teachers->id}}</td></th>
            <th>Name<td>{{$teachers->name}}</td></th>
            <th>Email<td>{{$teachers->email}}</td></th>
            <th>Grup<td>{{$teachers->grup}}</td></th>
            <th>Rasm<td><img src="/images/{{$teachers->image}}"  width="100px"  alt="rasm"></td></th>
        </tr>
    </table>
   </div>
@endsection