<?php

namespace App\Repositories\Interfaces;

interface CategoryInterface{
     public function all();
     public function create($reqeuest);
     public function update($request, $category);
}