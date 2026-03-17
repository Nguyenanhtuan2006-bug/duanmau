<?php require_once 'header.php' ?>

<main class="py-4">
    <div class="container">

        <!-- Giới thiệu -->
        <section class="mb-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Giới thiệu</h2>
            </div>

            <div class="card shadow-sm p-4">
                <p class="mb-0">
                    Chào mừng đến với TeddyShop – Thiên đường dành cho những người yêu thú cưng!
                    Chúng tôi chuyên cung cấp các giống chó, mèo thuần chủng, khỏe mạnh với đầy đủ giấy tờ và nguồn gốc rõ ràng.
                    Mỗi bé thú cưng tại shop đều được chăm sóc chu đáo, tiêm phòng đầy đủ và bảo hành sức khỏe rõ ràng.
                    Không chỉ là nơi bán thú cưng, chúng tôi còn trao gửi yêu thương và kết nối những trái tim yêu động vật.
                    Hãy để TeddyShop giúp bạn tìm thấy một người bạn nhỏ trung thành và đáng yêu ngay hôm nay!
                </p>
            </div>
        </section>

        <!-- Sản phẩm -->
        <section>
            <div class="text-center mb-4">
                <h2 class="fw-bold">Sản phẩm nổi bật</h2>
            </div>

            <div class="row g-4">
                <?php foreach ($data as $value): ?>
                    <div class="col-md-3 col-sm-6">
                        <div class="card h-100 shadow-sm border-0">

                            <!-- Ảnh -->
                            <a href="./?action=detail&id=<?= $value['id'] ?>">
                                <img src="<?= $value['image'] ?>"
                                    class="card-img-top"
                                    style="height:200px; object-fit:cover;">
                            </a>

                            <!-- Nội dung -->
                            <div class="card-body text-center">
                                <a href="./?action=detail&id=<?= $value['id'] ?>" class="text-decoration-none text-dark">
                                    <h5 class="card-title"><?= $value['name'] ?></h5>
                                </a>

                                <p class="text-danger fw-bold">
                                    <?= number_format($value['price']) ?> đ
                                </p>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
</main>

<?php require_once 'footer.php' ?>