<?php

namespace App\Repositories\Interfaces;
use App\Models\Item;

interface ItemsInterface{
     public function all($request);
     public function bookingcheck($request, Item $item);
     public function bookitem($request, Item $item);
     public function rentel_cancel($id);
}