@extends('layouts.app')
@section('title', 'All Categories - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/history.css')}}" />
<link rel="stylesheet" href="{{asset('css/tabs.css')}}" />
@endsection
@section('content')
<div class="main">
        <div class="history">
      @if(count($category))
            <div class="history-top">
                <p>All Categories <a href="{{url('admin/category/create')}}"><i class="fas fa-file"></i></a></p>
            </div>
            <div class="history-tabs">
                <div id="London" class="tabcontent">
                    <div class="table">
                        <table>
                            <tr>
                                <th style="min-width: 200px;">#</th>
                                <th style="min-width: 320px;">Category Name</th>
                                <th style="min-width: 320px;">Num Of Items</th>
                                <th style="min-width: 150px;">Created Date</th>
                                <th style="min-width: 350px;">Action</th>
                            </tr>
                     @php $i=1; @endphp
                    @foreach($category as $item)
                            <tr>
                                    <td>#{{$i}}</td>
                                    <td>{{$item->name}}</td>
                                    <td>{{$item->items_count}}</td>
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