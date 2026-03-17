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

                    <h4 class="mb-4">Danh sách sản phẩm</h4>

                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Tên</th>
                                <th>Giá</th>
                                <th>Mô tả</th>
                                <th>Ảnh</th>
                                <th>Loại</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($result as $key => $value): ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>

                                    <td><?= $value['name'] ?></td>

                                    <td class="text-danger fw-bold">
                                        <?= number_format($value['price']) ?>đ
                                    </td>

                                    <td style="max-width:200px;">
                                        <?= $value['description'] ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($value['image'])): ?>
                                            <img src="<?= $value['image'] ?>" 
                                                 class="img-thumbnail"
                                                 style="width:80px; height:80px; object-fit:cover;">
                                        <?php else: ?>
                                            <span class="text-muted">Không có</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= ($value['category_id'] == 1) ? 'Chó' : 'Mèo' ?>
                                    </td>

                                    <td>
                                        <a class="btn btn-warning btn-sm"
                                           href="<?= BASE_URL ?>?mode=admin&action=updateproduct&id=<?= $value['id'] ?>">
                                            Sửa
                                        </a>

                                        <a class="btn btn-danger btn-sm"
                                           href="<?= BASE_URL ?>?mode=admin&action=deleteproduct&id=<?= $value['id'] ?>"
                                           onclick="return confirm('Bạn có muốn xóa không?')">
                                            Xóa
                                        </a>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>

                </div>
            </div>

        </main>

    </div>
</div>

<?php require_once 'footer.php' ?>