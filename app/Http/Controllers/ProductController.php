<?php

namespace App\Http\Controllers;

use App\Models\CMS;
use App\Models\SMFAQ;
use App\Models\Product;
use App\Models\WebMenu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ProductBackingBorder;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data= [
            'products' => Product::where('status',1)->get(),
        ];

        return view('product',$data);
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
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function detail($seo_tags)
    {
        $menu_id = WebMenu::where('seo_tags', $seo_tags)->first()->id;

        $data = [
            'cms' => CMS::where('type', 1)->where('menu_id', $menu_id)->where('status', 1)->first(),
            'products' => Product::where('menu_id',$menu_id)->where('status',1)->get(),
            'productBackingBorders' => ProductBackingBorder::where('status',1)->where('menu_id', $menu_id)->get(),
        ];

        return view('product_detial', $data);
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
    public function destroy($id)
    {
        //
    }
}
