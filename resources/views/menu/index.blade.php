@extends('layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gradient">Canteen Menu 
                <small class="text-muted fs-4">- {{ ucfirst($selectedDay) }}</small>
            </h1>
            <div>
                <a href="{{ route('menu.create') }}" class="btn btn-primary me-2">
                    <i class="fas fa-plus me-2"></i>Add Item
                </a>
                <a href="{{ route('menu.export', ['day' => $selectedDay]) }}" class="btn btn-outline-primary me-2">
                    <i class="fas fa-download me-2"></i>Export Menu
                </a>
                <a href="{{ route('menu.manage') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-cog me-2"></i>Manage Items
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Day Navigation -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    @foreach($days as $key => $value)
                    <a href="{{ route('menu.index', ['day' => $key]) }}" 
                       class="btn btn-day {{ $selectedDay == $key ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $value }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($menuItems) && $menuItems->count())
    @foreach($menuItems as $category => $items)
    <div class="row mb-4">
        <div class="col-12">
            <div class="category-header">
                <h2 class="h4 mb-0">{{ $category }}</h2>
            </div>
        </div>
        
        @foreach($items as $item)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card menu-card h-100">
                <!-- Day badge -->
                <div class="position-absolute top-0 end-0 m-2">
                    <span class="badge bg-info">{{ ucfirst($item->day) }}</span>
                </div>
                
                @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}" style="height: 200px; object-fit: cover;">
                @else
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                    <i class="fas fa-utensils fa-3x text-muted"></i>
                </div>
                @endif
                
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title">{{ $item->name }}</h5>
                        <span class="calorie-badge">{{ $item->calories_range }} cals</span>
                    </div>
                    
                    @if($item->description)
                    <p class="card-text text-muted small">{{ $item->description }} </p>
                    @endif

                    <!-- Nutrient Information -->
                    <div class="nutrient-info mt-3 p-3 bg-light rounded small">
                        <div class="row">
                            <div class="col-6">Total Fat:</div>
                            <div class="col-6 text-end">{{ $item->total_fat }} g</div>
                        </div>
                        <div class="row">
                            <div class="col-6">Saturated Fat:</div>
                            <div class="col-6 text-end">{{ $item->saturated_fat }} g</div>
                        </div>
                        <div class="row">
                            <div class="col-6">Carbohydrates:</div>
                            <div class="col-6 text-end">{{ $item->total_carbohydrates }} g</div>
                        </div>
                        <div class="row">
                            <div class="col-6">Sugars:</div>
                            <div class="col-6 text-end">{{ $item->sugars }} g</div>
                        </div>
                        <div class="row">
                            <div class="col-6">Protein:</div>
                            <div class="col-6 text-end">{{ $item->protein }} g</div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="price-tag">MMK &nbsp;{{ number_format($item->price, 2) }}</span>
                        <div>
                            <span class="badge bg-success me-2">
                                <i class="fas fa-check me-1"></i>Available
                            </span>
                            <a href="{{ route('menu.export.item', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Export this item">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endforeach
@else
<div class="text-center py-5">
    <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
    <h3>No menu items available for {{ ucfirst($selectedDay) }}</h3>
    <p class="text-muted">Add items or switch to another day.</p>
    <a href="{{ route('menu.create') }}" class="btn btn-primary me-2">Add Item</a>
    <a href="{{ route('menu.manage') }}" class="btn btn-outline-secondary">Manage Items</a>
</div>
@endif

<style>
.btn-day {
    min-width: 100px;
}
.nutrient-info {
    border-left: 3px solid #667eea;
}
.nutrient-info .row {
    margin-bottom: 2px;
    padding: 1px 0;
}
.nutrient-info .row:not(:last-child) {
    border-bottom: 1px dashed #dee2e6;
}
.position-absolute .badge {
    font-size: 0.7rem;
}
</style>
@endsection