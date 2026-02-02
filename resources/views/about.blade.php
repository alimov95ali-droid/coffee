@extends('layouts.site')

@section('content')
  @include('section.about')
@endsection

@if (auth()->guard('client')->check())
    <h2>Auth Roxatdan otdi</h2> 
 @endif