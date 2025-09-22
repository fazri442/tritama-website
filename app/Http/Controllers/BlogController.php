<?php

namespace App\Http\Controllers;

use App\Models\blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = blog::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'List Blogs',
            'data' => $blogs
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title_blog' => 'required|string|max:255',
            'content_blog' => 'required|string',
            'image_blog' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'author_blog' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
        ]);
        //pengecekan error validasi
        if ($validator->fails()) {
            $res = [
                'success' => false,
                'message' => 'Validation Error.',
                'data'    => $validator->errors()
            ];
            return response()->json($res, 400);
        }
        //upload file dan simpan data

        $input = $request->all();
        if ($request->hasFile('image_blog')) {
            $file = $request->file('image_blog')->store('image_blogs', 'public');
            $input['image_blog'] = $file;
        }
        $blog = blog::create($input);


        return response()->json([
            'success' => true,
            'data' => $blog,
            'message' => 'Blog Created Successfully',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(blog $blog)
    {
        return response()->json([
            'success' => true,
            'message' => 'Blog detail',
            'data' => $blog
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'title_blog' => 'required|string|max:255',
            'content_blog' => 'required|string',
            'image_blog' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'author_blog' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error.',
                'data'    => $validator->errors()
            ], 400);
        }

        $updateData = blog::find($id);
        $updateData->title_blog = $request->title_blog;
        $updateData->content_blog = $request->content_blog;
        $updateData->author_blog = $request->author_blog;
        $updateData->status = $request->status;
        if ($request->hasFile('image_blog')) {
            if ($updateData->image_blog && Storage::disk('public')->exists($updateData->image_blog)){
                Storage::disk('public')->delete($updateData->image_blog);
            
            $path = $request->file('image_blog')->store('image_blogs', 'public');
            $updateData->image_blog = $path;
            }
        }
        $updateData->save();

        return response()->json([
            'success' => true,
            'data' => $updateData,
            'message' => 'Blog Company Updated Successfully',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $blog_company = blog::find($id);
        if (! $blog_company) {
            return response()->json(['message'=>'Data Not Found'], 404);
        }
        if ($blog_company->image_blog && Storage::disk('public')->exists($blog_company->image_blog)){
            Storage::disk('public')->delete($blog_company->image_blog);
        }

        $blog_company->delete();
        return response()->json([
            'data' => [],
            'message' => 'Blog Company deleted successfully',
            'success' => true
        ]);
    }
}
