<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\ProductsModel;

class ProductController extends Controller
{
    // function for view product list page 
    public function productlist( Request $request)
    {
        if($request->get('search') != null){
            $data = ProductsModel::orderBy("id" , "DESC")->where('product_name' , 'LIKE' , '%'.$request->get('search').'%')->paginate(17);
        }else{

            $data = ProductsModel::paginate(17);
        }
        return view('components.dashboard.components.product', compact('data'));
    }

    // function to add new product 
    public function formInsert_product()
    {
        return view('components.dashboard.components.add');
    }

    public function product_submit(Request $request)
    {
        try {
            $validate = $request->validate([
                'category_id'=>'required|exist:category,id',
                'product_name' => "required|string",
                'description' => "required|string",
                'quantity' => "required|integer",
                'price' => "required|numeric",
                'discount' => "nullable|numeric",
                'stock' => "required|integer",
                'image' => "nullable|string",
            ]);
            ProductsModel::create($validate);
            return redirect()->route('productlist')->with("success", "product created ");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id){
        $product = ProductsModel::findOrFail($id);
        $product->delete();
        return redirect()->route('productlist')->with('success' , 'product delete successfully');
    }
}
