
<?php $__env->startSection('title','Order '.$order->order_number); ?>
<?php $__env->startSection('content'); ?>

<section class="content-page">
    <span class="eyebrow" style="font-size: 11px;">ORDER DETAILS</span>

    <h1 style="font-size: 28px;">Order ID: <?php echo e($order->order_number); ?></h1>

    <p>Status: <b><?php echo e(ucfirst($order->status)); ?></b></p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="font-size: 13px;">Product</th>
                    <th style="font-size: 13px;">Qty</th>
                    <th style="font-size: 13px;">Unit price</th>
                    <th style="font-size: 13px;">Total</th>
                </tr>
            </thead>

            <tbody>
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($item->product_name); ?></td>
                    <td><?php echo e($item->quantity); ?></td>
                    <td>৳<?php echo e(number_format($item->unit_price,2)); ?></td>
                    <td>৳<?php echo e(number_format($item->line_total,2)); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="order-total">
        Total: ৳<?php echo e(number_format($order->total,2)); ?>

    </div>

    <p style="margin-top: 30px; margin-bottom: 45px;">
        <b>Address:</b> <?php echo e($order->shipping_address); ?>

    </p>

    <a href="<?php echo e(route('account')); ?>" class="btn btn-dark" style="font-size: 15px;">
        ← Back to Account
    </a>

</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Stationary_Hub_BD_Laravel_Source\stationary-hub-bd\resources\views/account/order.blade.php ENDPATH**/ ?>