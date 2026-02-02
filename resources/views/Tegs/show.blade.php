@extends('layouts.otika')

@section('content')
    <div>
        <a href="{{ route("tegs.index") }}" class="btn btn-primary">Back</a>
    </div>
    <table class="table teble-bordered teble-hover">
      <tr>
        <th>Name_uz<td>{{ $teg->name_uz }}</td></th>
        <th>Name_ru<td>{{ $teg->name_uz }}</td></th>
        <th>Slug<td>{{ $teg->slug }}</td></th>
      </tr>
    </table>
@endsection