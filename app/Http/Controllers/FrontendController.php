<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PageContent;
use Illuminate\Http\Request;

class FrontendController extends Controller
{    
    public function home(){

        $drowings = PageContent::where('image_only', 1)
                          ->where('cat_id', 1)
                          ->get();
        $paintings = PageContent::where('image_only', 1)
                          ->where('cat_id', 2)
                          ->get(); 
        $ceramics = PageContent::where('image_only', 1)
                          ->where('cat_id', 3 )
                          ->get();                                    
        $biographics = PageContent::where('image_only', 1)
                          ->where('cat_id', 4 )
                          ->take(4)
                          ->get(); 
                            
        $bio = PageContent::where('cat_id', 5 )
                          ->first();                     

        return view('frontend.pages.home',compact('drowings','paintings','ceramics','biographics','bio'));
     }


  public function about()
{
    // Biography section (text + main image)
    $biographics = PageContent::where('image_only', 0)
                    ->where('cat_id', 4)
                    ->get();

    // Gallery section (only images)
    $galleryImages = PageContent::where('image_only', 1)
                    ->where('cat_id', 4)
                    ->get();

    return view('frontend.pages.about', compact('biographics', 'galleryImages'));
}


public function drawing(){

     $drowings = PageContent::where('image_only', 1)
                          ->where('cat_id', 1)
                          ->get();

    return view('frontend.pages.drowing', compact('drowings'));
}

      
public function painting()
{
    $paintings = PageContent::where('image_only', 1)
                          ->where('cat_id', 2)
                          ->get();

    return view('frontend.pages.painting', compact('paintings'));
}
      public function ceramics(){
               
         $ceramics = PageContent::where('image_only', 1)
                          ->where('cat_id', 3 )
                          ->get();

        return view('frontend.pages.ceramics', compact('ceramics'));
     }



    public function contact(){
        return view('frontend.pages.contact');
     }

    public function detail($id){
        $details = PageContent::where('id', $id)->first();
        
        return view('frontend.pages.detail', compact('details'));
    }

   }

// --------For Email--------


//    public function send(Request $request){


//     $request->validate([
//         'name'=>'required|string|max:255',
//         'email'=>'required|email',
//         'phone'=>'required|string',
//         'text'=>'required|string|max:300',
//     ]);

//     $data = $request->only('name','email','phone','text');

//     Mail::to('test@example.com')->send(new ContactMail($data));

//     return redirect()->back()->with('success','Message Sent Successfully');

// }

   
// ------backend thekea asha  navbar content gulo show korar jnno ar view blade e code ase --------//

//      public function categoryWise($slug)
// {
//     $category = Category::where('slug', $slug)->firstOrFail();

//     $page_content = PageContent::where('cat_id', $category->id)
//         ->orderBy('id', 'desc')
//         ->paginate(10);

//     $page_img = $category->contents()
//                      ->where('image_only', 1)
//                      ->orderBy('id', 'desc') // descending
//                      ->get();

//     return view('frontend.pages.pages  1', compact('category', 'page_content', 'page_img'));
// }

// }
