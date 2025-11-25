@extends('layout')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gradient">Export Menu Card</h1>
            <button id="exportBtn" class="btn btn-primary">
                <i class="fas fa-download me-2"></i>Export as Image
            </button>
        </div>
    </div>
</div>
<!-- Add this after the page header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Select Day to Export</h5>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($days as $key => $value)
                    <a href="{{ route('menu.export', ['day' => $key]) }}" 
                       class="btn btn-day {{ $selectedDay == $key ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $value }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update the header to show selected day -->
<div class="text-center mb-4">
    <h1 class="display-4 fw-bold" style="background: linear-gradient(45deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
        Canteen Menu
    </h1>
    <p class="text-muted">Fresh & Delicious Daily - {{ ucfirst($selectedDay) }} Specials</p>
</div>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div id="menuCard" class="card export-card">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h1 class="display-4 fw-bold" style="background: linear-gradient(45deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Canteen Menu
                    </h1>
                    <p class="text-muted">Fresh & Delicious Daily</p>
                </div>
                
                @if(isset($menuItems) && $menuItems->count())
                    @foreach($menuItems->groupBy('category') as $category => $items)
                    <div class="category-section mb-4">
                        <h2 class="h3 text-primary border-bottom pb-2 mb-3">{{ $category }}</h2>
                        <div class="row">
                            @foreach($items as $item)
                            <div class="col-md-6 mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fw-bold">{{ $item->name }}</h5>
                                        @if($item->description)
                                        <p class="text-muted small mb-1">{{ $item->description }}</p>
                                        @endif
                                        <!-- Add nutrient information to export -->
                                        <div class="nutrient-export small text-muted mt-1">
                                            <div><strong>Nutrition:</strong> {{ $item->calories_range }}, {{ $item->total_fat }} fat, {{ $item->total_carbohydrates }} carbs, {{ $item->protein }} protein</div>
                                        </div>
                                    </div>
                                    <div class="text-end ms-3">
                                        <div class="fw-bold text-primary">MMK &nbsp;{{ number_format($item->price, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @else
                <div class="text-center py-4">
                    <p class="text-muted">No menu items available to export.</p>
                    <a href="{{ route('menu.create') }}" class="btn btn-primary">Add Menu Items</a>
                </div>
                @endif
                
                <div class="text-center mt-4 pt-4 border-top">
                    <p class="text-muted mb-0">
                        <i class="fas fa-phone me-2"></i>(555) 123-4567 | 
                        <i class="fas fa-map-marker-alt me-2 ms-3"></i>123 Food Street, City
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('exportBtn').addEventListener('click', function() {
    const menuCard = document.getElementById('menuCard');
    const exportBtn = document.getElementById('exportBtn');
    
    // Change button text to show loading
    exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Exporting...';
    exportBtn.disabled = true;
    
    html2canvas(menuCard, {
        scale: 2,
        useCORS: true,
        logging: false,
        backgroundColor: '#ffffff'
    }).then(canvas => {
        const link = document.createElement('a');
        link.download = 'canteen-menu-card.png';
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
.nutrient-export {
    font-size: 0.8rem;
    line-height: 1.3;
}
</style>
@endsection