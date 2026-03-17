<?php require_once 'header.php' ?>

<main class="py-4">
    <div class="container">

        <!-- Tiêu đề -->
        <div class="text-center mb-4">
            <h2 class="fw-bold">Sản phẩm</h2>
        </div>

        <!-- Danh sách sản phẩm -->
        <div class="row g-4">
            <?php foreach ($data as $value): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm border-0">

                        <!-- Ảnh -->
                        <a href="./?action=detail&id=<?= $value['id'] ?>">
                            <img src="<?= $value['image'] ?>"
                                class="card-img-top"
                                style="height:220px; object-fit:cover;">
                        </a>

                        <!-- Nội dung -->
                        <div class="card-body text-center">
                            <a href="./?action=detail&id=<?= $value['id'] ?>"
                                class="text-decoration-none text-dark">
                                <h5 class="card-title"><?= $value['name'] ?></h5>
                            </a>

                            <p class="text-danger fw-bold">
                                <?= number_format($value['price']) ?> đ
                            </p>

                            <!-- Nút -->
                            <a href="./?action=detail&id=<?= $value['id'] ?>"
                                class="btn btn-outline-primary btn-sm">
                                Xem chi tiết
                            </a>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</main>

<?php require_once 'footer.php' ?>