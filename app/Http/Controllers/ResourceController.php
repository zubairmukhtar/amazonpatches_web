<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ResourceController extends Controller
{
    public function index()
    {
        $resource = Resource::with('resource_media.category')->get();

        return view('resource', compact('resource'));
    }

    public function detail($id)
    {
        $resource = Resource::with('resource_media.category')->findOrFail($id);

        return view('resource_detail', compact('resource'));
    }
}
