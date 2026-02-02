@extends('layouts.otika')

@section('content')
<form action="{{route("posts.update",$posts->id)}}"  method="POST"  style="margin: 20px;" enctype="multipart/form-data">
    @csrf
    @method("PUT")
      <div class="mb-12">
        <label for="for1">Title_uz:</label>
        <input type="text" name="title_uz" value="{{ $posts->title_uz }}" id="for1" class="form-control" placeholder="Title_uz">
        @error('title_uz'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for1">Title_ru:</label>
        <input type="text" name="title_ru" id="for1" value="{{ $posts->title_ru }}" class="form-control" placeholder="title_ru">
        @error('title_ru'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for1">Body_uz:</label>
        <input type="text" name="body_uz" id="for1" value="{{ $posts->body_uz }}" class="form-control" placeholder="body_uz">
        @error('body_uz'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for1">Body_ru:</label>
        <input type="text" name="body_ru" id="for1" value="{{ $posts->body_ru }}" class="form-control" placeholder="Body_ru">
        @error('body_ru'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for1">Image:</label>
        <input type="file" name="image" value="{{ $posts->image }}" id="for1" class="form-control" >
        @error('image'){{$message}}  @enderror
      </div>
      <div class="mb-12"  >
        <label for="for1">Category_id</label>
       <select  name="category_id" class="form-control">
        <option>Category_id</option>
        @foreach ($categorys as $category)
          <option value="{{ $category->id }}">{{ $category->name_uz }}</option>
        @endforeach
       </select>
        @error('category_id'){{$message}}  @enderror
      </div>
      <div class="mb-12"  >
        <label for="for1">tegs</label>
       <select  name="tegs" class="form-control">
        <option>tegs_id</option>
        @foreach ($tegs as $teg)
          <option value="{{ $teg->id }}">{{ $teg->name_uz }}</option>
        @endforeach
       </select>
        @error('tegs_id'){{$message}}  @enderror
      </div>
      <div class="form-group">
        <div class="control-label">Is_special</div>
        <label class="custom-switch mt-2">
          <input type="checkbox" value="1" {{ $posts->is_special==1 ? "checked" : "" }} name="is_special" class="custom-switch-input">
          <span class="custom-switch-indicator"></span>
        </label>
       </div>
      <div class="mb-12">
        <label for="for3">Meta_Title:</label>
        <input type="text" name="meta_title" value="{{ $posts->meta_title }}" id="for3" class="form-control" placeholder="Meta_Title">
        @error('meta_title'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for4">Meta_Description:</label>
        <input type="text" name="meta_description"   value="{{ $posts->meta_description }}" id="for4" class="form-control" placeholder="Meta_Description">
        @error('mate_description'){{$message}}  @enderror
      </div>
      <div class="mb-12">
        <label for="for5">Meta_Keywords:</label>
        <input type="text" name="meta_keywords" value="{{ $posts->meta_keywords }}" id="for5" class="form-control" placeholder="Meta_Keywords">
        @error('mate_keywords'){{$message}}  @enderror
      </div>
      <div class="mb-3">
        <input type="submit"  value="submit"  class="form-control">
      </div>
@endsection