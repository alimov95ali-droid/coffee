@extends('layouts.otika')
@section('title')
  Create
@endsection

@section('content')
    <form action="{{route("teachers.store")}}" method="POST"  style="margin: 20px;" enctype="multipart/form-data">
    @csrf
      <div class="mb-12">
        <label for="for1">Name:</label>
        <input type="text" name="name" id="for1" class="form-control" placeholder="Name">
        @error('name'){{$message}}  @enderror
      </div>
      <div class="mb-3">
        <label for="for2">Email:</label>
        <input type="email" name="email" id="for2" class="form-control" placeholder="Email">
        @error('email'){{$message}}  @enderror
      </div>
      <div class="mb-3">
        <label for="for6">Number:</label>
        <input type="number" name="number" id="for6" class="form-control" placeholder="number">
        @error('number'){{$message}}  @enderror
      </div>
      <div class="mb-3">
        <label for="for3">Son:</label>
        <input type="number" name="son" id="for3" class="form-control" placeholder="Son">
        @error('son'){{$message}}  @enderror
      </div>
      <div class="mb-3">
        <label for="for4">Grup:</label>
        <input type="text" name="grup" id="for4" class="form-control" placeholder="Grup">
        @error('grup'){{$message}}  @enderror
      </div>
      <div class="mb-3">
        <label for="for5">Raqam:</label>
        <input type="number" name="raqam" id="for5" class="form-control" placeholder="Raqam">
      </div>
      <div class="mb-3">
        <label for="for6">Image:</label>
        <input type="file" name="image" id="for6" class="form-control" placeholder="image">
      </div>
      <div class="mb-3">
        <input type="submit"  value="submit"  class="form-control">
      </div>
    </form>
@endsection