<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PageContent;
use Illuminate\Http\Request;

class PageController extends Controller
{
public function index()
{
    $pages = Category::paginate(10); // 10 per page
    return view('backend.page_category', compact('pages'));
}

public function view($id)
{
   
    // Fetch the category
    $category = Category::findOrFail($id);
    $contents = PageContent::where('cat_id', $id)->get();

    return view('backend.page_content_view', compact('category', 'contents'));
}

// public function view($id)
//     {
//         $category = Category::with('contents')->findOrFail($id);
//         return view('backend.page_category_view', compact('category'));
//     }

}
