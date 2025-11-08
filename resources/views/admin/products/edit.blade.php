@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Product
    </a>
</div>

<div class="card table-card">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold text-primary">
            <i class="bi bi-pencil me-2"></i>Edit Product Information
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <!-- Product Name -->
                <div class="col-md-6">
                    <label for="name" class="form-label fw-bold">Product Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" 
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Price -->
                <div class="col-md-6">
                    <label for="price" class="form-label fw-bold">Price ($) <span class="text-danger">*</span></label>
                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" 
                           class="form-control @error('price') is-invalid @enderror" 
                           step="0.01" min="0" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Gender -->
                <div class="col-md-6">
                    <label for="gender" class="form-label fw-bold">Gender <span class="text-danger">*</span></label>
                    <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required onchange="updateCategories()">
                        <option value="Men" {{ old('gender', $product->gender) == 'Men' ? 'selected' : '' }}>Men</option>
                        <option value="Women" {{ old('gender', $product->gender) == 'Women' ? 'selected' : '' }}>Women</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Category -->
                <div class="col-md-6">
                    <label for="category" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                    <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                        <option value="{{ $product->category }}" selected>{{ $product->category }}</option>
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Stock -->
                <div class="col-md-6">
                    <label for="stock" class="form-label fw-bold">Stock Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" 
                           class="form-control @error('stock') is-invalid @enderror" 
                           min="0" required>
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Available -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Availability</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_available" id="is_available" 
                               {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_available">
                            Product is available for purchase
                        </label>
                    </div>
                </div>

                <!-- Description -->
                <div class="col-12">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea name="description" id="description" rows="4" 
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Current Image -->
                @if($product->image)
                <div class="col-12">
                    <label class="form-label fw-bold">Current Image</label>
                    <div>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                             class="img-thumbnail" style="max-width: 200px;">
                    </div>
                </div>
                @endif

                <!-- New Image -->
                <div class="col-12">
                    <label for="image" class="form-label fw-bold">{{ $product->image ? 'Change Image' : 'Product Image' }}</label>
                    <input type="file" name="image" id="image" 
                           class="form-control @error('image') is-invalid @enderror" 
                           accept="image/*" onchange="previewImage(event)">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px;">
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Update Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const menCategories = ['Trousers', 'Buttoned Shirts', 'T-Shirts', 'Gentle Pants', 'Casual Pants', 'Casual Shoes', 'Gentle Shoes'];
    const womenCategories = ['Dresses', 'Office Clothes', 'Blouses', 'Skirts', 'Women Shoes', 'Accessories'];
    const currentCategory = '{{ $product->category }}';

    function updateCategories() {
        const gender = document.getElementById('gender').value;
        const categorySelect = document.getElementById('category');
        
        categorySelect.innerHTML = '';
        
        const categories = gender === 'Men' ? menCategories : womenCategories;
        
        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category;
            option.textContent = category;
            if (category === currentCategory) {
                option.selected = true;
            }
            categorySelect.appendChild(option);
        });
    }

    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }

    // Initialize categories on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateCategories();
    });
</script>
@endsection
