<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SignatureProgram;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;

/** Admin > Our Signature Programs. Records with "Show on home page" appear on the home page (max 3). */
class SignatureProgramController extends Controller
{
    use ImageUploadTrait;

    public function index()
    {
        $items = SignatureProgram::orderBy('sort_order')->latest()->paginate(\App\Support\ListPerPage::get())->withQueryString();

        return view('admin.signature-programs.index', compact('items'));
    }

    public function create()
    {
        return view('admin.signature-programs.form');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $this->uploadImage($request->file('image'), 'signature-programs');

        SignatureProgram::create($data);

        return redirect()->route('admin.signature-programs.index')->with('success', 'Program added.');
    }

    public function edit(SignatureProgram $signatureProgram)
    {
        return view('admin.signature-programs.form', ['item' => $signatureProgram]);
    }

    public function update(Request $request, SignatureProgram $signatureProgram)
    {
        $data = $this->validated($request, true);

        if ($request->hasFile('image')) {
            $this->deleteImage($signatureProgram->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'signature-programs');
        }

        $signatureProgram->update($data);

        return redirect()->route('admin.signature-programs.index')->with('success', 'Program updated.');
    }

    public function destroy(SignatureProgram $signatureProgram)
    {
        $this->deleteImage($signatureProgram->image);
        $signatureProgram->delete();

        return redirect()->route('admin.signature-programs.index')->with('success', 'Program deleted.');
    }

    private function validated(Request $request, bool $isUpdate = false): array
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order'  => 'nullable|integer|min:0',
        ]);
        unset($data['image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['show_home'] = $request->boolean('show_home');
        $data['status'] = $request->boolean('status');

        return $data;
    }
}
