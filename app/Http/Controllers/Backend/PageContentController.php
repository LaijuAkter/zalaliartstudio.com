<?php

namespace App\Http\Controllers\Backend;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PageContent;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class PageContentController extends Controller
{
public function index(Request $request)
{
    $pages = Category::all();
    $query = PageContent::with('category');

    // 🔹 (Optional) Filter by cat_id dropdown if you also want both
    if ($request->filled('cat_id')) {
        $query->where('cat_id', $request->cat_id);
    }

    $page_content = $query->orderBy('id', 'desc')->paginate(10);

    return view('backend.page_content.add', [
        'page_content' => $page_content,
        'pages' => $pages,
        'search' => $request->search,
    ]);
}


    /**
     * Store new page content
     */
       public function store(Request $request)
    {
        $validation = Validator::make(
            $request->all(),
            [
                'cat_id' => 'required|exists:categories,id',
                'name' => 'nullable|string|max:255',
                'size' => 'nullable|string|max:255',
                'materials' => 'nullable|string|max:255',
                'color' => 'nullable|string|max:255',
                'price' => 'nullable|numeric',
                'details' => 'nullable|string',
                'img' => 'nullable|image|max:5120', // max 5MB
            ]
        );

        if ($validation->fails()) {
            return redirect()->back()
                ->withErrors($validation)
                ->withInput()
                ->with('PageContentAddError', 'Validation failed. Please check the inputs.');
        }

        try {
            $data = $validation->validated();

            // Handle image_only checkbox
            $data['image_only'] = $request->has('image_only') ? 1 : 0;

            // Handle image upload
            if ($request->hasFile('img')) {
                $data['img'] = FileUploadService::fileUpload($request->file('img'), 'backend/page_content/images/');
            }

            PageContent::create($data);

            return redirect()->route('pageContent.index')
                ->with('PageContentAddSuccess', 'Page content created successfully!');
        } catch (Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('PageContentAddError', 'Something went wrong: ' . $e->getMessage());
        }
    }


    /**
     * Show edit form
     */
    public function edit($id)
    {
        $page_content = PageContent::findOrFail($id);
        $pages = Category::all();

        return view('backend.page_content.edit', compact('page_content', 'pages'));
    }

    /**
     * Update page content
     */
       public function update(Request $request, $id)
    {
        $property = PageContent::findOrFail($id);

        $validation = Validator::make(
            $request->all(),
            [
                'cat_id' => 'required|exists:categories,id',
                'name' => 'nullable|string|max:255',
                'size' => 'nullable|string|max:255',
                'materials' => 'nullable|string|max:255',
                'color' => 'nullable|string|max:255',
                'price' => 'nullable|numeric',
                'details' => 'nullable|string',
                'img' => 'nullable|image|max:5120', // max 5MB
            ]
        );

        if ($validation->fails()) {
            return redirect()->back()
                ->withErrors($validation)
                ->withInput()
                ->with('PageContentUpdateError', 'Validation failed. Please check the inputs.');
        }

        try {
            $data = $validation->validated();

            // Handle image_only checkbox
            $data['image_only'] = $request->has('image_only') ? 1 : 0;

            // Handle new image upload
            if ($request->hasFile('img')) {
                // Delete old image if exists
                if ($property->img) {
                    FileUploadService::deleteFile($property->img, 'backend/page_content/images/');
                }

                $data['img'] = FileUploadService::fileUpload($request->file('img'), 'backend/page_content/images/');
            }

            $property->update($data);

            return redirect()->route('pageContent.index')
                ->with('PageContentUpdateSuccess', 'Page content updated successfully!');
        } catch (Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('PageContentUpdateError', 'Something went wrong: ' . $e->getMessage());
        }
    }


    /**
     * Delete page content
     */
    public function destroy($id)
    {
        try {
            $property = PageContent::findOrFail($id);

            if ($property->img) {
                FileUploadService::deleteFile($property->img, 'backend/properties/images/');
            }

            $property->delete();

            return redirect()->route('pageContent.index')
                ->with('PageContentDeleteSuccess', 'Page content deleted successfully!');
        } catch (Throwable $e) {
            return redirect()->back()
                ->with('PageContentDeleteError', 'Failed to delete. Please try again.');
        }
    }

    /**
     * Show single page content (frontend)
     */
    public function show($id)
    {
        $property = PageContent::findOrFail($id);
        return view('frontend.pages.property_details', compact('property'));
    }


}
