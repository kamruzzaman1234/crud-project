<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    public function create(){
        return view('create');
    }

    public function ourStore(Request $request)
{
    // ✅ Step 1: Validation (Image focused)
    $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'required|string',
        'image'       => 'required|file|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], [
        'image.required' => 'Image is required',
        'image.image'    => 'File must be an image',
        'image.mimes'    => 'Image must be jpg, jpeg, png or webp',
        'image.max'      => 'Image size must be less than 2MB',
    ]);

    // ✅ Step 2: Image Upload (Safe check)
    if ($request->hasFile('image')) {

        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/posts'), $imageName);

    }

    // ✅ Step 3: Save Data
    $post = new Post();
    $post->name = $request->name;
    $post->description = $request->description;
    $post->image = $imageName;
    $post->save();

    // ✅ Step 4: Redirect
    return redirect()->route('home')->with('success', 'Your post has been created');
}

public function index()
{
    $posts = Post::latest()->get();
    return view('welcome', compact('posts'));
}


  public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('edit', compact('post'));
    }


      // Update post
   public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $post = Post::findOrFail($id);

        if ($request->hasFile('image')) {
            // Delete old image
            if(file_exists(public_path('uploads/posts/'.$post->image))) {
                unlink(public_path('uploads/posts/'.$post->image));
            }
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/posts'), $imageName);
            $post->image = $imageName;
        }

        $post->name = $request->name;
        $post->description = $request->description;
        $post->save();

        return redirect()->route('home')->with('success', 'Post updated successfully');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        // Delete image
        if(file_exists(public_path('uploads/posts/'.$post->image))) {
            unlink(public_path('uploads/posts/'.$post->image));
        }

        $post->delete();

        return redirect()->route('home')->with('success', 'Post deleted successfully');
    }

}
