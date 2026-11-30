<?php
    $data = deliverys();
    $deliverys = $data['deliverys'] ?? [];

    if (isset($_GET['delivery_delete_id'])) {
        $id = $_GET['delivery_delete_id'] ?? '';
        $id = preg_replace('/[^0-9]/', '', $id);

        if(empty(edit_delivery($id))) {
            http_response_code(404);
            die('Hiba: a megadott azonosítóhoz nem található szállítmány.');
        }

        delete_delivery($id);
        header("Location: index.php?page=deliverys&success=1");
        exit();
    }

    if (isset($_GET['delivery_close_id'])) {
        $id = $_GET['delivery_close_id'] ?? '';
        $id = preg_replace('/[^0-9]/', '', $id);

        if(empty(edit_delivery($id))) {
            http_response_code(404);
            die('Hiba: a megadott azonosítóhoz nem található szállítmány.');
        }

        close_delivery($id);
        header("Location: index.php?page=deliverys&success=4");
        exit();
    }
    if (isset($_GET['delivery_storno_id'])) {
        $id = $_GET['delivery_storno_id'] ?? '';
        $id = preg_replace('/[^0-9]/', '', $id);

        if(empty(edit_delivery($id))) {
            http_response_code(404);
            die('Hiba: a megadott azonosítóhoz nem található szállítmány.');
        }

        storno_delivery($id);
        header("Location: index.php?page=deliverys&success=5");
        exit();
    }
?>
<a href="index.php?page=create_delivery">Új szállítmány létrehozása</a><br>
<?php include("error.php"); ?>

<?php if ($deliverys): ?>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Megnevezés</th>
                <th>Státusz</th>
                <th>Érkezés</th>
                <th>Létrehozva</th>
                <th>Műveletek</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($deliverys as $delivery): ?>
                <tr>
                    <td><?= (int) $delivery['id'] ?></td>
                    <td><?= htmlspecialchars($delivery['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= admin_status_label($delivery['status']) ?></td>
                    <td><?= htmlspecialchars($delivery['arriving_at'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($delivery['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="index.php?page=edit_delivery&amp;id=<?= (int) $delivery['id'] ?>">Szerkesztés</a>
                        <br>
                        <?php if ($delivery['status'] !== 'COMPLETED' && $delivery['status'] !== 'STORNO'): ?>
                            <a href="index.php?page=deliverys&amp;delivery_close_id=<?= (int) $delivery['id'] ?>">Lezárás</a>
                        <?php endif; ?>
                        <br>
                        <?php if ($delivery['status'] === 'COMPLETED'): ?>
                            <a href="index.php?page=deliverys&amp;delivery_storno_id=<?= (int) $delivery['id'] ?>">Storno</a>
                        <?php elseif ($delivery['status'] !== 'STORNO'): ?>
                            <a href="index.php?page=deliverys&amp;delivery_delete_id=<?= (int) $delivery['id'] ?>">Törlés</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Nem található szállítmány.</p>
<?php endif; ?>