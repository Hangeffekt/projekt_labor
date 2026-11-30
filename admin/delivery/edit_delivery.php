<?php
$errors = [];

if (!isset($_GET['id']) || $_GET['id'] === '') {
    http_response_code(400);
    die('Hiba: az azonosító megadása kötelező.');
}

$data = edit_delivery($_GET['id']);
$delivery = $data['delivery'] ?? [];
$products_list =  $data['prodcuts_list'] ?? [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST["eanbtn"])){
        $ean = $_POST['ean'] ?? '';
        $product_data = search_by_ean($ean);
        
        if(count($product_data) == 1){
            $search_data["product_id"] = $product_data[0]["id"];
            $search_data["inner_table_id"] = $delivery["id"];
            add_to_deliverylist($search_data);
            header("location:index.php?page=edit_delivery&id=".$delivery["id"]."&success=3");
        }
        else
            header("location:index.php?page=edit_delivery&id=".$delivery["id"]."&error=1");
    }

    if(isset($_POST["modify"])){
        $product_id = $_POST['product_id'] ?? '';
        $net_price = $_POST['net_price'] ?? '';
        $sale_price = $_POST['sale_price'] ?? '';
        $qty = $_POST['qty'] ?? '';
        $product_data = search_in_transaction($product_id, $delivery["id"]);

        if(count($product_data) == 1){
            $update_data["net_price"] = $net_price;
            $update_data["sale_price"] = $sale_price;
            $update_data["qty"] = $qty;
            modify_product_on_delivery_list($update_data, $product_id);
            header("location:index.php?page=edit_delivery&id=".$delivery["id"]."&success=2");
        }
        else{
            header("location:index.php?page=edit_delivery&id=".$delivery["id"]."&error=2");
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if(isset($_GET["delete_product"])){
        echo "Megy";
        $product_id = $_GET['delete_product'] ?? '';
        $product_data = search_in_transaction($product_id, $delivery["id"]);
        var_dump($product_id);
        if(count($product_data) == 1){
            delete_product_on_delivery_list($product_id);
            header("location:index.php?page=edit_delivery&id=".$delivery["id"]."&success=1");
        }
        else{
            header("location:index.php?page=edit_delivery&id=".$delivery["id"]."&error=2");
        }
    }
}
?>
<?php include("error.php"); ?>
<form method="post">
    <label for="ean">EAN-kód:</label>
    <input type="number" name="ean">
    <input type="submit" name="eanbtn" value="Keresés">
</form>

<?php if ($products_list): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Termék</th>
                <th>Nettó ár</th>
                <th>Eladási ár</th>
                <th>Mennyiség</th>
                <th>Műveletek</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products_list as $product): ?>
                <?php $formId = 'product-form-' . (int) $product['id']; ?>
                <?php $isPending = ($product['status'] === 'PENDING'); ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($product['brand_name'] . ' ' . $product['product_name'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <?php if ($isPending): ?>
                        <td>
                            <input type="number" name="net_price" form="<?= $formId ?>" value="<?= (int) $product['net_price'] ?>" required>
                        </td>
                        <td>
                            <input type="number" name="sale_price" form="<?= $formId ?>" value="<?= (int) $product['sale_price'] ?>" required>
                        </td>
                        <td>
                            <input type="number" name="qty" form="<?= $formId ?>" value="<?= (int) $product['qty'] ?>" required>
                        </td>
                        <td>
                            <form id="<?= $formId ?>" method="post" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <button type="submit" name="modify" value="1">Módosít</button>
                            </form>
                            <a href="index.php?page=edit_delivery&amp;id=<?= (int) $delivery['id'] ?>&amp;delete_product=<?= (int) $product['id'] ?>">Törlés</a>
                        </td>
                    <?php else: ?>
                        <td><?= (int) $product['net_price'] ?></td>
                        <td><?= (int) $product['sale_price'] ?></td>
                        <td><?= (int) $product['qty'] ?></td>
                        <td>-</td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Nem található termék.</p>
<?php endif; ?>