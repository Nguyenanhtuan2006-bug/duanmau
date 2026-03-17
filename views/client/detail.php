<?php require_once 'header.php' ?>

<main class="py-5">
    <div class="container">

        <div class="row g-5">

            <!-- Ảnh -->
            <div class="col-md-6 text-center">
                <img src="<?= $value['image'] ?>"
                    class="img-fluid rounded shadow"
                    style="max-height:400px;">
            </div>

            <!-- Thông tin -->
            <div class="col-md-6">
                <h2 class="fw-bold mb-3"><?= $value['name'] ?></h2>

                <p class="text-danger fs-4 fw-bold">
                    <?= number_format($value['price']) ?> đ
                </p>

                <p class="mb-4">
                    <strong>Mô tả:</strong> <?= $value['description'] ?>
                </p>

                <!-- Form -->
                <form onsubmit="onSubmitForm(event)">

                    <!-- Số lượng -->
                    <div class="d-flex align-items-center mb-4">
                        <span class="me-3 fw-semibold">Số lượng:</span>

                        <button type="button" class="btn btn-outline-secondary" onclick="tru()">-</button>

                        <input type="number"
                            id="quantity"
                            name="quantity"
                            value="1"
                            min="1"
                            class="form-control mx-2 text-center"
                            style="width:80px;">

                        <button type="button" class="btn btn-outline-secondary" onclick="cong()">+</button>
                    </div>

                    <!-- Hidden -->
                    <input type="hidden" name="productid" value="<?= $id ?>">

                    <!-- Button -->
                    <button type="submit" class="btn btn-primary w-100">
                        🛒 Thêm vào giỏ hàng
                    </button>

                </form>

            </div>

        </div>

    </div>
</main>

<!-- JS -->
<script>
    let qty = document.getElementById('quantity');

    function cong() {
        qty.value = parseInt(qty.value) + 1;
    }

    function tru() {
        if (qty.value > 1) {
            qty.value = parseInt(qty.value) - 1;
        }
    }

    async function onSubmitForm(e) {
        e.preventDefault();

        const quantity = document.querySelector('input[name="quantity"]').value;
        const productid = document.querySelector('input[name="productid"]').value;

        const formData = new FormData();
        formData.append('quantity', quantity);
        formData.append('productid', productid);

        try {
            const response = await fetch(`<?= BASE_URL ?>?mode=client&action=addtocart`, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            alert(data.message);

        } catch (error) {
            console.log(error);
        }
    }
</script>

<?php require_once 'footer.php' ?>