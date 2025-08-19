<?php
namespace App\Http\Controllers;
use App\Repositories\ItemsRepository;
use App\Repositories\CategoryRepository;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\User;
use App\Models\Rental;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewBooking;
use Illuminate\Support\Facades\DB;
use App\Models\Scopes\ClientScope;


class ItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    private ItemRepository $itemRepository;
    
    private CategoryRepository $categoryRepository;

    public function __construct(ItemsRepository $itemsRepository, CategoryRepository $categoryRepository){
        $this->itemsRepository = $itemsRepository;
         $this->categoryRepository = $categoryRepository;
    }
    
    public function index(Request $request)
    {
        $items = $this->itemsRepository->all($request);
        $categories = $this->categoryRepository->all();
        return view('items.index',['items'=>$items, 'categories'=>$categories]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Item $item)
    {
        return view('items.item', ['item'=>$item]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function bookitem(Request $request, Item $item)
    {
        if($item->status != 1){
            return redirect()->back()->with('error', 'This item seems to the unactive by owner.');
            exit();
        }

        if(!($request->from < $request->to)){
            return redirect()->back()->with('error', 'Retal date should be less then return date.');
            exit();
        }

        $request->validate([
            'from'=>'required|date',
            'to' => 'required|date'
        ]);
        
        $existingItem = $this->itemsRepository->bookingcheck($request, $item);
        
        if(!($existingItem->isEmpty())){
            return redirect()->back()->with('error', 'Item is already book during these selected days. Please some other date');
            exit;
        }
        
        $newbooking = $this->itemsRepository->bookitem($request, $item);

        if($newbooking){
            Notification::send($item->owner , new NewBooking($item, $request));
            return redirect()->back()->with('success', 'You have successfully book this item');
           }     
    }
    
    public function rentel_cancel($id){
       $status = $this->itemsRepository->rentel_cancel($id);
       if($status == true){
                return redirect()->back()->with('success', 'Status Has Been Cancelled');
       }
    }
    
    public function accept($id){
        $item = Rental::findOrFail($id);
       $item->accept = 1;
       $item->save();
       return redirect()->back();
    }


}
