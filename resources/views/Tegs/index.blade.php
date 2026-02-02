@extends('layouts.otika')

@section('content')
<div class="col-lg-12" >

    <a href="{{route('tegs.create')}}" class="btn btn-primary">Create</a>
   </div>
   <div >
      <table class="table table-bordered table-hover">
          <thead>
            <tr>
                <th>Id</th>
                <th>name_uz</th>
                <th>name_ru</th>
                <th>slug</th>
                <th>action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($tegs as $teg)
            <tr>
                <td>{{$teg->id}}</td>
                <td>{{$teg->name_uz}}</td>
                <td>{{$teg->name_ru}}</td>
                <td>{{$teg->slug}}</td>
                <td>
                    <a href="{{route("tegs.show", $teg->id)}}"  class="btn btn-info">View</a>
                    <a href="{{route("tegs.edit",$teg->id)}}"  class="btn btn-primary">Edit</a>
                   <form   style="display:inline-block" action="{{route("tegs.destroy", $teg->id)}}" method="POST">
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
   </div>

@endsection