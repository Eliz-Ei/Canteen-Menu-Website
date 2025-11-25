@extends('layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gradient">Export Menu Item</h1>
            <div>
                <button id="exportBtn" class="btn btn-primary me-2">
                    <i class="fas fa-download me-2"></i>Export as Image
                </button>
                <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Menu
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div id="menuItemCard" class="card export-card">
            <div class="card-body p-5">
                <!-- Restaurant Header -->
                <div class="text-center mb-4 border-bottom pb-4">
                    <h1 class="display-4 fw-bold" style="background: linear-gradient(45deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        {{ config('app.name', 'Canteen Menu') }}
                    </h1>
                    <p class="text-muted mb-0">Fresh & Delicious Daily</p>
                </div>

                <!-- Menu Item Details -->
                <div class="text-center mb-4">
                    @if($menuItem->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $menuItem->image) }}" class="img-fluid rounded" alt="{{ $menuItem->name }}" style="max-height: 300px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <h2 class="display-5 fw-bold text-primary mb-3">{{ $menuItem->name }}</h2>
                    
                    @if($menuItem->description)
                    <p class="lead text-muted mb-4">{{ $menuItem->description }}</p>
                    @endif

                    <div class="price-section mb-4">
                        <span class="display-6 fw-bold text-success">MMK &nbsp;{{ number_format($menuItem->price, 2) }}</span>
                    </div>
                </div>

                <!-- Nutrition Information -->
                <div class="nutrition-section mb-4 p-4 border rounded">
                    <h4 class="text-center mb-4 text-primary">
                        <i class="fas fa-chart-pie me-2"></i>Nutrition Information
                    </h4>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="nutrition-item mb-3">
                                <strong>Calories:</strong>
                                <span class="float-end">{{ $menuItem->calories_range }}</span>
                            </div>
                            <div class="nutrition-item mb-3">
                                <strong>Total Fat:</strong>
                                <span class="float-end">{{ $menuItem->total_fat }}</span>
                            </div>
                            <div class="nutrition-item mb-3">
                                <strong>Saturated Fat:</strong>
                                <span class="float-end">{{ $menuItem->saturated_fat }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="nutrition-item mb-3">
                                <strong>Carbohydrates:</strong>
                                <span class="float-end">{{ $menuItem->total_carbohydrates }}</span>
                            </div>
                            <div class="nutrition-item mb-3">
                                <strong>Sugars:</strong>
                                <span class="float-end">{{ $menuItem->sugars }}</span>
                            </div>
                            <div class="nutrition-item mb-3">
                                <strong>Protein:</strong>
                                <span class="float-end">{{ $menuItem->protein }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category and Tags -->
                <div class="item-meta text-center mb-4">
                    <span class="badge bg-primary fs-6 p-2">{{ $menuItem->category }}</span>
                    <span class="badge bg-success fs-6 p-2 ms-2">
                        <i class="fas fa-check me-1"></i>Available
                    </span>
                </div>

                <!-- Footer -->
                <div class="text-center mt-4 pt-4 border-top">
                    <p class="text-muted mb-1">
                        <i class="fas fa-phone me-2"></i>(95+) 9 123 876 567
                    </p>
                    <p class="text-muted mb-0">
                        <i class="fas fa-map-marker-alt me-2"></i>123 Food Street, City
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('exportBtn').addEventListener('click', function() {
    const menuItemCard = document.getElementById('menuItemCard');
    const exportBtn = document.getElementById('exportBtn');
    
    // Change button text to show loading
    exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Exporting...';
    exportBtn.disabled = true;
    
    html2canvas(menuItemCard, {
        scale: 2,
        useCORS: true,
        logging: false,
        backgroundColor: '#ffffff'
    }).then(canvas => {
        const link = document.createElement('a');
        link.download = '{{ Str::slug($menuItem->name) }}-menu-item.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
        
        // Reset button
        exportBtn.innerHTML = '<i class="fas fa-download me-2"></i>Export as Image';
        exportBtn.disabled = false;
    }).catch(error => {
        console.error('Export failed:', error);
        alert('Export failed. Please try again.');
        
        // Reset button
        exportBtn.innerHTML = '<i class="fas fa-download me-2"></i>Export as Image';
        exportBtn.disabled = false;
    });
});
</script>
@endpush

<style>
.nutrition-item {
    padding: 8px 0;
    border-bottom: 1px dashed #dee2e6;
}

.nutrition-item:last-child {
    border-bottom: none;
}

.export-card {
    border: 2px solid #667eea;
    background: linear-gradient(135deg, #ffffff, #f8f9fa);
}

.price-section {
    background: linear-gradient(45deg, #28a745, #20c997);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: bold;
}

.nutrition-section {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-left: 4px solid #667eea !important;
}
</style>
@endsection