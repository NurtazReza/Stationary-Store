<?php $__env->startSection('title','Manage products'); ?>
<?php $__env->startSection('content'); ?>
<section class="content-page">
    <span class="eyebrow" style="font-size: 11px;">STORE CONTROL</span>
    <h1>Products</h1>

    <div class="admin-nav">
        <a href="<?php echo e(route('admin.dashboard')); ?>" style="font-size: 17px;">Dashboard</a>
        <a href="<?php echo e(route('admin.orders')); ?>" style="font-size: 17px;">Orders</a>
    </div>

    <form class="admin-form" method="POST" action="<?php echo e(route('admin.products.store')); ?>">
        <?php echo csrf_field(); ?>
        <h3>Add a product</h3>

        <div class="admin-form-grid">
            <label>Product name
                <input name="name" required>
            </label>

            <label>Category
                <select name="category_id" required>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>

            <label>Price (৳)
                <input type="number" name="price" min="0" step=".01" required>
            </label>

            <label>Stock
                <input type="number" name="stock" min="0" required>
            </label>

            <label class="wide">Image URL (optional)
                <input name="image" type="url">
            </label>

            <label class="wide">Description
                <textarea name="description"></textarea>
            </label>
        </div>

        <button class="btn btn-dark">Add product</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="font-size: 13px;">Product</th>
                    <th style="font-size: 13px;">Category</th>
                    <th style="font-size: 13px;">Price</th>
                    <th style="font-size: 13px;">Stock</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($p->name); ?></td>
                        <td><?php echo e($p->category->name); ?></td>
                        <td>৳<?php echo e(number_format($p->price,2)); ?></td>
                        <td><?php echo e($p->stock); ?></td>

                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <a href="<?php echo e(route('admin.products.edit',$p)); ?>"
                                   class="text-btn">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="<?php echo e(route('admin.products.delete',$p)); ?>"
                                      onsubmit="return confirm('Delete this product?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button class="text-btn danger-text">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <style>
    .admin-products-pagination nav {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 22px;
        width: 100%;
        margin-top: 35px;
    }

    .admin-products-pagination nav > div:first-child {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0;
    }

    .admin-products-pagination nav a,
    .admin-products-pagination nav span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        min-height: 38px;
        padding: 8px 13px;
        color: #e8e6e1;
        background: transparent;
        border: 1px solid #3b3935;
        text-decoration: none;
        font-size: 14px;
    }

    .admin-products-pagination nav a:hover {
        background: #34322e;
    }

    .admin-products-pagination nav p {
        color: #e8e6e1;
        font-size: 15px;
        margin: 0;
    }

    .admin-products-pagination nav span[aria-current="page"] {
        background: #34322e;
        border-color: #55514b;
    }
    </style>

    <div class="admin-products-pagination">
        <?php echo e($products->links()); ?>

    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Stationary_Hub_BD_Laravel_Source\stationary-hub-bd\resources\views/admin/products.blade.php ENDPATH**/ ?>