@extends('layouts.app')

@section('title', 'Owner Admin Preview — ' . config('app.name'))

@section('content')
    <div class="container" style="padding-bottom:2rem;">
        <div class="notice">
            <strong>Owner-Only Store Admin (Phase 3 Preview):</strong> Only accounts with <code>is_admin = true</code> in MySQL will be able to access this area once Phase 2 Auth &amp; Admin Middleware are wired. Customers will never see or access product creation.
        </div>

        <div class="panel" style="max-width:740px; margin:0 auto;">
            <h1 style="margin-top:0;">Add New Store Product (Owner Only)</h1>

            <form onsubmit="event.preventDefault(); alert('Preview mode: saving products to MySQL will be enabled in Phase 3 for admin users only.');">
                <div class="field" style="margin-bottom:1rem;">
                    <label for="preview-title">Product Title</label>
                    <input id="preview-title" type="text" class="input" placeholder="e.g., Vitamin C Daily Serum 30ml">
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                    <div class="field">
                        <label for="preview-slug">Auto-Generated URL Slug</label>
                        <input id="preview-slug" type="text" class="input" readonly placeholder="vitamin-c-daily-serum-30ml" style="background:#f8fafc;">
                    </div>
                    <div class="field">
                        <label for="preview-cat">Category</label>
                        <select id="preview-cat" class="select">
                            <option value="">Select Category</option>
                            @isset($navCategories)
                                @foreach ($navCategories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                    <div class="field">
                        <label for="preview-price">Price (USD)</label>
                        <input id="preview-price" type="number" step="0.01" min="0" class="input" placeholder="24.99">
                    </div>
                    <div class="field">
                        <label for="preview-status">Availability Status</label>
                        <select id="preview-status" class="select">
                            <option value="active">In Stock (Active)</option>
                            <option value="draft">Draft (Hidden)</option>
                            <option value="sold">Sold Out</option>
                        </select>
                    </div>
                </div>

                <div class="field" style="margin-bottom:1rem;">
                    <label for="preview-desc">Product Description</label>
                    <textarea id="preview-desc" rows="4" class="textarea" placeholder="Enter product specifications, pack size, and usage details..."></textarea>
                </div>

                <div class="field" style="margin-bottom:1.2rem;">
                    <label for="preview-image">Product Image (Client Preview)</label>
                    <input id="preview-image" type="file" accept="image/*" class="input">
                    <img id="preview-img-tag" alt="Selected product preview" style="display:none; margin-top:0.75rem; max-height:220px; border-radius:10px; border:1px solid var(--border);">
                </div>

                <button type="submit" class="btn btn-primary">Save Product (Owner Preview)</button>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const titleEl = document.getElementById('preview-title');
            const slugEl = document.getElementById('preview-slug');
            const imgInput = document.getElementById('preview-image');
            const imgTag = document.getElementById('preview-img-tag');

            titleEl?.addEventListener('input', () => {
                slugEl.value = titleEl.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            });

            imgInput?.addEventListener('change', () => {
                const file = imgInput.files?.[0];
                if (!file) {
                    imgTag.style.display = 'none';
                    return;
                }
                const reader = new FileReader();
                reader.onload = (e) => {
                    imgTag.src = e.target.result;
                    imgTag.style.display = 'block';
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
@endsection
