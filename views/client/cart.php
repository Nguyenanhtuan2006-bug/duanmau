<?php
$cartModel = new CartModel();
$userid = $_SESSION['user']['id'] ?? 0;
$result = $cartModel->getAllProductInCart($userid);
?>

<?php require_once "./views/client/header.php" ?>

<main class="py-5">
    <div class="container">

        <h2 class="mb-4 text-center fw-bold">🛒 Giỏ hàng của bạn</h2>

        <?php if (empty($result)): ?>
            <div class="alert alert-warning text-center">
                Giỏ hàng của bạn đang trống.
            </div>
        <?php else: ?>

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">

                    <thead class="table-dark">
                        <tr>
                            <th>Ảnh</th>
                            <th>Thông tin</th>
                            <th>Số lượng</th>
                            <th>Giá</th>
                            <th>Tổng</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $tongTien = 0; ?>

                        <?php foreach ($result as $value):
                            $thanhTien = $value['price'] * $value['quantity'];
                            $tongTien += $thanhTien;
                        ?>
                            <tr>
                                <!-- Ảnh -->
                                <td>
                                    <img src="<?= $value['image'] ?>"
                                        class="img-fluid rounded"
                                        style="width:80px; height:80px; object-fit:cover;">
                                </td>

                                <!-- Tên -->
                                <td>
                                    <h6 class="mb-1"><?= $value['name'] ?></h6>
                                </td>

                                <!-- Số lượng -->
                                <td><?= $value['quantity'] ?></td>

                                <!-- Giá -->
                                <td class="text-danger fw-bold">
                                    <?= number_format($value['price']) ?> đ
                                </td>

                                <!-- Thành tiền -->
                                <td class="fw-bold">
                                    <?= number_format($thanhTien) ?> đ
                                </td>

                                <!-- Hành động -->
                                <td>
                                    <a href="<?= BASE_URL ?>?mode=client&action=updatecart&id=<?= $value['id'] ?>"
                                        class="btn btn-sm btn-warning mb-1">
                                        Sửa
                                    </a>

                                    <a href="<?= BASE_URL ?>?mode=client&action=deletecart&id=<?= $value['id'] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Xóa sản phẩm này khỏi giỏ?')">
                                        Xóa
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

            <!-- Tổng tiền -->
            <div class="text-end mt-4">
                <h4>
                    Tổng tiền:
                    <span class="text-danger fw-bold">
                        <?= number_format($tongTien) ?> đ
                    </span>
                </h4>

                <!-- Nút -->
                <a href="<?= BASE_URL ?>?action=product" class="btn btn-secondary">
                    ← Tiếp tục mua
                </a>

                <a href="#" class="btn btn-success">
                    Thanh toán
                </a>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php require_once "./views/client/footer.php" ?>