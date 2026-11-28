<?php

namespace App\Http\Controllers;

use App\Models\CMS;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [
            'products' => Product::where('status',1)->where('is_featured',1)->get(),
            'galleries' => Client::where('status',1)->get(),
            'cms' => CMS::where('type', 3)->first()

        ];

        return view('index',$data);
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


}
