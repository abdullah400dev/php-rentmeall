@extends('layouts.app')
@section('title', 'All Users - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/history.css')}}" />
<link rel="stylesheet" href="{{asset('css/tabs.css')}}" />
@endsection
@section('content')
<div class="main">
        <div class="history">
      @if(count($users))
            <div class="history-top">
                <p>All Users</a></p>
            </div>
            <div class="history-tabs">
                <div id="London" class="tabcontent">
                    <div class="table">
                        <table>
                            <tr>
                                <th style="min-width: 200px;">#</th>
                                <th style="min-width: 320px;">Name</th>
                                <th style="min-width: 320px;">Email</th>
                                <th style="min-width: 320px;">Ph# No</th>
                                <th style="min-width: 150px;">Reg Date</th>
                            </tr>
                     @php $i=1; @endphp
                    @foreach($users as $item)
                            <tr>
                                    <td>#{{$i}}</td>
                                    <td>{{$item->full_name}}</td>
                                    <td>{{$item->email}}</td>
                                    <td>{{$item->phone}}</td>
                                    <td>{{$item->created_at->format('Y/m/d')}}</td>
                                    <td><a href="{{url('admin/category')}}/{{$item->id}}"><i class="fas fa-edit"></i></a></td>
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