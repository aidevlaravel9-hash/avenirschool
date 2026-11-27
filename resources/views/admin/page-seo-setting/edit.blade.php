@extends('layouts.admin')

@section('title', 'Edit Meta Data')

@section('content')

<style>
    .seo-edit-card .form-label {
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .seo-edit-card .form-control {
        font-size: 13px;
        border-radius: 4px;
    }

    .seo-edit-card textarea {
        resize: vertical;
    }

    .seo-edit-card .code-editor {
        font-family: monospace;
        font-size: 12px;
        min-height: 160px;
    }

    .seo-edit-card .card-body {
        padding: 20px;
    }

    .seo-edit-card .required {
        color: #dc3545;
    }

    /* CKEditor Design */

    .seo-edit-card .ck.ck-editor {
        width: 100%;
    }

    .seo-edit-card .ck-editor__editable_inline {
        min-height: 180px;
        max-height: 400px;
        overflow-y: auto;
        font-size: 13px;
    }

    .seo-edit-card .ck.ck-toolbar {
        border-color: #ced4da;
        background: #ffffff;
    }

    .seo-edit-card .ck.ck-editor__main > .ck-editor__editable {
        border-color: #ced4da;
    }

    .seo-edit-card .ck-content {
        color: #212529;
        background: #ffffff;
    }

    .seo-edit-card .ck-content p {
        margin-bottom: 8px;
    }

    .seo-edit-card .ck.ck-editor__editable.ck-focused {
        border-color: #86b7fe;
        box-shadow: none;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">

    <h4 class="mb-0">Edit Meta Data</h4>

    <a href="{{ route('admin.page-seo-setting.index') }}"
       class="btn btn-sm btn-primary">

        <i class="bi bi-arrow-left"></i> Back

    </a>

</div>

{{-- Validation Errors --}}

@if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="card seo-edit-card">

    <div class="card-body">

        <form action="{{ route('admin.page-seo-setting.update', $item->id) }}"
              method="POST"
              id="seoEditForm">

            @csrf
            @method('PUT')

            <div class="row">

                {{-- Page Name --}}

                <div class="col-md-6 mb-3">

                    <label class="form-label" for="pagename">
                        <span class="required">*</span>
                        Page Name
                    </label>

                    <input type="text"
                           name="pagename"
                           id="pagename"
                           class="form-control"
                           value="{{ old('pagename', $item->pagename) }}"
                           readonly>

                </div>

                {{-- Meta Title --}}

                <div class="col-md-6 mb-3">

                    <label class="form-label" for="metaTitle">
                        <span class="required">*</span>
                        Meta Title
                    </label>

                    <input type="text"
                           name="metaTitle"
                           id="metaTitle"
                           class="form-control @error('metaTitle') is-invalid @enderror"
                           value="{{ old('metaTitle', $item->metaTitle) }}"
                           required>

                    @error('metaTitle')

                        <small class="text-danger">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

                {{-- Meta Keyword --}}

                <div class="col-md-12 mb-3">

                    <label class="form-label" for="metaKeyword">
                        <span class="required">*</span>
                        Meta Keyword
                    </label>

                    <textarea name="metaKeyword"
                              id="metaKeyword"
                              class="form-control @error('metaKeyword') is-invalid @enderror"
                              rows="6"
                              required>{{ old('metaKeyword', $item->metaKeyword) }}</textarea>

                    @error('metaKeyword')

                        <small class="text-danger">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

                {{-- Meta Description - Existing CKEditor --}}

                <div class="col-md-12 mb-3">

                    <label class="form-label"
                           for="metaDescription">

                        Meta Description

                    </label>

                    <textarea name="metaDescription"
                              id="metaDescription"
                              rows="6"
                              class="form-control rich-editor @error('metaDescription') is-invalid @enderror">{{ old('metaDescription', $item->metaDescription) }}</textarea>

                    @error('metaDescription')

                        <small class="text-danger d-block mt-1">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

                {{-- Head Code --}}

                <div class="col-md-12 mb-3">

                    <label class="form-label" for="head">
                        Head
                    </label>

                    <textarea name="head"
                              id="head"
                              class="form-control code-editor @error('head') is-invalid @enderror"
                              rows="8"
                              spellcheck="false">{{ old('head', $item->head) }}</textarea>

                    @error('head')

                        <small class="text-danger">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

                {{-- Body Code --}}

                <div class="col-md-12 mb-3">

                    <label class="form-label" for="body">
                        Body
                    </label>

                    <textarea name="body"
                              id="body"
                              class="form-control code-editor @error('body') is-invalid @enderror"
                              rows="8"
                              spellcheck="false">{{ old('body', $item->body) }}</textarea>

                    @error('body')

                        <small class="text-danger">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </div>

            <hr>

            {{-- Action Buttons --}}

            <div class="d-flex justify-content-end gap-2">

                <button type="submit"
                        class="btn btn-success">

                    <i class="bi bi-check-circle"></i>
                    Update

                </button>

                <a href="{{ route('admin.page-seo-setting.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

@endsection

{{-- Use Existing Working CKEditor Partial --}}

@push('scripts')
    @include('admin.partials.ckeditor')
@endpush