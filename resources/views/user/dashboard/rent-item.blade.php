@extends('layouts.app')
@section('title', 'Your Rent Items - Rent ME All')
@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

@endsection
@section('content')
@foreach($items as $item)
<br><br><br><br><br><br>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">From</th>
       <th scope="col">To</th>
        <th scope="col">Lender Approval</th>
       <th scope="col">Owner Approval</th>
      <th scope="col">Review</th>
    </tr>
  </thead>
  <tbody>
    @foreach($items as $item)
    <tr>
      <th scope="row">1</th>
      <td>{{$item->item->title}}</td>
      <td>{{$item->rental_date}}</td>
      <td>{{$item->lender_approved}}</td>
       <td>{{$item->owner_approved}}</td>
      <td>{{$item->return_date}}</td>
      <td>
          @if($item->owner_approved == 1)
<form action="{{route('owner.confirm', $item->id)}}" method="POST">
    @csrf
<select name="status">
    <option>Return</option>
</select>
<input type="number" value="5" max="5" min="1" name="rating" />
<textarea col="12" rows="5" name="review"></textarea>
<input type="submit" value="Update" />
</form>
@else
Completed
@endif
</td>
    </tr>
    @endforeach
  </tbody>
</table>
@endforeach
@if($errors->any())
@foreach($errors->all() as $error)
{{$error}}
@endforeach
@endif
@endsection
