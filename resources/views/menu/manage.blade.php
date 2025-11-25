@extends('layout')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 text-gradient">Manage Menu Items</h1>
                <div>
                    <a href="{{ route('menu.create') }}" class="btn btn-primary me-2">
                        <i class="fas fa-plus me-2"></i>Add New Item
                    </a>
                    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Menu
                    </a>
                </div>
            </div>
        </div>
    </div>

    @foreach ($menuItems as $day => $items)
        <div class="row mb-4">
            <div class="col-12">
                <div class="category-header d-flex justify-content-between align-items-center">
                    <h2 class="h4 mb-0">{{ ucfirst($day) }}</h2>
                    <span class="badge bg-light text-dark fs-6">{{ $items->count() }} items</span>
                </div>
            </div>

            @foreach ($items as $item)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card menu-card h-100 {{ $item->trashed() ? 'border-danger' : '' }}">
                        @if ($item->trashed())
                            <div class="card-header bg-danger text-white">
                                <i class="fas fa-trash me-2"></i>Deleted
                            </div>
                        @endif

                        @if ($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}"
                                style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                style="height: 200px;">
                                <i class="fas fa-utensils fa-3x text-muted"></i>
                            </div>
                        @endif

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title">{{ $item->name }}</h5>
                                <span class="calorie-badge">{{ $item->calories_range }} cals</span>
                            </div>

                            <div class="item-meta mb-2">
                                <span class="badge bg-primary">{{ $item->category }}</span>
                                <span class="badge bg-secondary">{{ ucfirst($item->day) }}</span>
                            </div>

                            @if ($item->description)
                                <p class="card-text text-muted small">{{ $item->description }}</p>
                            @endif

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="price-tag">MMK &nbsp;{{ number_format($item->price, 2) }}</span>
                                <span class="badge {{ $item->is_available ? 'bg-success' : 'bg-warning' }}">
                                    <i class="fas {{ $item->is_available ? 'fa-check' : 'fa-times' }} me-1"></i>
                                    {{ $item->is_available ? 'Available' : 'Unavailable' }}
                                </span>
                            </div>
                        </div>

                        <!-- In the card footer section, update the buttons: -->
                        <div class="card-footer bg-transparent">
                            <div class="d-flex gap-2 flex-wrap">
                                @if ($item->trashed())
                                    <form action="{{ route('menu.restore', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-undo me-1"></i>Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- Edit Button -->
                                    <a href="{{ route('menu.edit', $item->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>

                                    <a href="{{ route('menu.export.item', $item->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-download"></i>
                                    </a>

                                    <form action="{{ route('menu.toggle-availability', $item->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-warning btn-sm">
                                            <i class="fas fa-exchange-alt me-1"></i>
                                            {{ $item->is_available ? 'Make Unavailable' : 'Make Available' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('menu.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this item?')">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

    @if ($menuItems->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
            <h3>No menu items found</h3>
            <p class="text-muted">Start by adding some items to your menu.</p>
            <a href="{{ route('menu.create') }}" class="btn btn-primary">Add First Item</a>
        </div>
    @endif

    <style>
        .btn-sm {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
    </style>
@endsection
