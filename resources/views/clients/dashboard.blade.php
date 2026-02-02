<h1>Client Dashboard</h1>
@if (auth()->guard('client')->check())
     <h2>auth login boldi</h2>
@endif


<form action="{{route("clientLogout")}} "  method="POST">
@method("HEAD")
@csrf
  <input type="submit"  class="form-control" value="logout" >
</form>