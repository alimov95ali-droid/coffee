@extends('layouts.otika')
@section('title')
  Create
@endsection

@section('content')
    <form action="{{route("categories.store")}}" method="POST"  style="margin: 20px;">
    @csrf
      <div class="mb-12">
        <label for="for1">Name_uz:</label>
        <input type="text" name="name_uz" id="for1" class="form-control" placeholder="Name_uz">
        @error('name_uz'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for2">Name_ru:</label>
        <input type="text" name="name_ru" id="for2" class="form-control" placeholder="Name_ru">
        @error('name_ru'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for3">Meta_Title:</label>
        <input type="text" name="meta_title" id="for3" class="form-control" placeholder="Meta_Title">
        @error('meta_title'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for4">Meta_Description:</label>
        <input type="text" name="meta_description" id="for4" class="form-control" placeholder="Meta_Description">
        @error('mate_description'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for5">Meta_Keywords:</label>
        <input type="text" name="meta_keywords" id="for5" class="form-control" placeholder="Meta_Keywords">
        @error('mate_keywords'){{$message}}  @enderror
      </div>
      <div class="mb-3">
        <input type="submit"  value="submit"  class="form-control">
      </div>
    </form>
@endsection