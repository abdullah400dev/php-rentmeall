@extends('layouts.app')
@section('title', 'Listed Items - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/history.css')}}" />
<link rel="stylesheet" href="{{asset('css/tabs.css')}}" />
@endsection
@section('content')
<div class="main">
        <div class="history">
@if(count($items))
            <div class="history-top">
                <p><u>All Listed Items</u></p>
            </div>
            <div class="history-tabs">
                <div id="London" class="tabcontent">
                    <div class="table">
                        <table>
                            <tr>
                                <th style="min-width: 200px;">#</th>
                                <th style="min-width: 320px;">Item Name</th>
                                <th style="min-width: 150px;">Created Date</th>
                                <th style="min-width: 350px;">Action</th>
                            </tr>
                     @php $i=1; @endphp
                    @foreach($items as $item)
                            <tr>
                                    <td>#{{$i}}</td>
                                    <td>{{$item->title}}</td>
                                    <td>{{$item->created_at->format('Y/m/d')}}</td>
                                    <td>
                                        <form action="{{url('admin/updated')}}" method="POST">
                                            @csrf
                                        <input type="hidden" value="{{$item->id}}" name="item_id" />
                                        <select name="status" class="form-control">
                                         @foreach(itemStatusArray() as $key => $value)
                                            <option value="{{$key}}" @if($item->status== $key) selected @endif >{{$value}}</option>
                                         @endforeach
                                        </select>
                                        <button class="btn btn-success">Update</button>
                                        </form>
                                    </td>
                            </tr>
                        @php $i++; @endphp
                     @endforeach
                        </table>
                    </div>
                </div>
            </div>
@else
<h2><center>No Item Found</center></h2>
@endif
</div>
    </div>
@endsection