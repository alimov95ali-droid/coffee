@extends('layouts.otika')
@section('content')
   <div >
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Basic DataTables</h4>
                    <a href="{{route('posts.create')}}" class="btn btn-primary">Create</a>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="table-1">
                        <thead>
                          <tr>
                            <th class="text-center">
                              Id
                            </th>
                            <th>Body_uz</th>
                            <th>Body_ru</th>
                            <th>Slug</th>
                            <th>Category_id</th>
                            <th>Title_uz</th>
                            <th>Title_ru</th>
                            <th>Image</th>
                            <th>Meta_title</th>
                            <th>Meta_keywords</th>
                            <th>meta_description</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($posts as $post)
                          <tr>
                            <td>
                              {{ $post->id }}
                            </td>
                            <td>
                              {{ $post->body_uz}}
                            </td>
                            <td>
                              {{ $post->body_ru}}
                            </td>
                            <td>
                              {{ $post->slug}}
                            </td>
                            <td>
                              {{ $post->category_id}}
                            </td>
                            <td>
                              {{ $post->title_uz}}
                            </td>
                            <td>
                              {{ $post->title_ru}}
                            </td>
                            <td><img src="images/img/{{$post->image}}"  width="100px"  alt="rasm"></td>
                            <td>
                              {{ $post->meta_title}}
                            </td>
                            <td>
                              {{ $post->meta_description}}
                            </td>
                            <td>
                              {{ $post->meta_keywords}}
                            </td>
                            <td>
                              <form action="{{ route("posts.destroy", $post->id) }} " method="POST" style="inline-block">
                                @csrf
                                @method("DELETE")
                                <button  class="btn btn-danger">DELETE</button>
                               </form>
                               <a href="{{ route("posts.show", $post->id) }}"  class="btn btn-primary">View</a>
                               <a href="{{ route("posts.edit", $post->id) }}" class="btn btn-info">Update</a>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
          </div>
      </div>
   </div>
   </div>  
   <div class="card-footer text-right">
   </div>
@endsection
