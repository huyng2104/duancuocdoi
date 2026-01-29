@extends('layouts.admin.app')

@section('page-title', $variant->name)

@section('content')

<style>
    :root {
        --primary: #6d5dfc;
        --secondary: #f4f3ff;
        --text-main: #1f2937;
        --text-muted: #6b7280;
        --success: #16a34a;
        --danger: #dc2626;
        --glass: rgba(255, 255, 255, 0.75);
    }

    body {
        background: linear-gradient(180deg, #f9fafb, #eef2ff);
    }

    .page-wrapper {
        max-width: 1200px;
        margin: auto;
    }

    .hero {
        padding: 48px;
        border-radius: 32px;
        background: linear-gradient(135deg, #6d5dfc, #8b5cf6);
        color: white;
        box-shadow: 0 40px 80px rgba(109, 93, 252, 0.3);
    }

    .hero-title {
        font-size: 42px;
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .hero-sub {
        opacity: 0.85;
        font-size: 18px;
    }

    .soft-card {
        background: var(--glass);
        backdrop-filter: blur(18px);
        border-radius: 28px;
        padding: 32px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    .metric {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .label {
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.12em;
        color: var(--text-muted);
        font-weight: 600;
    }

    .divider {
        height: 1px;
        background: linear-gradient(to right, transparent, #e5e7eb, transparent);
        margin: 24px 0;
    }

    .pill {
        padding: 8px 16px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 14px;
        background: var(--secondary);
        color: var(--primary);
    }

    .action-primary {
        background: linear-gradient(135deg, #6d5dfc, #8b5cf6);
        color: white;
        border: none;
        padding: 16px;
        border-radius: 16px;
        font-weight: 700;
        box-shadow: 0 15px 40px rgba(109, 93, 252, 0.4);
    }

    .action-danger {
        background: #fff;
        border: 2px dashed #fecaca;
        color: var(--danger);
        padding: 14px;
        border-radius: 16px;
        font-weight: 700;
    }

    .product-img {
        max-width: 320px;
        border-radius: 24px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="page-wrapper">

    <!-- HERO -->
    <div class="hero mb-5">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-4">
            <div>
                <div class="pill mb-3">Biến thể sản phẩm</div>
                <div class="hero-title">📦 {{ $variant->name }}</div>
                <div class="hero-sub mt-2">{{ $product->name }}</div>
            </div>
            <a href="{{ route('admin.products.variants.index', $product) }}" class="btn btn-light px-4 py-2 rounded-pill">
                ← Quay lại
            </a>
        </div>
    </div>

    <div class="row g-5">

        <!-- MAIN -->
        <div class="col-lg-8">

            <!-- METRICS -->
            <div class="soft-card mb-4">
                <div class="row text-center">
                    <div class="col-md-6">
                        <div class="label mb-2">Giá bán</div>
                        <div class="metric text-primary">
                            {{ number_format($variant->getFinalPrice(), 0, ',', '.') }}đ
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="label mb-2">Tồn kho</div>
                        <div class="metric {{ $variant->stock > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $variant->stock }} chiếc
                        </div>
                    </div>
                </div>
            </div>

            <!-- DETAILS -->
            <div class="soft-card mb-4">
                <div class="label mb-3">Chi tiết biến thể</div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="label">SKU</div>
                        <div class="fw-bold fs-5">{{ $variant->sku }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="label">Trạng thái</div>
                        <span class="pill">
                            {{ $variant->is_active ? 'Đang bán' : 'Tạm tắt' }}
                        </span>
                    </div>

                    <div class="col-md-6">
                        <div class="label">Màu sắc</div>
                        <div class="fw-semibold">{{ $variant->color_name ?? '-' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="label">Dung lượng</div>
                        <div class="fw-semibold">{{ $variant->size ?? '-' }}</div>
                    </div>

                    <div class="divider"></div>

                    <div class="col-md-6">
                        <div class="label">Giá gốc</div>
                        <div class="fw-semibold">
                            {{ number_format($product->price, 0, ',', '.') }}đ
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="label">Chênh lệch</div>
                        <div class="fw-semibold">
                            {{ number_format($variant->price_difference, 0, ',', '.') }}đ
                        </div>
                    </div>
                </div>
            </div>

            <!-- IMAGE -->
            @if($variant->image_url)
            <div class="soft-card text-center">
                @php
                if (strpos($variant->image_url, 'http') === 0) {
                $imgSrc = $variant->image_url;
                } else {
                $localPath = storage_path('app/public/' . $variant->image_url);
                if (file_exists($localPath)) {
                $version = filemtime($localPath);
                $imgSrc = asset('storage/' . $variant->image_url) . '?v=' . $version;
                } else {
                $imgSrc = asset('storage/' . $variant->image_url);
                }
                }
                @endphp
                <img src="{{ $imgSrc }}" class="product-img" alt="{{ $variant->name }}">
            </div>
            @endif

        </div>

        <!-- ACTION -->
        <div class="col-lg-4">
            <div class="soft-card">
                <div class="label mb-4">Hành động</div>

                <a href="{{ route('admin.products.variants.edit', [$product, $variant]) }}"
                    class="action-primary w-100 d-block text-center mb-3">
                    ✏️ Chỉnh sửa biến thể
                </a>

                <form method="POST"
                    action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}"
                    onsubmit="return confirm('Xóa biến thể này?')">
                    @csrf
                    @method('DELETE')
                    <button class="action-danger w-100">
                        🗑️ Xóa biến thể
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection