

<?php $__env->startSection('title', 'Edit Product'); ?>

<?php $__env->startSection('content'); ?>

<section class="content-page">

    <span class="eyebrow" style="display: inline-block; margin-bottom: 25px;">STORE CONTROL</span>

    <div style="margin-bottom: 43px;">
        <a href="<?php echo e(route('admin.products')); ?>" class="btn btn-dark" style="font-size: 15px;">
            ← Back to Products
        </a>
    </div>

    <div class="edit-product-header">
        <h1>Edit Product</h1>
        <p>Update your product information below.</p>
    </div>

    <?php if(session('success')): ?>
        <div class="edit-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="edit-errors">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.products.update', $product)); ?>"
          method="POST"
          class="admin-form edit-product-form">

        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <label for="name">Product Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?php echo e(old('name', $product->name)); ?>"
            required
            maxlength="180"
        >

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select Category</option>

            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option
                    value="<?php echo e($category->id); ?>"
                    <?php echo e(old('category_id', $product->category_id) == $category->id ? 'selected' : ''); ?>

                >
                    <?php echo e($category->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            rows="5"
        ><?php echo e(old('description', $product->description)); ?></textarea>

        <label for="price">Price</label>
        <input
            type="number"
            id="price"
            name="price"
            step="0.01"
            min="0"
            value="<?php echo e(old('price', $product->price)); ?>"
            required
        >

        <label for="stock">Stock</label>
        <input
            type="number"
            id="stock"
            name="stock"
            min="0"
            value="<?php echo e(old('stock', $product->stock)); ?>"
            required
        >

        <label for="image">Image URL</label>
        <input
            type="url"
            id="image"
            name="image"
            value="<?php echo e(old('image', $product->image)); ?>"
            placeholder="https://example.com/image.jpg"
        >

        <?php if($product->image): ?>
            <div class="edit-image-preview">
                <p>Current image preview</p>
                <img
                    src="<?php echo e($product->image); ?>"
                    alt="<?php echo e($product->name); ?>"
                >
            </div>
        <?php endif; ?>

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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Stationary_Hub_BD_Laravel_Source\stationary-hub-bd\resources\views/admin/product-edit.blade.php ENDPATH**/ ?>