<div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th scope="col">Produk</th>
                <th scope="col" class="text-end">Harga</th>
                <th scope="col" class="text-center">Jumlah</th>
                <th scope="col" class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($item['name']) ?></td>
                    <td class="text-end"><?= rupiah($item['price']) ?></td>
                    <td class="text-center"><?= esc($item['qty']) ?></td>
                    <td class="text-end"><?= rupiah($item['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
