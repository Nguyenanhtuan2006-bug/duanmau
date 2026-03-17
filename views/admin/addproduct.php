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

                    <h4 class="mb-4">Thêm mới sản phẩm</h4>

                    <form method="POST"
                        action="<?= BASE_URL ?>?mode=admin&action=additemproduct"
                        enctype="multipart/form-data">

                        <!-- Tên -->
                        <div class="mb-3">
                            <label class="form-label">Tên sản phẩm</label>
                            <input type="text"
                                name="name"
                                class="form-control"
                                placeholder="Nhập tên sản phẩm"
                                required>
                        </div>

                        <!-- Giá -->
                        <div class="mb-3">
                            <label class="form-label">Giá sản phẩm</label>
                            <input type="number"
                                name="price"
                                class="form-control"
                                placeholder="Nhập giá"
                                required>
                        </div>

                        <!-- Mô tả -->
                        <div class="mb-3">
                            <label class="form-label">Mô tả</label>
                            <textarea name="description"
                                class="form-control"
                                rows="3"
                                placeholder="Nhập mô tả"></textarea>
                        </div>

                        <!-- Ảnh -->
                        <div class="mb-3">
                            <label class="form-label">Ảnh sản phẩm</label>
                            <input type="file"
                                name="image"
                                class="form-control"
                                accept="image/*"
                                onchange="previewImage(event)">

                            <!-- Preview -->
                            <img id="preview"
                                class="mt-3 img-thumbnail d-none"
                                style="width:120px; height:120px; object-fit:cover;">
                        </div>

                        <!-- Danh mục -->
                        <div class="mb-3">
                            <label class="form-label">Danh mục</label>
                            <select name="category_id" class="form-select">
                                <?php foreach ($data_category as $value): ?>
                                    <option value="<?= $value['id'] ?>">
                                        <?= $value['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Button -->
                        <button type="submit" class="btn btn-primary">
                            Thêm mới
                        </button>

                        <a href="<?= BASE_URL ?>?mode=admin&action=listproduct"
                            class="btn btn-secondary ms-2">
                            Quay lại
                        </a>

                    </form>

                </div>
            </div>

        </main>

    </div>
</div>

<!-- JS preview ảnh -->
<script>
    function previewImage(event) {
        const img = document.getElementById('preview');
        img.src = URL.createObjectURL(event.target.files[0]);
        img.classList.remove('d-none');
    }
</script>

<?php require_once 'footer.php' ?>