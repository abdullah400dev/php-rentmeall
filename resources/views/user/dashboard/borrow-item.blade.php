@extends('layouts.app')
@section('title', 'Borrow items - Rent ME All')
@section('css')
<link rel="stylesheet" href="{{asset('css/history.css')}}" />
<link rel="stylesheet" href="{{asset('css/tabs.css')}}" />
<style>
    .alert-primary{
        color: #004085;
    background-color: #cce5ff;
    border-color: #b8daff;
    }
    .alert {
    position: relative;
    padding: 0.55rem 0.25rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: 0.25rem;
}
.btn-info {
    color: #fff;
    background-color: #17a2b8;
    border-color: #17a2b8;
}

.btn {
    display: inline-block;
    font-weight: 400;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    border: 1px solid transparent;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    border-radius: 0.25rem;
    transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;
}
</style>
@endsection
@section('content')

    <!-- main -->
    <div class="main">

        <div class="history">
            <div class="history-top">
                <p>My History</p>
                @include('error.error')
            </div>

            <div class="history-tabs">
                <div class="tab">
                    <div class="tab-buttons">
                        <button id="defaultOpen" class="tablinks" onclick="openCity(event, 'London')">Borrow</button>
                        <button class="tablinks" onclick="openCity(event, 'Paris')">Rent</button>
                    </div>
                </div>
                <div id="London" class="tabcontent">
                    <div class="table">
                        <table>
                            <tr>
                                <th style="min-width: 320px;">Item Name</th>
                                <th style="min-width: 200px;">Owner Name</th>
                                <th style="min-width: 150px;">From Date</th>
                                <th style="min-width: 150px;">To Date</th>
                                <th style="min-width: 200px;">Phone Number</th>
                                <th style="min-width: 350px;">Your Review</th>
                            </tr>
                    @foreach($items as $item)
                            <tr>
                                    <td>{{$item->item->title}}</td>
                                    <td>{{$item->item->owner->name}} {{$item->item->owner->last_name}}</td>
                                    <td>{{date('d-m-Y', strtotime($item->rental_date))}}</td>
                                    <td>{{date('d-m-Y', strtotime($item->return_date))}}</td>
                                @if($item->accept == 1)
                                    <td>{{$item->item->owner->phone}}</td>
                                <td>
                                     @if($item->lender_approved != 1)
                                    <form action="{{route('return.confirm', $item->id)}}" method="POST">
                                    @csrf
                                        <div class="rating">
                                            <input type="number" name="rating" placeholder="⭐ " >
                                        </div>
                                        <div class="review">
                                            <input type="text" name="review" placeholder="Write your review" min="1" max="5">
                                        </div>
                                        <div class="button">
                                            <button>Save</button>
                                        </div>
                                    </form>
                                    @else
                                    @if($item->reviews)
                                    {{$item->reviews->review}} ⭐ {{$item->reviews->review_score}}
                                    @endif
                                    @endif
                                @else
                                <td>
                                    @if($item->status == 'cancell')
                                    <span style="color:red; text-align:center"><b>Cancelled</b></span>
                                    @else
                                <div class="alert alert-primary" role="alert">
                                  Waiting For Approvel
                               </div>
                               @endif
                               </td>
                                @endif
                                </td>
                                <td>
                                    @if($item->status == 'cancell')
                                    <span style="color:red; text-align:center"><b>Cancelled</b></span>
                                    @else
                                    <a href="{{url('rentel-cancel')}}/{{$item->id}}"><button type="button" class="btn btn-info">Cancell</button></a>
                                    @endif
                                </td>
                            </tr>
                     @endforeach
                        </table>
                    </div>
                </div>

                <div id="Paris" class="tabcontent">
                                        <div class="table">
                        <table>
                            <tr>
                                <th style="min-width: 250px;">Item Name</th>
                                <th style="min-width: 150px;">Lender Name</th>
                                <th style="min-width: 150px;">From Date</th>
                                <th style="min-width: 150px;">To Date</th>
                                <th style="min-width: 180px;">Phone</th>
                                <th style="min-width: 350px;">Your Review</th>
                            </tr>
                    @foreach($rentitems as $item)
                            <tr>
                                    <td>{{$item->item->title}}</td>
                                    <td>{{$item->lender->name}} {{$item->lender->last_name}}</td>
                                    <td>{{date('d-m-Y', strtotime($item->rental_date))}}</td>
                                    <td>{{date('d-m-Y', strtotime($item->return_date))}}</td>
                                    <td>{{$item->lender->phone}}</td>
                                <td>
                                    @if($item->accept != 1)
                                      <a href="{{url('accept')}}/{{$item->id}}"><button type="button" class="btn btn-info">Accept It</button></a>
                                    @else
                                     @if($item->owner_approved != 1)
                                    <form action="{{route('owner.confirm', $item->id)}}" method="POST">
                                    @csrf
                                        <div class="rating">
                                            <input type="number" name="rating" min="1" max="5" placeholder="⭐ - 5" >
                                        </div>
                                        <div class="review">
                                            <input type="text" name="review" placeholder="Write your review">
                                        </div>
                                        <div class="button">
                                            <button>Save</button>
                                        </div>
                                    </form>
                                    @else
                                     @if($item->lendnerreviews) {{$item->lendnerreviews->review}} ⭐ {{$item->lendnerreviews->review_score}}  @endif
                                    @endif
                                @endif
                                </td>
                            </tr>
                     @endforeach
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
<script src="{{asset('js/tabs.js')}}" ></script>

    <!-- end main -->
@endsection
