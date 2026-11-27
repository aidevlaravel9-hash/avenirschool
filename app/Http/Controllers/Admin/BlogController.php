<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;

/** Admin > Blogs. Slug is created automatically from the title (unique). */
class BlogController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $items = Blog::latest()->paginate(\App\Support\ListPerPage::get())->withQueryString();

        return view('admin.blogs.index', compact('items'));
    }

    public function create()
    {
        return view('admin.blogs.form');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Blog::uniqueSlug($data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'blogs');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog added.');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.form', ['item' => $blog]);
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->validated($request);

        if ($data['title'] !== $blog->title) {
            $data['slug'] = Blog::uniqueSlug($data['title'], $blog->id);
        }

        if ($request->hasFile('image')) {
            $this->deleteImage($blog->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'blogs');
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated.');
    }

    public function destroy(Blog $blog)
    {
        $this->deleteImage($blog->image);
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'description'      => 'required|string',
            'meta_title'       => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:1000',
            'head_code'        => 'nullable|string',
            'body_code'        => 'nullable|string',
        ]);
        unset($data['image']);
        $data['status'] = $request->boolean('status');

        return $data;
    }
}
