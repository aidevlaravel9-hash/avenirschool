<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CbseDisclosure;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Admin > CBSE master.
 *  - General Information           : information (required) + detail (optional)
 *  - Documents and Information,
 *    Result and Academics          : information (required) + file (optional)
 */
class CbseDisclosureController extends Controller
{
    public function index(Request $request)
    {
        $category = in_array($request->query('category'), CbseDisclosure::CATEGORIES, true) ? $request->query('category') : null;

        $items = CbseDisclosure::when($category, fn ($q) => $q->where('category', $category))
            ->orderByRaw("CASE category WHEN ? THEN 1 WHEN ? THEN 2 ELSE 3 END", [CbseDisclosure::GENERAL, CbseDisclosure::DOCUMENTS])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(\App\Support\ListPerPage::get())->withQueryString();

        return view('admin.cbse.index', compact('items', 'category'));
    }

    public function create()
    {
        return view('admin.cbse.form');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($data['category'] !== CbseDisclosure::GENERAL && $request->hasFile('file')) {
            $data['file'] = Uploads::store($request->file('file'), 'cbse');
        }

        CbseDisclosure::create($data);

        return redirect()->route('admin.cbse.index')->with('success', 'Record added.');
    }

    public function edit(CbseDisclosure $cbse)
    {
        return view('admin.cbse.form', ['item' => $cbse]);
    }

    public function update(Request $request, CbseDisclosure $cbse)
    {
        $data = $this->validated($request);

        if ($data['category'] === CbseDisclosure::GENERAL) {
            // switched to General Information: file no longer used
            Uploads::delete($cbse->file);
            $data['file'] = null;
        } else {
            if ($request->boolean('remove_file')) {
                Uploads::delete($cbse->file);
                $data['file'] = null;
            }
            if ($request->hasFile('file')) {
                Uploads::delete($cbse->file);
                $data['file'] = Uploads::store($request->file('file'), 'cbse');
            }
        }

        $cbse->update($data);

        return redirect()->route('admin.cbse.index')->with('success', 'Record updated.');
    }

    public function destroy(CbseDisclosure $cbse)
    {
        Uploads::delete($cbse->file);
        $cbse->delete();

        return redirect()->route('admin.cbse.index')->with('success', 'Record deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category'    => ['required', Rule::in(CbseDisclosure::CATEGORIES)],
            'information' => 'required|string|max:500',
            'detail'      => 'nullable|string|max:5000',
            'file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx|max:10240',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
        unset($data['file']);

        if ($data['category'] !== CbseDisclosure::GENERAL) {
            $data['detail'] = null;     // only General Information has "detail"
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['status'] = $request->boolean('status');

        return $data;
    }
}
