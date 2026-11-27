@extends('layouts.admin')
@section('title', isset($item) ? 'Edit CBSE record' : 'Add CBSE record')

@section('content')
@php
    use App\Models\CbseDisclosure;
    $cat = old('category', $item->category ?? request('category', CbseDisclosure::GENERAL));
@endphp
<div class="card" style="max-width:820px">
    <div class="card-body p-4">
        <h5 class="mb-4">{{ isset($item) ? 'Edit CBSE record' : 'Add CBSE record' }}</h5>
        <form method="POST" enctype="multipart/form-data"
              action="{{ isset($item) ? route('admin.cbse.update', $item) : route('admin.cbse.store') }}">
            @csrf
            @isset($item) @method('PUT') @endisset

            <div class="mb-3" style="max-width:360px">
                <label for="category" class="form-label">Category</label>
                <select name="category" id="category" class="form-select" required>
                    @foreach (CbseDisclosure::CATEGORIES as $c)
                        <option value="{{ $c }}" {{ $cat === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="information" class="form-label">Information <span class="text-danger">*</span></label>
                <input id="information" name="information" class="form-control" required maxlength="500"
                       placeholder="e.g. Name of the School" value="{{ old('information', $item->information ?? '') }}">
            </div>

            <div class="mb-3" id="detailBox">
                <label for="detail" class="form-label">Detail <span class="text-secondary">(optional - shows "N/A" when empty)</span></label>
                <textarea id="detail" name="detail" rows="3" class="form-control" maxlength="5000">{{ old('detail', $item->detail ?? '') }}</textarea>
            </div>

            <div class="mb-3" id="fileBox">
                <label for="file" class="form-label">Upload file <span class="text-secondary">(optional - shows "N/A" when empty)</span></label>
                <input id="file" name="file" type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx">
                <div class="form-text">PDF, image, Word or Excel, up to 10 MB.</div>
                @if (isset($item) && $item->file)
                    <div class="mt-2 d-flex align-items-center gap-3 flex-wrap">
                        <a href="{{ $item->file_url }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-text"></i> Current file</a>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="remove_file" id="remove_file" value="1">
                            <label class="form-check-label" for="remove_file">Remove current file</label>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mb-3" style="max-width:200px">
                <label for="sort_order" class="form-label">Display order</label>
                <input type="number" min="0" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                <div class="form-text">Smaller numbers show first.</div>
            </div>
            @include('admin.partials.status-switch', ['status' => $item->status ?? true])

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">{{ isset($item) ? 'Save changes' : 'Add record' }}</button>
                <a href="{{ route('admin.cbse.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // General Information -> Information + Detail ; other categories -> Information + File
    function toggleCbseFields() {
        const isGeneral = document.getElementById('category').value === @json(\App\Models\CbseDisclosure::GENERAL);
        document.getElementById('detailBox').style.display = isGeneral ? '' : 'none';
        document.getElementById('fileBox').style.display = isGeneral ? 'none' : '';
    }
    document.getElementById('category').addEventListener('change', toggleCbseFields);
    toggleCbseFields();
</script>
@endpush
