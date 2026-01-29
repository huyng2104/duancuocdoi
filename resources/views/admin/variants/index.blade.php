@extends('layouts.admin.app')

@section('page-title', 'Biến thể - ' . $product->name)

@push('styles')
<style>
:root{
    --primary:#6C5CE7;
    --secondary:#00CEC9;
    --danger:#FF7675;
    --dark:#2d3436;
    --bg:#f5f6fa;
}

body{
    background:var(--bg);
}

/* ===== HERO ===== */
.hero{
    background: radial-gradient(circle at top left, #a29bfe, #6c5ce7 60%);
    color:#fff;
    border-radius:24px;
    padding:32px;
    box-shadow:0 30px 60px rgba(108,92,231,.35);
}
.hero h2{font-weight:800;letter-spacing:.5px}

/* ===== GLASS CARD ===== */
.glass{
    background: rgba(255,255,255,.75);
    backdrop-filter: blur(14px);
    border-radius:22px;
    box-shadow:0 20px 40px rgba(0,0,0,.08);
    border:1px solid rgba(255,255,255,.4);
}

/* ===== TABLE ===== */
.table{
    border-collapse: separate;
    border-spacing:0 16px;
}
.table thead th{
    font-size:.8rem;
    text-transform:uppercase;
    letter-spacing:.08em;
    color:#636e72;
    border:0;
}

.table tbody tr{
    background:#fff;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
}

.table tbody tr td{
    border:0;
    padding:18px 14px;
}

.table tbody tr:hover{
    transform:translateY(-4px) scale(1.01);
    transition:.3s ease;
    box-shadow:0 22px 45px rgba(0,0,0,.15);
}

/* ===== BADGES ===== */
.badge-soft{
    background:#f1f2f6;
    color:#2d3436;
    border-radius:999px;
    padding:6px 12px;
}

.badge-stock{
    border-radius:10px;
    padding:6px 10px;
}

/* ===== ACTIONS ===== */
.actions{
    display:flex;
    gap:6px;
    justify-content:center;
}
.actions .btn{
    width:36px;
    height:36px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* ===== EMPTY ===== */
.empty{
    text-align:center;
    padding:80px 0;
}
.empty i{font-size:64px;color:#dfe6e9}
</style>
@endpush

@section('content')

<!-- HERO -->
<div class="hero mb-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="fas fa-cubes"></i> Biến thể sản phẩm</h2>
            <p class="opacity-75 mb-0">Quản lý dung lượng – màu sắc – giá bán cho <strong>{{ $product->name }}</strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.variants.create', $product) }}" class="btn btn-light fw-semibold px-4">
                <i class="fas fa-plus"></i> Thêm mới
            </a>
            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-outline-light">
                <i class="fas fa-arrow-left"></i>
            </a>
        </div>
    </div>
</div>

@if ($message = Session::get('success'))
<div class="alert alert-success shadow-sm rounded-pill px-4">
    <i class="fas fa-check-circle"></i> {{ $message }}
</div>
@endif

<!-- TABLE -->
<div class="glass p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Biến thể</th>
                    <th>SKU</th>
                    <th>Màu</th>
                    <th>Dung lượng</th>
                    <th>Giá</th>
                    <th>Kho</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($variants as $variant)
                <tr>
                    <td class="fw-bold">{{ $loop->iteration + ($variants->currentPage() - 1) * $variants->perPage() }}</td>
                    <td class="fw-semibold">{{ $variant->name }}</td>
                    <td><span class="badge bg-primary">{{ $variant->sku }}</span></td>
                    <td>{{ $variant->color_name ?? '-' }}</td>
                    <td><span class="badge-soft">{{ $variant->size ?? '-' }}</span></td>
                    <td>
                        <strong class="text-primary">{{ number_format($variant->getFinalPrice(),0,',','.') }}đ</strong>
                        @if($variant->price_difference != 0)
                        <div class="small text-muted">{{ $variant->price_difference > 0 ? '+' : '' }}{{ number_format($variant->price_difference,0,',','.') }}đ</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge-stock bg-{{ $variant->stock > 10 ? 'success' : ($variant->stock > 0 ? 'warning' : 'danger') }}">
                            {{ $variant->stock }}
                        </span>
                    </td>
                    <td>
                        @if($variant->is_active)
                            <span class="badge bg-success rounded-pill">Đang bán</span>
                        @else
                            <span class="badge bg-secondary rounded-pill">Tắt</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.products.variants.show', [$product, $variant]) }}" class="btn btn-outline-info"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.products.variants.edit', [$product, $variant]) }}" class="btn btn-outline-warning"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}">@csrf @method('DELETE')
                                <button onclick="return confirm('Xóa biến thể này?')" class="btn btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">
                        <div class="empty">
                            <i class="fas fa-box"></i>
                            <p class="text-muted mt-3">Chưa có biến thể nào</p>
                            <a href="{{ route('admin.products.variants.create', $product) }}" class="btn btn-primary px-4 rounded-pill">
                                <i class="fas fa-plus"></i> Thêm biến thể đầu tiên
                            </a>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($variants->hasPages())
<div class="mt-5 d-flex justify-content-center">
    {{ $variants->links() }}
</div>
@endif
@endsection
