<?php require_once 'header.php' ?>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-3 col-lg-2 bg-dark text-white min-vh-100 p-3">

            <h5 class="text-uppercase mb-3">Admin</h5>

            <ul class="nav flex-column">

                <li class="nav-item text-secondary small mt-2">
                    Quản lý danh mục
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>?mode=admin&action=listcategory">
                        Danh sách danh mục
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>?mode=admin&action=addcategory">
                        Thêm mới danh mục
                    </a>
                </li>

                <li class="nav-item text-secondary small mt-3">
                    Quản lý sản phẩm
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>?mode=admin&action=listproduct">
                        Danh sách sản phẩm
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>?mode=admin&action=addproduct">
                        Thêm mới sản phẩm
                    </a>
                </li>

                <li class="nav-item mt-3">
                    <a class="nav-link text-danger" href="<?= BASE_URL ?>?mode=admin&action=logout">
                        Đăng xuất
                    </a>
                </li>

            </ul>
        </aside>

        <!-- CONTENT -->
        <main class="col-md-9 col-lg-10 p-4">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-4">Sửa danh mục</h4>

                    <form method="POST"
                        action="<?= BASE_URL ?>?mode=admin&action=updateitemcategory&id=<?= $data_category['id'] ?>">

                        <!-- ID -->
                        <div class="mb-3">
                            <label class="form-label">Số thứ tự</label>
                            <input type="number"
                                name="id"
                                class="form-control"
                                value="<?= $data_category['id'] ?>"
                                readonly>
                        </div>

                        <!-- Tên -->
                        <div class="mb-3">
                            <label class="form-label">Tên thú cưng</label>
                            <input type="text"
                                name="name"
                                class="form-control"
                                value="<?= $data_category['name'] ?>"
                                required>
                        </div>

                        <!-- Loại -->
                        <div class="mb-3">
                            <label class="form-label">Kiểu thú cưng</label>
                            <select name="type" class="form-select">

                                <option value="1" <?= ($data_category['type'] == 1) ? 'selected' : '' ?>>
                                    Chó
                                </option>

                                <option value="2" <?= ($data_category['type'] == 2) ? 'selected' : '' ?>>
                                    Mèo
                                </option>

                            </select>
                        </div>

                        <!-- Button -->
                        <button type="submit" class="btn btn-primary">
                            Cập nhật
                        </button>

                        <a href="<?= BASE_URL ?>?mode=admin&action=listcategory"
                            class="btn btn-secondary ms-2">
                            Quay lại
                        </a>

                    </form>

                </div>
            </div>

        </main>

    </div>
</div>

<?php require_once 'footer.php' ?>