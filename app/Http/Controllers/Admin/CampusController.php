<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;

/** Admin > Campus master. Active records are shown on the website Campus page. */
class CampusController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $items = Campus::orderBy('sort_order')->latest()->paginate(\App\Support\ListPerPage::get())->withQueryString();

        return view('admin.campuses.index', compact('items'));
    }

    public function create()
    {
        return view('admin.campuses.form');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $this->uploadImage($request->file('image'), 'campus');

        Campus::create($data);

        return redirect()->route('admin.campuses.index')->with('success', 'Campus photo added.');
    }

    public function edit(Campus $campus)
    {
        return view('admin.campuses.form', ['item' => $campus]);
    }

    public function update(Request $request, Campus $campus)
    {
        $data = $this->validated($request, true);

        if ($request->hasFile('image')) {
            $this->deleteImage($campus->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'campus');
        }

        $campus->update($data);

        return redirect()->route('admin.campuses.index')->with('success', 'Campus photo updated.');
    }

    public function destroy(Campus $campus)
    {
        $this->deleteImage($campus->image);
        $campus->delete();

        return redirect()->route('admin.campuses.index')->with('success', 'Campus photo deleted.');
    }

    private function validated(Request $request, bool $isUpdate = false): array
    {
        $data = $request->validate([
            'title'      => 'required|string|max:200',
            'image'      => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => 'nullable|integer|min:0',
        ]);
        unset($data['image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['status'] = $request->boolean('status');

        return $data;
    }
}
