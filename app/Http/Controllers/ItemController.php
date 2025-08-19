<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use App\Models\Item;
use App\Models\Rental;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Repositories\ItemRepository;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private ItemRepository $itemRepository;

    public function __construct(ItemRepository $itemRepository){
        $this->itemRepository = $itemRepository;
    }

    public function index()
    {
        $items = $this->itemRepository->all();
        return view('home', ['items'=>$items]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $category = Category::all();
        return view('user.dashboard.list-item', ['categories'=>$category]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|exists:categories,id|max:255',
            'description' => 'required|min:50',
            'description' => 'required|min:50',
            'pics.*' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'postcode' => 'required|max:255',
            'address' => 'required|max:255',
            'item_value' => 'required|max:255',
            'rental_days' => 'required|integer',
            'day_price' => 'required|integer',
            'week_price' => 'required|integer',
            'month_price' => 'required|integer',
        ]);

        $item =   $this->itemRepository->create($request);

    if($item){
        return redirect()->back()->with('success', 'New item has been published');
       }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function show(Item $item)
    {
        $this->IsAllowed($item);
        $category = Category::orderBy('id', 'DESC')->get();
        return view('user.dashboard.edit-item', ['item'=>$item , 'category'=>$category]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function edit(Item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Item $item)
    {
        //
        
        $this->IsAllowed($item);
        
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|exists:categories,id|max:255',
            'description' => 'required|min:50',
            'description' => 'required|min:50',
            'pics.*' => 'mimes:jpeg,png,jpg,gif,svg|max:2048',
            'postcode' => 'required|max:255',
            'address' => 'required|max:255',
            'item_value' => 'required|max:255',
            'rental_days' => 'required|integer',
            'day_price' => 'required|integer',
            'week_price' => 'required|integer',
            'month_price' => 'required|integer',
            'status' => 'required|in:1,0',
        ]);
        
        $item = $this->itemRepository->update($request, $item);
    if($item){
        return redirect()->back()->with('success', 'Item has been updated');
    }else{
        dd('error');
      }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function destroy(Item $item)
    {
        //
    }

    public function rentItems(){
        $items =   $this->itemRepository->rentItems();
        return view('user.dashboard.rent-item', ['items'=>$items]);
    }

    public function borrowItems(){
        $items =   $this->itemRepository->borrowItems();
        $Rentitems =   $this->itemRepository->rentItems();
        return view('user.dashboard.borrow-item', ['items'=>$items, 'rentitems'=>$Rentitems]);
    }

    public function updateBorrowStatus(Request $request, Rental $item){
        if(!($item->user_id == userdetails('id'))){
            abort(404);
        }

        $request->validate([
            'review'=>'required|string|min:10',
            'rating'=>'required|in:1,2,3,4,5',
        ]);

      if($item->lender_approved == 1){
        return redirect()->back()->with('error', 'Status has been already approved');
      }
      
     $update = $this->itemRepository->updateBorrowStatus($item->id);

     $this->itemRepository->addreview($item->id, $request);

     if($update){
        return redirect()->back()->with('success', 'Status Has Been Updated Successfully');
     }
    
    }

    public function updateRentStatus(Request $request, Rental $item){

         if(!($item->item->owner->id == userdetails('id'))){
                abort(404);
            }
            
            $request->validate([
                'review'=>'required|string|min:10',
                'rating'=>'required|in:1,2,3,4,5',
            ]);

         if($item->owner_approved == 1){
            return redirect()->back()->with('error', 'Status has been already approved');
          }
          
         $update = $this->itemRepository->updateRentStatus($item->id);

         $this->itemRepository->addbuyerreview($item->id, $item->user_id, $request);
          
         if($update){
            return redirect()->back()->with('success', 'Status Has Been Updated Successfully');
         }
        
    }
    
    public function IsAllowed($item){
         if (!Gate::allows('update-item', $item)) {
            abort(403);
        }
    }
    
}
