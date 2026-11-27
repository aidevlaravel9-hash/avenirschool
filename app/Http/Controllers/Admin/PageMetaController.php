<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

/** Admin > Page SEO: list + edit only (pages are fixed, no add / delete). */
class PageMetaController extends Controller
{
    public function index()
    {
        $items = PageMeta::orderBy('sort_order')->orderBy('id')->paginate(\App\Support\ListPerPage::get())->withQueryString();

        return view('admin.page-metas.index', compact('items'));
    }

    public function edit(PageMeta $pageMeta)
    {
        return view('admin.page-metas.form', ['item' => $pageMeta]);
    }

    public function update(Request $request, PageMeta $pageMeta)
    {
        $data = $request->validate([
            'description'      => 'nullable|string',
            'meta_title'       => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:1000',
            'head_code'        => 'nullable|string',
            'body_code'        => 'nullable|string',
        ]);

        if (! $pageMeta->hasContent()) {
            unset($data['description']);   // description is used only on content pages
        }

        $pageMeta->update($data);

        return redirect()->route('admin.page-metas.index')->with('success', 'SEO saved for "' . $pageMeta->page_name . '".');
    }
    
    public function index_seo(Request $request)
    {
        $items = DB::table('meta_data')
            ->orderBy('id')
            ->paginate(\App\Support\ListPerPage::get())
            ->withQueryString();

        return view('admin.page-seo-setting.index', compact('items'));
    }
    public function edit_seo($id)
    {
        $item = DB::table('meta_data')
            ->where('id', $id)
            ->first();
        abort_if(!$item, 404);
        return view('admin.page-seo-setting.edit', compact('item'));
    }

    public function update_seo(Request $request, $id)
    {
        $item = DB::table('meta_data')
            ->where('id', $id)
            ->first();

        abort_if(!$item, 404);

        $validated = $request->validate([
            'metaTitle'       => 'required|string',
            'metaKeyword'     => 'required|string',
            'metaDescription' => 'nullable|string',
            'head'            => 'nullable|string',
            'body'            => 'nullable|string',
        ]);

        DB::table('meta_data')
            ->where('id', $id)
            ->update([
                'metaTitle'       => $validated['metaTitle'],
                'metaKeyword'     => $validated['metaKeyword'],
                'metaDescription' => $validated['metaDescription'] ?? null,
                'head'            => $validated['head'] ?? null,
                'body'            => $validated['body'] ?? null,
                'updated_at'      => now(),
            ]);

        return redirect()
            ->route('admin.page-seo-setting.index')
            ->with('success', 'Meta data updated successfully.');
    }
}
