<?php

namespace App\Repositories\Interfaces;
use App\Models\Item;

interface ItemInterface{
     public function all();
     public function rentItems();
     public function borrowItems();
     public function addreview($id, $request);
     public function create($reqeuest);
     public function update($request, $item);
     public function updateRentStatus(int $id);
     public function updateBorrowStatus(int $id);
}