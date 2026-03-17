<?php require_once 'header.php' ?>

<main class="d-flex align-items-center justify-content-center" style="min-height:80vh;">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card shadow-sm p-4">
                    
                    <h3 class="text-center mb-4 fw-bold">Đăng nhập</h3>

                    <form action="<?= BASE_URL ?>?action=login" method="POST">

                        <!-- Username -->
                        <div class="mb-3">
                            <label class="form-label">Tên đăng nhập</label>
                            <input type="text" 
                                   name="username" 
                                   class="form-control" 
                                   placeholder="Nhập tên của bạn"
                                   required>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">Mật khẩu</label>
                            <input type="password" 
                                   name="password" 
                                   class="form-control" 
                                   placeholder="Nhập mật khẩu của bạn"
                                   required>
                        </div>

                        <!-- Button -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary">
                                Đăng nhập
                            </button>
                        </div>

                        <!-- Link đăng ký -->
                        <p class="text-center mb-0">
                            Bạn chưa có tài khoản? 
                            <a href="<?= BASE_URL ?>?action=register" class="text-decoration-none">
                                Đăng ký
                            </a>
                        </p>

                    </form>

                </div>

            </div>
        </div>

    </div>
</main>

<?php require_once 'footer.php' ?>