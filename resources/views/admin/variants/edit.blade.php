@extends('layouts.admin.app')

@section('page-title', 'Sửa biến thể - ' . $product->name)

@push('styles')
<style>
    :root {
        --primary: #6C5CE7;
        --accent: #00CEC9;
        --bg: #f1f2f6;
    }

    body {
        background: var(--bg)
    }

    /* HERO */
    .hero-edit {
        background: linear-gradient(135deg, #fd79a8, #6c5ce7);
        border-radius: 26px;
        padding: 36px;
        color: #fff;
        box-shadow: 0 30px 70px rgba(108, 92, 231, .45);
    }

    .hero-edit h1 {
        font-weight: 800
    }

    /* FORM CARD */
    .form-glass {
        background: rgba(255, 255, 255, .82);
        backdrop-filter: blur(14px);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, .5);
        box-shadow: 0 20px 45px rgba(0, 0, 0, .08);
    }

    .form-label {
        font-weight: 600
    }

    .form-control,
    .form-select {
        border-radius: 14px;
        padding: 14px 16px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 .25rem rgba(108, 92, 231, .15);
    }

    /* PREVIEW */
    .preview-box {
        background: #f8f9ff;
        border-left: 5px solid var(--primary);
        border-radius: 14px;
        padding: 14px;
    }

    /* SWITCH */
    .switch-box {
        background: #f5f6ff;
        border-radius: 16px;
        padding: 16px;
    }

    /* ACTION */
    .btn-primary {
        background: var(--primary);
        border: 0;
        border-radius: 999px;
        padding: 14px 28px;
    }

    .btn-secondary {
        border-radius: 999px;
        padding: 14px 28px;
    }
</style>
@endpush

@section('content')

<!-- HERO -->
<div class="hero-edit mb-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-pen"></i> Sửa biến thể</h1>
            <p class="opacity-75 mb-0">Sản phẩm: <strong>{{ $product->name }}</strong></p>
        </div>
        <a href="{{ route('admin.products.variants.index', $product) }}" class="btn btn-light rounded-pill px-4">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="form-glass p-4 p-lg-5">
            <form action="{{ route('admin.products.variants.update', [$product, $variant]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <!-- NAME & SKU -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Tên biến thể *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $variant->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">SKU *</label>
                        <input type="text" name="sku" class="form-control" value="{{ old('sku', $variant->sku) }}" required>
                    </div>
                </div>

                <!-- COLOR & SIZE -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Màu sắc</label>
                        <input type="text" id="color_name" name="color_name" class="form-control" value="{{ old('color_name', $variant->color_name) }}">
                        <div id="color_preview" class="preview-box mt-3 d-none">
                            <small>Màu đã chọn: <strong class="text-primary" id="color_text"></strong></small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Dung lượng *</label>
                        <select name="size" class="form-select" required>
                            @foreach(['64GB','128GB','256GB','512GB','1TB'] as $s)
                            <option value="{{ $s }}" {{ old('size', $variant->size)==$s?'selected':'' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- PRICE & STOCK -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Chênh lệch giá *</label>
                        <div class="input-group">
                            <input type="number" name="price_difference" value="{{ old('price_difference', $variant->price_difference) }}" step="1000" class="form-control" required>
                            <span class="input-group-text">đ</span>
                        </div>
                        <small class="text-muted">Giá gốc: <strong class="text-primary">{{ number_format($product->price,0,',','.') }}đ</strong></small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tồn kho *</label>
                        <div class="input-group">
                            <input type="number" name="stock" value="{{ old('stock', $variant->stock) }}" min="0" class="form-control" required>
                            <span class="input-group-text">chiếc</span>
                        </div>
                    </div>
                </div>

                <!-- IMAGE -->
                <div class="mb-4">
                    <label class="form-label">Hình ảnh <i class="fas fa-image"></i></label>
                    <div class="custom-file-upload">
                        <input type="file" name="image_url" id="image_url" class="form-control mb-2" accept="image/*">
                        <small class="text-muted d-block mb-2">Hoặc dán URL ảnh (tùy chọn)</small>
                        <input type="text" name="image_url_text" id="image_url_text" class="form-control" placeholder="https://example.com/image.jpg" value="{{ old('image_url_text') }}">
                        <small class="text-muted d-block mt-2">Chọn file ảnh từ máy hoặc dán URL (JPG, PNG, GIF, WebP, tối đa 2MB nếu upload)</small>
                        @if($variant->image_url)
                        <div id="current_image" class="mt-3">
                            <p class="text-muted mb-2"><small>Hình ảnh hiện tại:</small></p>
                            @php
                            if (strpos($variant->image_url, 'http') === 0) {
                            $currentImg = $variant->image_url;
                            } else {
                            $localPath = storage_path('app/public/' . $variant->image_url);
                            if (file_exists($localPath)) {
                            $version = filemtime($localPath);
                            $currentImg = asset('storage/' . $variant->image_url) . '?v=' . $version;
                            } else {
                            $currentImg = asset('storage/' . $variant->image_url);
                            }
                            }
                            @endphp
                            <img src="{{ $currentImg }}" alt="Current" style="max-width: 200px; max-height: 200px; border-radius: 6px;">
                        </div>
                        @endif
                        <div id="image_preview_container" class="mt-3" style="display: none;">
                            <p class="text-muted mb-2"><small>Hình ảnh mới:</small></p>
                            <img id="image_preview" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 6px;">
                        </div>
                    </div>
                </div>

                <!-- ACTIVE -->
                <div class="switch-box mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" {{ old('is_active', $variant->is_active)?'checked':'' }}>
                        <label class="form-check-label">Kích hoạt biến thể (sẵn sàng bán)</label>
                    </div>
                </div>

                <!-- ACTION -->
                <div class="d-flex gap-3">
                    <button class="btn btn-primary"><i class="fas fa-save"></i> Cập nhật</button>
                    <a href="{{ route('admin.products.variants.index', $product) }}" class="btn btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const colorInput = document.getElementById('color_name');
    const preview = document.getElementById('color_preview');
    const text = document.getElementById('color_text');

    function update() {
        if (colorInput.value.trim()) {
            text.textContent = colorInput.value;
            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }
    }

    colorInput.addEventListener('input', update);
    window.addEventListener('load', update);

    // Image preview for file or pasted URL
    const fileInput = document.getElementById('image_url');
    const urlInput = document.getElementById('image_url_text');

    function showPreviewSrc(src) {
        if (!src) {
            document.getElementById('image_preview_container').style.display = 'none';
            return;
        }
        document.getElementById('image_preview').src = src;
        document.getElementById('image_preview_container').style.display = 'block';
    }

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                showPreviewSrc(event.target.result);
            };
            reader.readAsDataURL(file);
            // clear URL field when file selected
            urlInput.value = '';
        } else {
            showPreviewSrc(urlInput.value || null);
        }
    });

    urlInput.addEventListener('input', function(e) {
        const val = e.target.value.trim();
        if (val) {
            showPreviewSrc(val);
            // clear file input when URL provided
            fileInput.value = '';
        } else {
            document.getElementById('image_preview_container').style.display = 'none';
        }
    });
</script>
@endsection