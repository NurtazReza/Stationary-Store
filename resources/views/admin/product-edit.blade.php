@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')

<section class="content-page">

    <span class="eyebrow" style="display: inline-block; margin-bottom: 25px;">STORE CONTROL</span>

    <div style="margin-bottom: 43px;">
        <a href="{{ route('admin.products') }}" class="btn btn-dark" style="font-size: 15px;">
            ← Back to Products
        </a>
    </div>

    <div class="edit-product-header">
        <h1>Edit Product</h1>
        <p>Update your product information below.</p>
    </div>

    @if(session('success'))
        <div class="edit-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="edit-errors">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}"
          method="POST"
          class="admin-form edit-product-form">

        @csrf
        @method('PUT')

        <label for="name">Product Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $product->name) }}"
            required
            maxlength="180"
        >

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select Category</option>

            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            rows="5"
        >{{ old('description', $product->description) }}</textarea>

        <label for="price">Price</label>
        <input
            type="number"
            id="price"
            name="price"
            step="0.01"
            min="0"
            value="{{ old('price', $product->price) }}"
            required
        >

        <label for="stock">Stock</label>
        <input
            type="number"
            id="stock"
            name="stock"
            min="0"
            value="{{ old('stock', $product->stock) }}"
            required
        >

        <label for="image">Image URL</label>
        <input
            type="url"
            id="image"
            name="image"
            value="{{ old('image', $product->image) }}"
            placeholder="https://example.com/image.jpg"
        >

        @if($product->image)
            <div class="edit-image-preview">
                <p>Current image preview</p>
                <img
                    src="{{ $product->image }}"
                    alt="{{ $product->name }}"
                >
            </div>
        @endif

        <button type="submit" class="btn btn-dark">
            Save Changes
        </button>

    </form>

</section>

<style>
    .edit-product-header {
        margin-bottom: 25px;
    }

    .edit-product-header h1 {
        margin-bottom: 8px;
    }

    .edit-product-header p {
        color: var(--muted, #888);
        margin-top: 0;
    }

    .edit-product-form {
    width: 100%;
    max-width: none;
    box-sizing: border-box;
}

    .edit-product-form input,
    .edit-product-form select,
    .edit-product-form textarea {
        width: 100%;
        box-sizing: border-box;
    }

    .edit-product-form label {
        display: block;
        margin-top: 12px;
        margin-bottom: 7px;
    }

    .edit-product-form input,
    .edit-product-form select,
    .edit-product-form textarea {
        width: 100%;
        box-sizing: border-box;
    }

    .edit-image-preview {
        margin: 18px 0 24px;
    }

    .edit-image-preview p {
        font-size: 14px;
        margin-bottom: 10px;
    }

    .edit-image-preview img {
        width: 160px;
        height: 160px;
        object-fit: cover;
        border: 1px solid var(--border, #777);
        border-radius: 8px;
    }

    .edit-success,
    .edit-errors {
        padding: 14px 18px;
        margin-bottom: 20px;
        border: 1px solid var(--border, #777);
        border-radius: 8px;
    }

    .edit-success {
        color: inherit;
    }

    .edit-errors {
        color: #dc6b6b;
    }

    .edit-errors ul {
        margin: 0;
        padding-left: 20px;
    }
</style>

@endsection