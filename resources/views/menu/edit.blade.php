@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0 text-gradient">Edit Menu Item</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('menu.update', $menuItem->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Item Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="{{ old('name', $menuItem->name) }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Main Course" {{ old('category', $menuItem->category) == 'Main Course' ? 'selected' : '' }}>Main Course</option>
                                <option value="Appetizers" {{ old('category', $menuItem->category) == 'Appetizers' ? 'selected' : '' }}>Appetizers</option>
                                <option value="Desserts" {{ old('category', $menuItem->category) == 'Desserts' ? 'selected' : '' }}>Desserts</option>
                                <option value="Beverages" {{ old('category', $menuItem->category) == 'Beverages' ? 'selected' : '' }}>Beverages</option>
                                <option value="Salads" {{ old('category', $menuItem->category) == 'Salads' ? 'selected' : '' }}>Salads</option>
                                <option value="Sandwiches" {{ old('category', $menuItem->category) == 'Sandwiches' ? 'selected' : '' }}>Sandwiches</option>
                                <option value="Breakfast" {{ old('category', $menuItem->category) == 'Breakfast' ? 'selected' : '' }}>Breakfast</option>
                                <option value="Soups" {{ old('category', $menuItem->category) == 'Soups' ? 'selected' : '' }}>Soups</option>
                                <option value="Pizza" {{ old('category', $menuItem->category) == 'Pizza' ? 'selected' : '' }}>Pizza</option>
                                <option value="Pasta" {{ old('category', $menuItem->category) == 'Pasta' ? 'selected' : '' }}>Pasta</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="day" class="form-label">Available Day *</label>
                            <select class="form-select" id="day" name="day" required>
                                <option value="">Select Day</option>
                                @foreach($days as $key => $value)
                                    <option value="{{ $key }}" {{ old('day', $menuItem->day) == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Price (MMK) *</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" 
                                   value="{{ old('price', $menuItem->price) }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $menuItem->description) }}</textarea>
                    </div>

                    <!-- Nutrient Information Section -->
                    <div class="nutrient-section mb-4 p-4 border rounded bg-light">
                        <h5 class="text-primary mb-3">Nutrition Information</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="calories_range" class="form-label">Calories Range *</label>
                                <input type="text" class="form-control" id="calories_range" name="calories_range" 
                                       value="{{ old('calories_range', $menuItem->calories_range) }}"
                                       placeholder="e.g., 350 - 700 cals" required>
                                <div class="form-text">Enter the calorie range like "350 - 700 cals"</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="total_fat" class="form-label">Total Fat *</label>
                                <input type="text" class="form-control" id="total_fat" name="total_fat" 
                                       value="{{ old('total_fat', $menuItem->total_fat) }}"
                                       placeholder="e.g., 15g - 54g" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="saturated_fat" class="form-label">Saturated Fat *</label>
                                <input type="text" class="form-control" id="saturated_fat" name="saturated_fat" 
                                       value="{{ old('saturated_fat', $menuItem->saturated_fat) }}"
                                       placeholder="e.g., 6g - 54g" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="total_carbohydrates" class="form-label">Total Carbohydrates *</label>
                                <input type="text" class="form-control" id="total_carbohydrates" name="total_carbohydrates" 
                                       value="{{ old('total_carbohydrates', $menuItem->total_carbohydrates) }}"
                                       placeholder="e.g., 50g - 79g" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="sugars" class="form-label">Sugars (Total) *</label>
                                <input type="text" class="form-control" id="sugars" name="sugars" 
                                       value="{{ old('sugars', $menuItem->sugars) }}"
                                       placeholder="e.g., 30g - 47g" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="protein" class="form-label">Protein *</label>
                                <input type="text" class="form-control" id="protein" name="protein" 
                                       value="{{ old('protein', $menuItem->protein) }}"
                                       placeholder="e.g., 4g - 8g" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Image Section -->
                    <div class="mb-4 p-4 border rounded">
                        <h5 class="text-primary mb-3">Item Image</h5>
                        
                        @if($menuItem->image)
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Current Image</label>
                                <div>
                                    <img src="{{ asset('storage/' . $menuItem->image) }}" 
                                         alt="{{ $menuItem->name }}" 
                                         class="img-thumbnail" 
                                         style="max-height: 200px;">
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                    <label class="form-check-label text-danger" for="remove_image">
                                        Remove current image
                                    </label>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                {{ $menuItem->image ? 'Upload New Image' : 'Item Image' }}
                            </label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">
                                Leave empty to keep current image. Upload new image to replace.
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('menu.manage') }}" class="btn btn-outline-secondary me-md-2">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Menu Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const removeImageCheckbox = document.getElementById('remove_image');
    const imageInput = document.getElementById('image');
    
    if (removeImageCheckbox) {
        removeImageCheckbox.addEventListener('change', function() {
            if (this.checked) {
                imageInput.disabled = false;
                imageInput.required = false;
            }
        });
    }
});
</script>

<style>
.nutrient-section {
    border-left: 4px solid #667eea;
}
</style>
@endsection