@extends('layouts.otika')
@section('title')
  Update 
@endsection

@section('content')
    <form action="{{route("teachers.update", $teachers->id)}}" method="POST"  style="margin: 20px;" enctype="multipart/form-data">
    @csrf
    @method("PUT")
      <div class="mb-3">
        <label for="for1">Name:</label>
        <input type="text"  value="{{$teachers->name}}" name="name" id="for1" class="form-control" placeholder="Name">
      </div>
      <div class="mb-3">
        <label for="for2">Email:</label>
        <input type="email" value="{{$teachers->email}}" name="email" id="for2" class="form-control" placeholder="Email">
      </div>
      <div class="mb-3">
        <label for="for6">Number:</label>
        <input type="number" value="{{$teachers->number}}" name="number" id="for6" class="form-control" placeholder="number">
      </div>
      <div class="mb-3">
        <label for="for3">Son:</label>
        <input type="number"  value="{{$teachers->number}}" name="son" id="for3" class="form-control" placeholder="Son">
      </div>
      <div class="mb-3">
        <label for="for4">Grup:</label>
        <input type="text" value="{{$teachers->grup}}" name="grup" id="for4" class="form-control" placeholder="Grup">
      </div>
      <div class="mb-3">
        <label for="for5">Raqam:</label>
        <input type="number" value="{{$teachers->raqam}}" name="raqam" id="for5" class="form-control" placeholder="Raqam">
      </div>
      <div class="mb-3">
        <label for="for6">Rasm:</label>
        <input type="file" value="{{$teachers->image}}" name="image" id="for6" class="form-control" placeholder="Image">
      </div>
      <div class="mb-3">
        <input type="submit"  value="submit"  class="form-control">
      </div>
    </form>
@endsection