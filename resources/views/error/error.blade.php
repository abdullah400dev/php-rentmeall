@if($errors->any())
       @foreach($errors->all() as $error)
       <div class="alert alert-danger" role="alert"> 
        <ul>
      <li>{{$error}}</li>
       </ul> 
       </div>
          @endforeach
    @endif

    @if(Session::has('success'))
     <p style="color:green"><b>{{Session::get('success')}}</b></p>
    @endif