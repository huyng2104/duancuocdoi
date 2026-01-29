@extends('layouts.admin.app')

@section('page-title', 'Quản lý Sản phẩm')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>Quản lý Sản phẩm</h2>
    </div>
    <div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm sản phẩm
        </a>
    </div>
</div>

@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Thành công!</strong> {{ $message }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="25%">Tên sản phẩm</th>
                    <th width="15%">SKU</th>
                    <th width="15%">Giá</th>
                    <th width="10%">Kho</th>
                    <th width="10%">Trạng thái</th>
                    <th width="20%">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
                    <td>
                        <a href="{{ route('admin.products.show', $product) }}" class="text-decoration-none">
                            <strong>{{ $product->name }}</strong>
                        </a>
                    </td>
                    <td><span class="badge bg-info">{{ $product->sku }}</span></td>
                    <td><strong>{{ number_format($product->price, 0, ',', '.') }}đ</strong></td>
                    <td>
                        <span class="badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td>
                        @if ($product->is_active)
                        <span class="badge bg-success">Kích hoạt</span>
                        @else
                        <span class="badge bg-secondary">Vô hiệu</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.products.variants.index', $product) }}" class="btn btn-sm btn-info" title="Biến thể">
                            <i class="fas fa-layer-group"></i>
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning" title="Sửa">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn chắc chắn muốn xóa?');" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <p class="text-muted">Không có sản phẩm nào. <a href="{{ route('admin.products.create') }}">Thêm sản phẩm mới</a></p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($products->hasPages())
<nav aria-label="Page navigation" class="mt-4">
    {{ $products->links() }}
</nav>
@endif
@endsection