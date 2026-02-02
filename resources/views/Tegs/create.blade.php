@extends('layouts.otika')

@section('content')
    <form action="{{ route("tegs.store") }}" method="POST">
    @csrf
    <div class='mb-12'>
       <label for="for1">Name_uz</label>
       <input type="text"  name="name_uz" id="for" class="form-control"  placeholder="name_uz">
    </div>
    <div class='mb-12'>
        <label for="for1">Name_ru</label>
        <input type="text"  name="name_ru" id="for" class="form-control"  placeholder="name_ru">
     </div>
     <div class="mb-12">
        <input type="submit" value="submit" class="form-control">
     </div>
    </form>
@endsection