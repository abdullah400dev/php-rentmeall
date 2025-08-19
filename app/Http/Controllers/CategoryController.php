<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Repositories\CategoryRepository;
use App\Http\Requests\CategoryRequest;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserEmail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\UserNotification;
use App\Jobs\UserJob;
use App\Models\Item;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository){
            $this->categoryRepository = $categoryRepository;
    }
    
     public function items(){
        $items = Item::orderBy('id', 'DESC')->get();
        return view('admin.item.index', ['items'=>$items]);   
    }
    
    public function updated(Request $request){
         $request->validate([
            'item_id' => 'required|exists:items,id',
            'status' => ['required',Rule::in(['1', '2', '3'])],
             ]);
        $item = Item::findOrfail($request->item_id);
        $item->status = $request->status;
        $item->save();
        
        return redirect()->back()->with('success', 'Item Status Updated!');
    }

    public function users()
    {
        $users = User::orderBy('id', 'DESC')->get();
        return view('admin.user.index', ['users'=>$users]);
    }

    public function index()
    {
        $category = $this->categoryRepository->all();
        return view('admin.category.index', ['category'=>$category]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       return view('admin.category.new');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         if ($request->user()->cannot('create', Category::class)) {
            abort(403);
        }
        $request->validate([
            'name' => 'required|max:255|unique:categories',
            'pics' => 'required|mimes:jpg,jpeg,png|max:2048',
             ]);

        $category = $this->categoryRepository->create($request);

        if($category){
            return redirect()->back()->with('success', 'New Category has been published');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        return view('admin.category.edit', ['category'=>$category]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryRequest $request, Category $category)
    {
       
        // $user = User::find(1);
        // Auth::login($user);          
        //Notification::send($user, new UserNotification());
           
        //   dd('Testing...');
         
      // $this->authorize('update', $category); 

        $request->validated([
            'name' => 'required|max:255|unique:categories',
            'pics' => 'nullable|mimes:jpg,jpeg,png|max:2048',
             ]);
        
        $category = $this->categoryRepository->update($request, $category);
        if($category){
            return redirect()->back()->with('success', 'Category has been updated successfully!');
        }
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        //
    }
}
