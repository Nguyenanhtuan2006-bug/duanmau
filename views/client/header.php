<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website bán hàng</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <header>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">

                <!-- Logo -->
                <a class="navbar-brand" href="<?= BASE_URL ?>?action=home">
                    <img src="./views/client/asset/img/Logo.png" alt="Logo" height="50">
                </a>

                <!-- Button mobile -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Menu -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center gap-3">

                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>?action=home">Trang chủ</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>?action=intro">Giới thiệu</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>?action=product">Sản phẩm</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link fs-5" href="<?= BASE_URL ?>?action=shop">🛒</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>?action=login">
                                <img src="./views/client/asset/img/User.png" width="30" alt="User">
                            </a>
                        </li>

                    </ul>
                </div>

            </div>
        </nav>

        <!-- Slider -->
        <section class="container mt-3">
            <img id="banner" class="img-fluid rounded w-100" src="./views/client/asset/img/Anh0.png" alt="Banner">
        </section>
    </header>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Slider JS -->
    <script>
        const imgElm = document.getElementById('banner');
        const imgArr = [
            './views/client/asset/img/Anh0.png',
            './views/client/asset/img/Anh1.png',
            './views/client/asset/img/Anh2.png',
            './views/client/asset/img/Anh3.png'
        ];

        let index = 0;

        setInterval(() => {
            index = (index + 1) % imgArr.length;
            imgElm.src = imgArr[index];
        }, 2000);
    </script>

</body>

</html>