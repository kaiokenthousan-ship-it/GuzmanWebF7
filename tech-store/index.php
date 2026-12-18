<?php
$pageTitle = 'ByteBazaar Tech Store - Catalog';

// ---------- Data: multidimensional associative array ----------
$products = [
    ['name' => 'Mechanical Keyboard RGB', 'category' => 'Peripherals', 'price' => 3499.00,  'stock' => 12],
    ['name' => 'Wireless Gaming Mouse',   'category' => 'Peripherals', 'price' => 1899.50,  'stock' => 4],
    ['name' => '27" 144Hz Monitor',       'category' => 'Displays',    'price' => 12750.00, 'stock' => 7],
    ['name' => 'Noise-Cancelling Headset','category' => 'Audio',       'price' => 4250.00,  'stock' => 0],
    ['name' => '1TB NVMe SSD',            'category' => 'Storage',     'price' => 4599.00,  'stock' => 25],
    ['name' => 'USB-C Hub 7-in-1',        'category' => 'Accessories', 'price' => 1250.00,  'stock' => 2],
    ['name' => 'Webcam 1080p',            'category' => 'Peripherals', 'price' => 1599.00,  'stock' => 9],
    ['name' => 'Portable Bluetooth Speaker','category' => 'Audio',     'price' => 2399.75,  'stock' => 0],
];

// ---------- Custom functions ----------

// 1. Formatting function: returns e.g. "₱1,250.00"
function formatPrice($amount)
{
    return '₱' . number_format($amount, 2);
}

// 2. Summary function: calculates catalog metrics
function getCatalogSummary($items)
{
    $availableItems = 0;   // total units in stock
    $inventoryValue = 0;   // total value of stock on hand
    $outOfStock     = 0;   // number of products with no stock

    foreach ($items as $item) {
        $availableItems += $item['stock'];
        $inventoryValue += $item['price'] * $item['stock'];
        if ($item['stock'] === 0) {
            $outOfStock++;
        }
    }

    return [
        'products'  => count($items),
        'available' => $availableItems,
        'value'     => $inventoryValue,
        'out'       => $outOfStock,
    ];
}

$summary = getCatalogSummary($products);

require 'header.php';
?>

<!-- Catalog summary -->
<section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow p-4">
        <p class="text-xs uppercase tracking-wide text-slate-500">Products</p>
        <p class="text-2xl font-bold"><?= $summary['products'] ?></p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
        <p class="text-xs uppercase tracking-wide text-slate-500">Total Available Items</p>
        <p class="text-2xl font-bold"><?= $summary['available'] ?></p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
        <p class="text-xs uppercase tracking-wide text-slate-500">Total Inventory Value</p>
        <p class="text-2xl font-bold"><?= formatPrice($summary['value']) ?></p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
        <p class="text-xs uppercase tracking-wide text-slate-500">Out of Stock</p>
        <p class="text-2xl font-bold text-red-600"><?= $summary['out'] ?></p>
    </div>
</section>

<h2 class="text-xl font-semibold mb-4">Featured Products</h2>

<!-- Product cards rendered with foreach -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <?php foreach ($products as $product): ?>
        <?php
        // Availability badge logic
        if ($product['stock'] === 0) {
            $badgeText  = 'Out of Stock';
            $badgeClass = 'bg-red-100 text-red-700';
        } elseif ($product['stock'] <= 5) {
            $badgeText  = 'Low Stock';
            $badgeClass = 'bg-amber-100 text-amber-700';
        } else {
            $badgeText  = 'In Stock';
            $badgeClass = 'bg-green-100 text-green-700';
        }
        ?>
        <article class="bg-white rounded-xl shadow hover:shadow-lg transition p-5 flex flex-col">
            <span class="text-xs font-medium text-indigo-600 uppercase tracking-wide">
                <?= htmlspecialchars($product['category']) ?>
            </span>
            <h3 class="mt-1 text-lg font-semibold leading-snug">
                <?= htmlspecialchars($product['name']) ?>
            </h3>
            <p class="mt-3 text-2xl font-bold text-slate-900">
                <?= formatPrice($product['price']) ?>
            </p>
            <p class="text-sm text-slate-500 mt-1">
                Stock: <?= $product['stock'] ?>
            </p>
            <div class="mt-auto pt-4">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold <?= $badgeClass ?>">
                    <?= $badgeText ?>
                </span>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php require 'footer.php'; ?>
