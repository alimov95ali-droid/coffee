 @extends('layouts.otika')

 @section('content')
 <div class="col-lg-2">
    <a href="{{ route("posts.index") }} " class="btn btn-primary">Back</a> 
</div>
<div>
   <table class="table table-bordered table-hover">
       <tr>
        <th>title_uz<td>{{ $posts->title_uz }}</td></th>
        <th>title_ru<td>{{ $posts->title_ru }}</td></th>
        <th>body_uz<td>{{ $posts->body_uz }}</td></th>
        <th>body_ru<td>{{ $posts->body_ru }}</td></th>
        <th>slug<td>{{ $posts->slug }}</td></th>
        <th>category_id<td>{{ $posts->category_id }}</td></th>
        <th>tegs<td>
          @foreach ($posts->tegs as $teg)
             {{ $teg->name_uz }}
          @endforeach</td></th>
        <th>meta_title<td>{{$posts->meta_title }}</td></th>
        <th>meta_description<td>{{$posts->meta_description }}</td></th>
        <th>meta_keywords<td>{{$posts->meta_keywords }}</td></th>
        <th>image<td>
            <img src="/images/img/{{$posts->image}}" alt="rasm" width="100px">
        </td></th>
    </tr>
   </table>
</div>
 @endsection