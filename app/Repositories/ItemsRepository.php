<?php
 namespace App\Repositories;
 use App\Repositories\Interfaces\ItemsInterface;
 use App\Models\Item;
 use App\Models\Rental;


 class ItemsRepository implements ItemsInterface{
       
       public function all($request){
        
        $items = Item::with(['reviews', 'owner'])->where('status', 1)->orderBy('id', 'DESC')->get();
       // $items->reviews->avg('review_score');
      // $items->reviews->count('review_score');
           if($request['postcode']){
            $items = $items->where('postcode', $request['postcode']);
           }

           if($request['category']){
            $items = $items->where('category', $request['category']);
           }

           if($request['available']){
            $items = $items->whereHas('rent', function($q){
              $q->where('owner_approved', 1);
            });
           }

           return $items;
       }

      public function bookingcheck($request, Item $item){
        return Rental::where(['item_id'=>$item->id])
        ->where('return_date', '>=', $request->from)
        ->get();
      }

       public function bookitem($request, Item $item){
            
        return Rental::create(
            [
                'user_id' => userdetails('id'),
                'item_id'  => $item->id,
                'rental_date'  => $request->from,
                'return_date'  => $request->to,
            ]
        );

       }
       
       public function rentel_cancel($id){
           $rentals = Rental::where(['id'=>$id])
        ->where(['user_id'=>auth()->user()->id])
        ->first();
        if($rentals){
            Rental::where(['id'=>$id])
        ->where(['user_id'=>auth()->user()->id])
        ->update(['status' => 'cancell']);
         return true;
        }
       }


 }