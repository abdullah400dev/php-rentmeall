@extends('layouts.app')
@section('title', 'Update Item - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/addProduct.css')}}">
@endsection
@section('content')
  <!-- main -->

  <div class="main">

<div class="add-product-form">
    <div class="form-top">
        <p>Update Listing</p>
    </div>
    @include('error.error')
    <form action="{{route('item.update', $item->id)}}" method="POST" enctype="multipart/form-data">
    @csrf
    {{ method_field('PUT') }}
        <div class="input">
            <label for="">Listing title</label>
            <input type="text" name="title" placeholder="Title 40 char max" value="{{$item->title}}" required>
        </div>
        <div class="select">
            <label for="">Category</label>
            <select name="category" required>
            @foreach($category as $category)
               <option value="{{$category->id}}" @if($item->category == $category->id) selected @endif>{{$category->name}}</option>
             @endforeach
            </select>
           </div>
            <div class="select">
            <label for="">Status</label>
                        <select name="status">
            @if($item->status == 3)
            <option value="3" @if($item->status== 3) selected @endif>DisApproved By Admin</option>
            @else
                <option value="1" @if($item->status== 1) selected @endif>ON</option>
                <option value="0" @if($item->status== 0) selected @endif>Off</option>
            @endif
           </select>
        </div>
        <div class="images">
            <label for="">Upload Images</label>
            <input type="file"  name="pics[]" id="" multiple accept="image/*">
            @php $i = 1; @endphp
                        <div class="row">
            @foreach(json_decode($item->pics) as $pic)
                <div class="col-sm-4">
                      <div id="pic{{$i}}">
           <input type="hidden" name="oldpics[]" value="{{$pic}}" class="oldimg"/>
            <img style="width:10%" src="{{url('/')}}/uploads/items/{{$pic}}">
            <input type="submit" value="Remove Image" onclick=remove("pic{{$i}}") />
           @php $i++; @endphp
                </div>
            </div>
            @endforeach
            </div>
        </div>
        <div class="input">
            <label for="">Description (Min: 50 Chars)</label>
            <textarea id="" cols="30" rows="10" name="description" required>{{$item->description}}</textarea>
        </div>
        <div class="input">
            <label for="">Postcode(Lahore)</label>
            <input type="number" name="postcode" value="{{$item->postcode}}" required>
        </div>
        <div class="input">
            <label for="">Address(Full)</label>
            <input type="text" name="address" value="{{$item->address}}" required>
        </div>
        <div class="packages">
            <p>Rental price (PKR) per:</p>
            <div class="packages-input">
                <div class="input">
                    <label for="">Day</label>
                    <input type="number" name="day_price" value="{{$item->day_price}}" required>
                </div>
                <div class="input">
                    <label for="">Week</label>
                    <input type="number" name="week_price" value="{{$item->week_price}}" required>
                </div>
                <div class="input">
                    <label for="">Month</label>
                    <input type="number" name="month_price" value="{{$item->month_price}}" required>
                </div>
            </div>
        </div>
        <div class="input">
            <label for="">Item Value (PKR)</label>
            <input type="number" name="item_value" value="{{$item->item_value}}" required>
        </div>
        <!--<div class="input">
            <label for="">Quantity</label>
            <input type="number" >
        </div>-->
        <div class="input">
            <label for="">Minimum rental days</label>
            <input type="number" name="rental_days" value="{{$item->rental_days}}" required>
        </div>
         @if($item->status != 3)
        <div class="add-item-button">
            <button>Update item</button>
        </div>
        @else
        <p style="color:red;"><u><b>Item DisApproved By Admin! So you can not update it.</b></u></p>
        @endif
    </form>
</div>
</div>
<script>
    function remove($removeclass){
        var elem = document.getElementById($removeclass);
    return elem.parentNode.removeChild(elem);
    }
</script>
<!-- end main -->
@endsection
