<?php require_once 'header.php' ?>

<main class="py-5">
    <div class="container d-flex justify-content-center">

        <div class="card shadow-sm p-4" style="max-width:500px; width:100%;">

            <h3 class="text-center mb-4">Cập nhật giỏ hàng</h3>

            <form method="POST" action="<?= BASE_URL ?>?mode=client&action=updatecart&id=<?= $data['id'] ?>">

                <!-- Tên -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tên sản phẩm</label>
                    <p class="form-control-plaintext"><?= $data['name'] ?></p>
                </div>

                <!-- Giá -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Giá</label>
                    <p class="form-control-plaintext text-danger fw-bold">
                        <?= number_format($data['price']) ?> đ
                    </p>
                </div>

                <!-- Số lượng -->
                <div class="mb-3">
                    <label class="form-label">Số lượng</label>
                    <input type="number"
                        name="quantity"
                        class="form-control"
                        value="<?= $data['quantity'] ?>"
                        min="1" required>
                </div>

                <!-- Hidden -->
                <input type="hidden" name="cartid" value="<?= $data['id'] ?>">
                <input type="hidden" name="productid" value="<?= $data['productid'] ?>">
                <input type="hidden" name="id" value="<?= $data['cartid'] ?>">

                <!-- Button -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        Cập nhật
                    </button>
                </div>

            </form>

        </div>

    </div>
</main>

<?php require_once 'footer.php' ?>