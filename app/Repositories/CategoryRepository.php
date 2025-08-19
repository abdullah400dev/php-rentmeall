<?php
 namespace App\Repositories;
 use App\Repositories\Interfaces\CategoryInterface;
 use App\Models\Category;
 use Illuminate\Http\Request;


 class CategoryRepository implements CategoryInterface{
       
       public function all(){
        return Category::withCount('items')->orderBy('id', 'DESC')->get();
       }

       public function create($request){
           $pics = time().'.'.$request->pics->extension();
           $request->pics->move('uploads/categories', $pics);
        return Category::create([
            'name' => $request->name,
            'pics' => $pics,
             ]);
       }
      
       public function update($request, $category){
            if($request->pics){
            $pics = time().'.'.$request->pics->extension();
            $request->pics->move('uploads/categories', $pics);       
            return Category::where(['id'=>$category->id])->update([
                        'name' => $request->name,
                        'pics' => $pics,
                         ]);
            }else{
          return Category::where(['id'=>$category->id])->update([
                        'name' => $request->name
                         ]);
            }
      
       }

       

 }