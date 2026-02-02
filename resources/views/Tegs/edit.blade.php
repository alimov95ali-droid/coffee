@extends('layouts.otika')

@section('content')
<form action="{{ route("tegs.update", $teg->id) }}" method="POST">
    @csrf
    @method("PUT")
    <div class='mb-12'>
       <label for="for1">Name_uz</label>
       <input type="text"  value="{{ $teg->name_uz }}" name="name_uz" id="for" class="form-control"  placeholder="name_uz">
    </div>
    <div class='mb-12'>
        <label for="for1">Name_ru</label>
        <input type="text" value="{{ $teg->name_ru }}" name="name_ru" id="for" class="form-control"  placeholder="name_ru">
     </div>
     <div class="mb-12">
        <input type="submit" value="submit" class="form-control">
     </div>
    </form>
@endsection