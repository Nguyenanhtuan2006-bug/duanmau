<?php require_once 'header.php' ?>

<div class="container mt-5">

    <?php if (!isset($_SESSION['user'])): ?>

        <!-- CHƯA ĐĂNG NHẬP -->
        <div class="alert alert-warning text-center">
            <h4>Bạn chưa đăng nhập!</h4>
            <p>Vui lòng đăng nhập để xem thông tin cá nhân</p>

            <a href="<?= BASE_URL ?>?action=login" class="btn btn-primary">
                Đăng nhập
            </a>
        </div>

    <?php else: ?>

        <!-- ĐÃ ĐĂNG NHẬP -->
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-body text-center">

                        <h3 class="mb-3">Thông tin cá nhân</h3>

                        <hr>

                        <p><strong>ID:</strong> <?= $_SESSION['user']['id'] ?></p>

                        <p><strong>Tên đăng nhập:</strong> 
                            <?= $_SESSION['user']['username'] ?>
                        </p>

                        <p>
                            <strong>Vai trò:</strong> 
                            <span class="badge bg-<?= ($_SESSION['user']['role'] == 'admin') ? 'danger' : 'primary' ?>">
                                <?= $_SESSION['user']['role'] ?>
                            </span>
                        </p>

                        <hr>

                        <a href="<?= BASE_URL ?>?action=home" class="btn btn-secondary">
                            Trang chủ
                        </a>

                        <a href="<?= BASE_URL ?>?mode=admin" class="btn btn-dark">
                            Trang admin
                        </a>

                    </div>
                </div>

            </div>
        </div>

    <?php endif; ?>

</div>

<?php require_once 'footer.php' ?>