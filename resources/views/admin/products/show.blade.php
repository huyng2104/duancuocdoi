@extends('layouts.admin.app')

@section('page-title', 'Chi tiết sản phẩm - ' . $product->name)

@section('content')
<!-- Header Section -->
<div class="bg-light rounded-3 p-4 mb-4 border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="row align-items-center">
        <div class="col">
            <h1 class="display-5 mb-2" style="color: white;">📱 {{ $product->name }}</h1>
            <p class="mb-0" style="color: rgba(255,255,255,0.9);">SKU: <span class="badge bg-white text-primary">{{ $product->sku }}</span></p>
        </div>
        <div class="col-auto">
            <div class="btn-group" role="group">
                <a href="{{ route('admin.products.variants.index', $product) }}" class="btn btn-light">
                    <i class="fas fa-layer-group"></i> Biến thể
                </a>
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-light">
                    <i class="fas fa-edit"></i> Sửa
                </a>
                <a href="{{ route('admin.products.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Giá & Tồn kho -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">GIÁ BÁN</h6>
                        <h2 class="text-primary mb-0">{{ number_format($product->price, 0, ',', '.') }}đ</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-2">TỒN KHO</h6>
                        <h2 class="mb-0">
                            <span class="badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}" style="font-size: 1.2em; padding: 0.8em 1.2em;">
                                {{ $product->stock }} chiếc
                            </span>
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thông tin chi tiết -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
                <h5 class="mb-0"><i class="fas fa-mobile-alt"></i> Thông tin điện thoại</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3 pb-3 border-bottom">
                    <div class="col-md-6">
                        <label class="text-muted small fw-bold">Tên sản phẩm</label>
                        <p class="h6 mb-0">{{ $product->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small fw-bold">Model</label>
                        <p class="h6 mb-0"><code>{{ $product->slug }}</code></p>
                    </div>
                </div>

                <div class="row mb-3 pb-3 border-bottom">
                    <div class="col-md-6">
                        <label class="text-muted small fw-bold">Mã sản phẩm (SKU)</label>
                        <p class="h6 mb-0"><span class="badge bg-info">{{ $product->sku }}</span></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small fw-bold">Trạng thái</label>
                        <p class="mb-0">
                            @if ($product->is_active)
                            <span class="badge bg-success"><i class="fas fa-check-circle"></i> Đang bán</span>
                            @else
                            <span class="badge bg-secondary"><i class="fas fa-ban"></i> Ngừng bán</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <label class="text-muted small fw-bold">Thông tin thêm</label>
                        <p class="text-muted mb-0">
                            <i class="fas fa-box"></i> Tồn kho: <strong>{{ $product->stock }} chiếc</strong> |
                            <i class="fas fa-layer-group"></i> Số biến thể: <strong>{{ $product->variants->count() }} loại</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mô tả chi tiết -->
        @if ($product->description)
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="fas fa-file-alt"></i> Mô tả & Thông số kỹ thuật</h5>
            </div>
            <div class="card-body">
                <div class="prose">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Biến thể - Colors & Storage -->
        <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid #667eea;">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="fas fa-palette"></i> Màu sắc & Dung lượng</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3 pb-3 border-bottom">
                    <h2 class="text-primary mb-1">{{ $product->variants->count() }}</h2>
                    <p class="text-muted mb-0">Biến thể sẵn có</p>
                </div>

                @if ($product->variants->count() > 0)
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2 d-block">Các tùy chọn màu:</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($product->variants->groupBy('color')->keys() as $color)
                        @if ($color)
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 24px; height: 24px; background-color: {{ $color }}; border: 2px solid #ddd; border-radius: 50%; cursor: pointer;" title="{{ $color }}"></div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2 d-block">Các dung lượng:</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($product->variants->groupBy('size')->keys() as $size)
                        @if ($size)
                        <span class="badge bg-light text-dark border border-secondary">{{ $size }}</span>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif

                <a href="{{ route('admin.products.variants.index', $product) }}" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-list"></i> Xem tất cả biến thể
                </a>
                <a href="{{ route('admin.products.variants.create', $product) }}" class="btn btn-success w-100">
                    <i class="fas fa-plus"></i> Thêm biến thể mới
                </a>
            </div>
        </div>

        <!-- Thống kê nhanh -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Thống kê</h5>
            </div>
            <div class="card-body">
                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="fas fa-layer-group"></i> Tổng biến thể:</span>
                        <span class="badge bg-info" style="font-size: 1em;">{{ $product->variants->count() }}</span>
                    </div>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="fas fa-box"></i> Tồn kho chính:</span>
                        <span class="badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}" style="font-size: 1em;">
                            {{ $product->stock }}
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted"><i class="fas fa-power-off"></i> Trạng thái:</span>
                        <span>
                            @if ($product->is_active)
                            <span class="badge bg-success"><i class="fas fa-check"></i> Bán</span>
                            @else
                            <span class="badge bg-danger"><i class="fas fa-times"></i> Tắt</span>
                            @endif
                        </span>
                    </div>
                </div>

                <hr>

                <div class="text-center">
                    <p class="text-muted small mb-2">Giá trung bình</p>
                    <h4 class="text-primary mb-0">{{ number_format($product->price, 0, ',', '.') }}đ</h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection