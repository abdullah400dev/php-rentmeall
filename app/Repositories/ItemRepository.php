<?php
 namespace App\Repositories;
 use App\Repositories\Interfaces\ItemInterface;
 use App\Models\Item;
 use App\Models\Rental;
 use App\Models\Review;
 use App\Models\LenderReviews;


 class ItemRepository implements ItemInterface{
       
       public function all(){
        return Item::where('user_id', userdetails('id'))->orderBy('id', 'DESC')->get();
       }

       public function create($request){
         $i=1;
         $images;
         foreach($request->pics as $pics){
            $temname = time().$i.'.'.$pics->extension();
            $pics->move('uploads/items', $temname);
            $i++;
            $images[] = $temname;
         }
        return Item::create([
            'user_id' => userdetails('id'),
            'title' => $request->title,
            'category' => $request->category,
            'description' => $request->description,
            'pics' => json_encode($images),
            'postcode' => $request->postcode,
            'address' => $request->address,
            'item_value' => $request->item_value,
            'rental_days' => $request->rental_days,
            'day_price' => $request->day_price,
            'week_price' => $request->week_price,
            'month_price' => $request->month_price,
            'status' => 1,
        ]);
       }
      
       public function update($request, $item){
         $images;
         if($request->oldpics){
         foreach($request->oldpics as $pics){
             $images[] = $pics;
         }
       }

      if($request->pics){
         $i=1;
         foreach($request->pics as $pics){
            $temname = time().$i.'.'.$pics->extension();
            $pics->move('uploads/items', $temname);
            $i++;
            $images[] = $temname;
         }
      }
      
       return Item::where(['id'=>$item->id])->update([
        'title' => $request->title,
        'category' => $request->category,
        'description' => $request->description,
        'pics' => json_encode($images),
        'postcode' => $request->postcode,
        'address' => $request->address,
        'item_value' => $request->item_value,
        'rental_days' => $request->rental_days,
        'day_price' => $request->day_price,
        'week_price' => $request->week_price,
        'month_price' => $request->month_price,
        'status' =>  $request->status,
                    ]);
        }

       public function rentItems(){
         return Rental::whereHas('item', function($q){
               $q->where(['user_id'=> userdetails('id')]);
        })->orderBy('id', 'DESC')->get();
     }
    
     public function borrowItems(){
      return Rental::with('item')->where(['user_id'=>userdetails('id')])->orderBy('id', 'DESC')->get();
     }

     public function updateBorrowStatus(int $id){
        return Rental::where(['id'=>$id])->update(['lender_approved'=>1]);     
     }

     public function updateRentStatus(int $id){
        return Rental::where(['id'=>$id])->update(['owner_approved'=>1]);     
     }

      public function addreview($id, $request){
         return Review::create([
            'user_id'=>userdetails('id'),
            'item_id'=>$id,
            'review'=>$request->review,
            'review_score'=>$request->rating,
         ]);     
      }

      public function addbuyerreview($rental, $id, $request){

         return LenderReviews::create([
            'render_id'=>userdetails('id'),
            'lender_id'=> $id,
            'review'=>$request->review,
            'review_score'=>$request->rating,
         ]);     
      }
 }