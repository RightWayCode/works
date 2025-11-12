<?php
// echo "<pre>";
// print_r([
//     $filters,
//     $filtered
// ]);
// die;
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex flex-col md:flex-row">
    <!-- Sidebar -->
    <aside class="sticky top-0 w-full overflow-y-auto p-6 bg-white border-r md:w-60 md:h-screen">
        <h2 class="mb-6 text-2xl font-bold">Filters</h2>

        <!-- Category Filter -->
        <form method="get" id="filterForm">
            <input type="hidden" name="q" value="<?= $filtered['search'] ?>">
            <?php if (!empty($filtered['sort'] ?? '')) echo '<input type="text" name="sort" value="' . $filtered["sort"] . '">' ?>
            <div class="mb-6">
                <h3 class="mb-2 font-semibold">Category</h3>
                <ul class="p-2 space-y-2 overflow-y-auto">
                    <?php foreach ($filters['categories'] as $cat): ?>
                        <?php $active = in_array($cat, $filtered['filter']['categories'] ?? []); ?>
                        <li class="space-x-3 text-sm">
                            <input
                                type="checkbox"
                                name="categories[]"
                                value="<?= esc($cat) ?>"
                                <?= $active ? 'checked' : '' ?>
                                class="rounded border-gray-300 focus:ring-indigo-500"
                                onchange="document.getElementById('filterForm').submit()" />
                            <label><?= esc($cat) ?></label>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Brand Filter -->
            <div class="mb-6">
                <h3 class="mb-2 font-semibold">Brand</h3>
                <ul class="p-2 space-y-2 overflow-y-auto">
                    <?php foreach ($filters['brands'] as $brand): ?>
                        <?php $active = in_array($brand, $filtered['filter']['brands'] ?? []); ?>
                        <li class="space-x-3 text-sm">
                            <input
                                type="checkbox"
                                name="brands[]"
                                value="<?= esc($brand) ?>"
                                <?= $active ? 'checked' : '' ?>
                                class="rounded border-gray-300 focus:ring-indigo-500"
                                onchange="document.getElementById('filterForm').submit()" />
                            <label><?= esc($brand) ?></label>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </form>
    </aside>

    <!-- Main Section -->
    <main class="flex-1 p-2 sm:p-6">
        <div class="flex items-center justify-between mb-6">
            <div class="text-sm text-gray-500">
                Home > <span class="font-medium"><?= esc($filtered['search'] ?? 'Shop') ?></span>
            </div>

            <form method="get" id="sortForm">
                <input type="hidden" name="q" value="<?= $filtered['search'] ?>">
                <!-- Preserve selected categories -->
                <?php foreach (($filtered['filter']['categories'] ?? []) as $cat): ?>
                    <input type="hidden" name="categories[]" value="<?= esc($cat) ?>">
                <?php endforeach; ?>

                <!-- Preserve selected brands -->
                <?php foreach (($filtered['filter']['brands'] ?? []) as $brand): ?>
                    <input type="hidden" name="brands[]" value="<?= esc($brand) ?>">
                <?php endforeach; ?> <select
                    name="sort"
                    class="px-2 py-1 border rounded sm:px-3 sm:py-2 w-36 sm:w-48"
                    onchange="document.getElementById('sortForm').submit()">
                    <option value="latest" <?= $filtered['sort'] === 'latest' ? 'selected' : '' ?>>Sort: Newest</option>
                    <option value="price_asc" <?= $filtered['sort'] === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $filtered['sort'] === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                </select>
            </form>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-2 gap-2 sm:gap-6 lg:grid-cols-3 xl:grid-cols-4">
            <?php if (!empty($productsData)): ?>
                <?php foreach ($productsData as $product): ?>
                    <a href="/product/<?= strtolower(str_replace(' ', '-', $product['name'])) ?>/<?= $product['id'] ?>"
                        class="flex flex-col items-center p-2 transition bg-white rounded shadow hover:shadow-md">
                        <img src="<?= esc($product['image']) ?>" alt="<?= esc($product['name']) ?>" class="h-56 rounded" />
                        <div class="mt-4 text-center">
                            <h3 class="text-lg font-semibold text-gray-800"><?= esc($product['brand']) ?></h3>
                            <p class="text-sm text-gray-500"><?= esc($product['name']) ?></p>
                            <p class="mt-1 text-gray-900 text-md">
                                <?php
                                $discounted = $product['price'] - ($product['price'] * $product['discount'] / 100);
                                ?>
                                <span class="font-bold">$<?= number_format($discounted, 2) ?></span>
                                <?php if ($product['discount'] > 0): ?>
                                    <span class="ml-1 text-[12px] text-gray-400 line-through">$<?= number_format($product['price'], 2) ?></span>
                                    <span class="text-[10px] text-orange-400"> (<?= esc($product['discount']) ?>% OFF)</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center text-gray-500">No products match your filters.</div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            <!-- $pager->links() ?> -->
        </div>
    </main>
</div>
<?= $this->endSection() ?>