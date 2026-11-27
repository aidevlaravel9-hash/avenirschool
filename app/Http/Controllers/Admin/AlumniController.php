<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;

/** Admin > Alumni. Active records are shown on the website Alumni page. */
class AlumniController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $items = Alumni::orderBy('sort_order')->latest()->paginate(\App\Support\ListPerPage::get())->withQueryString();

        return view('admin.alumni.index', compact('items'));
    }

    public function create()
    {
        return view('admin.alumni.form');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->uploadImage($request->file('photo'), 'alumni');
        }

        Alumni::create($data);

        return redirect()->route('admin.alumni.index')->with('success', 'Alumni added.');
    }

    public function edit(Alumni $alumnus)
    {
        return view('admin.alumni.form', ['item' => $alumnus]);
    }

    public function update(Request $request, Alumni $alumnus)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $this->deleteImage($alumnus->photo);
            $data['photo'] = $this->uploadImage($request->file('photo'), 'alumni');
        }

        $alumnus->update($data);

        return redirect()->route('admin.alumni.index')->with('success', 'Alumni updated.');
    }

    public function destroy(Alumni $alumnus)
    {
        $this->deleteImage($alumnus->photo);
        $alumnus->delete();

        return redirect()->route('admin.alumni.index')->with('success', 'Alumni deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'            => 'required|string|max:150',
            'year_of_passing' => ['required', 'regex:/^(19|20)\d{2}$/'],
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'description'     => 'nullable|string',
            'sort_order'      => 'nullable|integer|min:0',
        ], ['year_of_passing.regex' => 'Year of passing must be a 4-digit year, e.g. 2022.']);
        unset($data['photo']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['status'] = $request->boolean('status');

        return $data;
    }
}
