@extends('layouts.admin')

@section('title', 'Bulk Upload Products')
@section('page-title', 'Bulk Upload Products')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Products
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card table-card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-cloud-upload me-2"></i>Upload Multiple Product Images
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>How it works:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Select the category and gender for all products</li>
                        <li>Set a default price and stock quantity</li>
                        <li>Upload multiple images at once (up to 50 images)</li>
                        <li>Each image will create a separate product</li>
                        <li>Product names will be generated from image filenames</li>
                        <li>You can edit each product individually after upload</li>
                    </ul>
                </div>

                <form action="{{ route('admin.products.bulk-upload.store') }}" method="POST" enctype="multipart/form-data" id="bulkUploadForm">
                    @csrf

                    <div class="row g-4">
                        <!-- Gender -->
                        <div class="col-md-6">
                            <label for="gender" class="form-label fw-bold">Gender <span class="text-danger">*</span></label>
                            <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required onchange="updateCategories()">
                                <option value="">Select Gender</option>
                                <option value="Men" {{ old('gender') == 'Men' ? 'selected' : '' }}>Men</option>
                                <option value="Women" {{ old('gender') == 'Women' ? 'selected' : '' }}>Women</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div class="col-md-6">
                            <label for="price" class="form-label fw-bold">Default Price ($) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" value="{{ old('price', '0') }}" 
                                   class="form-control @error('price') is-invalid @enderror" 
                                   step="0.01" min="0" placeholder="0.00" required>
                            <small class="text-muted">This price will be applied to all uploaded products</small>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stock -->
                        <div class="col-md-6">
                            <label for="stock" class="form-label fw-bold">Default Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', '10') }}" 
                                   class="form-control @error('stock') is-invalid @enderror" 
                                   min="0" required>
                            <small class="text-muted">This stock will be applied to all uploaded products</small>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Images Upload -->
                        <div class="col-12">
                            <label for="images" class="form-label fw-bold">Product Images <span class="text-danger">*</span></label>
                            <input type="file" name="images[]" id="images" 
                                   class="form-control @error('images.*') is-invalid @enderror" 
                                   accept="image/*" multiple required onchange="previewImages(event)">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Select multiple images (JPEG, PNG, JPG, GIF). Maximum 50 images, 2MB each.
                            </small>
                            @error('images.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image Preview -->
                        <div class="col-12">
                            <div id="imagePreviewContainer" class="row g-3" style="display: none;">
                                <div class="col-12">
                                    <h6 class="fw-bold">Selected Images (<span id="imageCount">0</span>):</h6>
                                </div>
                                <div id="imagePreviews" class="col-12">
                                    <div class="row g-2" id="previewGrid"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bi bi-cloud-upload me-2"></i>Upload All Products
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Help Card -->
    <div class="col-lg-4">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="bi bi-lightbulb me-2"></i>Tips for Best Results</h6>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li class="mb-2">Name your image files descriptively (e.g., "blue-shirt.jpg", "red-dress.jpg")</li>
                    <li class="mb-2">Use high-quality images (recommended: 800x800px or larger)</li>
                    <li class="mb-2">Keep file sizes under 2MB for faster uploads</li>
                    <li class="mb-2">All products will have the same price and stock initially</li>
                    <li class="mb-2">You can edit individual products after upload</li>
                    <li>Product names are generated from filenames</li>
                </ul>
            </div>
        </div>

        <div class="card mt-3 border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-check-circle me-2"></i>After Upload</h6>
            </div>
            <div class="card-body">
                <p class="mb-2">Once uploaded, you can:</p>
                <ul class="mb-0">
                    <li>Edit product names</li>
                    <li>Update descriptions</li>
                    <li>Change individual prices</li>
                    <li>Adjust stock levels</li>
                    <li>Add sizes and colors</li>
                    <li>Upload additional images</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const menCategories = ['Trousers', 'Buttoned Shirts', 'T-Shirts', 'Gentle Pants', 'Casual Pants', 'Casual Shoes', 'Gentle Shoes'];
    const womenCategories = ['Dresses', 'Office Clothes', 'Blouses', 'Skirts', 'Women Shoes', 'Accessories'];

    function updateCategories() {
        const gender = document.getElementById('gender').value;
        const categorySelect = document.getElementById('category');
        
        categorySelect.innerHTML = '<option value="">Select Category</option>';
        
        const categories = gender === 'Men' ? menCategories : womenCategories;
        
        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category;
            option.textContent = category;
            categorySelect.appendChild(option);
        });
    }

    function previewImages(event) {
        const files = event.target.files;
        const previewContainer = document.getElementById('imagePreviewContainer');
        const previewGrid = document.getElementById('previewGrid');
        const imageCount = document.getElementById('imageCount');
        const submitBtn = document.getElementById('submitBtn');
        
        if (files.length > 0) {
            previewContainer.style.display = 'block';
            previewGrid.innerHTML = '';
            imageCount.textContent = files.length;
            
            if (files.length > 50) {
                alert('Maximum 50 images allowed. Please select fewer images.');
                event.target.value = '';
                previewContainer.style.display = 'none';
                return;
            }
            
            Array.from(files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4 col-lg-3';
                    
                    const fileName = file.name.replace(/\.[^/.]+$/, "").replace(/[-_]/g, ' ');
                    
                    col.innerHTML = `
                        <div class="card">
                            <img src="${e.target.result}" class="card-img-top" style="height: 150px; object-fit: cover;" alt="Preview">
                            <div class="card-body p-2">
                                <small class="text-muted d-block text-truncate" title="${fileName}">${fileName}</small>
                                <small class="badge bg-secondary">${(file.size / 1024).toFixed(0)} KB</small>
                            </div>
                        </div>
                    `;
                    previewGrid.appendChild(col);
                }
                reader.readAsDataURL(file);
            });
            
            submitBtn.innerHTML = `<i class="bi bi-cloud-upload me-2"></i>Upload ${files.length} Products`;
        } else {
            previewContainer.style.display = 'none';
            submitBtn.innerHTML = '<i class="bi bi-cloud-upload me-2"></i>Upload All Products';
        }
    }

    // Initialize categories on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateCategories();
        
        // Form submission confirmation
        document.getElementById('bulkUploadForm').addEventListener('submit', function(e) {
            const fileCount = document.getElementById('images').files.length;
            if (fileCount > 0) {
                if (!confirm(`Are you sure you want to upload ${fileCount} products?`)) {
                    e.preventDefault();
                }
            }
        });
    });
</script>
@endsection
