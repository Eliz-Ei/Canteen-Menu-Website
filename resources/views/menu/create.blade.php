@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0 text-gradient">Add New Menu Item</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Item Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <!-- Add this after the category field -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Main Course">Main Course</option>
                                        <option value="Appetizers">Appetizers</option>
                                        <option value="Desserts">Desserts</option>
                                        <option value="Beverages">Beverages</option>
                                        <option value="Salads">Salads</option>
                                        <option value="Sandwiches">Sandwiches</option>
                                        <option value="Breakfast">Breakfast</option>
                                        <option value="Soups">Soups</option>
                                        <option value="Pizza">Pizza</option>
                                        <option value="Pasta">Pasta</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="day" class="form-label">Available Day *</label>
                                    <select class="form-select" id="day" name="day" required>
                                        <option value="">Select Day</option>
                                        @foreach ($days as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Price (MMK) *</label>
                                <input type="number" step="0.01" class="form-control" id="price" name="price"
                                    required>
                            </div>
                        </div>

                        <!-- New Nutrient Information Section -->
                        <div class="nutrient-section mb-4 p-4 border rounded bg-light">
                            <h5 class="text-primary mb-3">Nutrition Information</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="calories_range" class="form-label">Calories Range *</label>
                                    <input type="text" class="form-control" id="calories_range" name="calories_range"
                                        placeholder="e.g., 350 - 700 cals" required>
                                    <div class="form-text">Enter the calorie range like "350 - 700 cals"</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="total_fat" class="form-label">Total Fat *</label>
                                    <input type="text" class="form-control" id="total_fat" name="total_fat"
                                        placeholder="e.g., 15g - 54g" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="saturated_fat" class="form-label">Saturated Fat *</label>
                                    <input type="text" class="form-control" id="saturated_fat" name="saturated_fat"
                                        placeholder="e.g., 6g - 54g" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="total_carbohydrates" class="form-label">Total Carbohydrates *</label>
                                    <input type="text" class="form-control" id="total_carbohydrates"
                                        name="total_carbohydrates" placeholder="e.g., 50g - 79g" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="sugars" class="form-label">Sugars (Total) *</label>
                                    <input type="text" class="form-control" id="sugars" name="sugars"
                                        placeholder="e.g., 30g - 47g" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="protein" class="form-label">Protein *</label>
                                    <input type="text" class="form-control" id="protein" name="protein"
                                        placeholder="e.g., 4g - 8g" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Item Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Add Menu Item
                            </button>
                            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Menu
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
