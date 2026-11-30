<?php
require_once "config.php";
try {
  $conn = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  //echo "Connected successfully";
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}


function load_page_file($page) {
    if(str_contains($page, 'tax')) {
        return __DIR__ . "\..\admin\\taxes\\{$page}.php";
    }
    else if(str_contains($page, 'brand')) {
        return __DIR__ . "\..\admin\\brands\\{$page}.php";
    }
    else if(str_contains($page, 'catalog')) {
        return __DIR__ . "\..\admin\\catalogs\\{$page}.php";
    }
    else if(str_contains($page, 'product')) {
        return __DIR__ . "\..\admin\\products\\{$page}.php";
    }
    else if(str_contains($page, 'main')) {
        return __DIR__ . "\..\admin\\{$page}.php";
    }
    else if(str_contains($page, 'admin')) {
        return __DIR__ . "\..\admin\\adminpages\\{$page}.php";
    }
    else if(str_contains($page, 'order')) {
        return __DIR__ . "\..\admin\\orders\\{$page}.php";
    }
    else if(str_contains($page, 'login')) {
        return __DIR__ . "\..\admin\\login.php";
    }
    else if(str_contains($page, 'orders')) {
        return __DIR__ . "\..\admin\\orders\\{$page}.php";
    }
    else if(str_contains($page, 'user')) {
        return __DIR__ . "\..\admin\\users\\{$page}.php";
    }
    else if(str_contains($page, 'delivery')) {
        return __DIR__ . "\..\admin\\delivery\\{$page}.php";
    }
    else {
        http_response_code(404);
        die('Hiba: az oldal nem található.');
    }
}

function last_ten_orders(){
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM orders LIMIT 10");

    $sql->execute();
    $data["orders"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function taxes(){
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM taxes
    order BY value ASC");

    $sql->execute();
    $data["taxes"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function createTax($data){
  global $conn;
  
  $sql = $conn->prepare("INSERT INTO `taxes` (`value`) VALUES (:value)");
  $sql->execute([
    ...$data
  ]);
}

function checkTaxExists($value) {
    global $conn;
    $sql = $conn->prepare("SELECT COUNT(*) FROM taxes WHERE value = :value");
    $sql->execute(['value' => $value]);
    return $sql->fetchColumn() > 0;
}

function edit_tax($id) {
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM taxes WHERE id = :id");

    $sql->execute(["id" => $id]);
    $data["tax"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function update_tax($data, $id){
  global $conn;
  
  $sql = $conn->prepare("UPDATE taxes 
                        SET value = :value
                        WHERE id = :id");
  $sql->execute([
      ...$data,
      "id" => $id
    ]);
}

function delete_tax($id) {
    global $conn;
    
    $sql = $conn->prepare("DELETE FROM taxes 
                          WHERE id = :id");
    $sql->execute(["id" => $id]);
}

function brands(){
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM brands
    order BY name ASC");

    $sql->execute();
    $data["brands"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function brand_exists($name) {
    global $conn;
    $sql = $conn->prepare("SELECT COUNT(*) FROM brands WHERE name = :name");
    $sql->execute(['name' => $name]);
    return $sql->fetchColumn() > 0;
}

function createBrand($data){
  global $conn;
  
  $sql = $conn->prepare("INSERT INTO `brands` (`name`) VALUES (:name)");
  $sql->execute([
    ...$data
  ]);
}

function edit_brand($id) {
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM brands WHERE id = :id");

    $sql->execute(["id" => $id]);
    $data["brand"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function update_brand($data, $id){
  global $conn;
  
  $sql = $conn->prepare("UPDATE brands 
                        SET name = :name
                        WHERE id = :id");
  $sql->execute([
      ...$data,
      "id" => $id
    ]);
}

function delete_brand($id) {
    global $conn;
    
    $sql = $conn->prepare("DELETE FROM brands 
                          WHERE id = :id");
    $sql->execute(["id" => $id]);
}

function catalogs(){
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM catalogs
    order BY name ASC");

    $sql->execute();
    $data["catalogs"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function checkCatalogExists($name) {
    global $conn;
    $sql = $conn->prepare("SELECT COUNT(*) FROM catalogs WHERE name = :name");
    $sql->execute(['name' => $name]);
    return $sql->fetchColumn() > 0;
}

function createCatalog($data){
  global $conn;
  
  $sql = $conn->prepare("INSERT INTO `catalogs` (`name`, `parent_id`, `visible`) VALUES (:name, :parent_id, :visible)");
  $sql->execute([
    ...$data
  ]);
}

function edit_catalog($id) {
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM catalogs WHERE id = :id");

    $sql->execute(["id" => $id]);
    $data["catalog"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function update_catalog($data, $id){
  global $conn;
  
  $sql = $conn->prepare("UPDATE catalogs 
                        SET name = :name, parent_id = :parent_id, visible = :visible
                        WHERE id = :id");
  $sql->execute([
      ...$data,
      "id" => $id
    ]);
}

function delete_catalog($id) {
    global $conn;
    
    $sql = $conn->prepare("DELETE FROM catalogs 
                          WHERE id = :id");
    $sql->execute(["id" => $id]);
}

function products(){
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT products.*, b.name AS brand_name, c.name AS catalog_name FROM products
        LEFT JOIN brands b ON products.brand_id = b.id
        LEFT JOIN catalogs c ON products.catalog_id = c.id");

    $sql->execute();
    $data["products"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function create_product($data){
  global $conn;
  
  $sql = $conn->prepare("INSERT INTO `products` (`brand_id`, `product_name`, `tax_id`, `catalog_id`, `ean`, `sale_price`, `visible`) VALUES (:brand_id, :product_name, :tax_id, :catalog_id, :ean, :sale_price, :visible)");
  $sql->execute([
    ...$data
  ]);
}

function checkProductExists($name, $excludedId) {
    global $conn;
    $sql = $conn->prepare("SELECT COUNT(*) FROM products WHERE product_name = :name AND id != :excludedId");
    $sql->execute(['name' => $name, 'excludedId' => $excludedId]);
    return $sql->fetchColumn();
}

function checkEanExists($ean, $excludedId) {
    global $conn;
    $sql = $conn->prepare("SELECT COUNT(*) FROM products WHERE ean = :ean AND id != :excludedId");
    $sql->execute(['ean' => $ean, 'excludedId' => $excludedId]);
    return $sql->fetchColumn();
}

function edit_product($id) {
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM products WHERE id = :id");

    $sql->execute(["id" => $id]);
    $data["product"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function update_product($data, $id){
  global $conn;
  
  $sql = $conn->prepare("UPDATE products 
                        SET product_name = :name, brand_id = :brand_id, tax_id = :tax_id, catalog_id = :catalog_id, ean = :ean, sale_price = :sale_price, visible = :visible
                        WHERE id = :id");
  $sql->execute([
      ...$data,
      "id" => $id
    ]);
}

function delete_product($id) {
    global $conn;
    
    $sql = $conn->prepare("DELETE FROM products 
                          WHERE id = :id");
    $sql->execute(["id" => $id]);
}

function admins(){
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM admins
    order BY name ASC");

    $sql->execute();
    $data["admins"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function checkAdminExists($email) {
    global $conn;
    $sql = $conn->prepare("SELECT COUNT(*) FROM admins WHERE email = :email");
    $sql->execute(['email' => $email]);
    return $sql->fetchColumn() > 0;
}

function create_admin($data){
  global $conn;
  
  $sql = $conn->prepare("INSERT INTO `admins` (`name`, `email`, `password`) VALUES (:name, :email, :password)");
  $sql->execute([
    ...$data
  ]);
}

function edit_admin($id) {
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM admins WHERE id = :id");

    $sql->execute(["id" => $id]);
    $data["admin"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function update_admin($data, $id){
  global $conn;
  
  $sql = $conn->prepare("UPDATE admins 
                        SET name = :name, email = :email
                        WHERE id = :id");
  $sql->execute([
      ...$data,
      "id" => $id
    ]);
}

function delete_admin($id) {
    global $conn;
    
    $sql = $conn->prepare("DELETE FROM admins 
                          WHERE id = :id");
    $sql->execute(["id" => $id]);
}

function getAdminByEmail($email) {
    global $conn;
    $sql = $conn->prepare("SELECT * FROM admins WHERE email = :email");
    $sql->execute(['email' => $email]);
    return $sql->fetch(PDO::FETCH_ASSOC);
}

function orders(){
    global $conn;
    $data = [];

    $sql = $conn->prepare("SELECT o.*, u.first_name, u.last_name, SUM(oi.qty * oi.price) as total_amount FROM orders o
    left JOIN users u ON o.user_id = u.id
    left join order_items oi ON o.id = oi.order_id
    group BY o.id
    order BY o.created_at DESC");

    $sql->execute();
    $data["orders"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function getTransactionTotal($innerTableId) {
    global $conn;

        $sql = $conn->prepare("
            SELECT SUM(qty * net_price) AS total
            FROM transactions
            WHERE inner_table_id = :inner_table_id
        ");
        $sql->execute([
            'inner_table_id' => $innerTableId
        ]);
    return $sql->fetchColumn();
}

function edit_order($id) {
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT o.*, u.*, z.city as city, SUM(oi.qty * oi.price) as total_amount FROM orders o
    left join order_items oi ON o.id = oi.order_id
    left join users u ON o.user_id = u.id
    left join zip_code z ON u.irsz = z.code
    WHERE o.id = :id
    GROUP BY o.id");

    $sql->execute(["id" => $id]);
    $data["order"] = $sql->fetch(PDO::FETCH_ASSOC);

    $sql_items = $conn->prepare("SELECT oi.*, p.product_name FROM transactions oi
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE oi.inner_table_id = :id");

    $sql_items->execute(["id" => $id]);
    $data["order_items"] = $sql_items->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function update_order_status($id, $newStatus){
    global $conn;
    
    $sql = $conn->prepare("UPDATE orders 
                          SET status = :status
                          WHERE id = :id");
    $sql->execute([
        "status" => $newStatus,
        "id" => $id
    ]);
}

function edit_user($id) {
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM users WHERE id = :id");

    $sql->execute(["id" => $id]);
    $data["user"] = $sql->fetch(PDO::FETCH_ASSOC);

    return $data;
}

function update_user($id, $data){
    global $conn;
    
    $sql = $conn->prepare("UPDATE users 
                          SET first_name = :first_name,
                              last_name = :last_name,
                              email = :email,
                              phone = :phone,
                              irsz = :irsz,
                              address = :address,
                              invoice_address = :invoice_address,
                              invoice_irsz = :invoice_irsz,
                              name = :name,
                              tax_number = :tax_number
                          WHERE id = :id");
    $sql->execute([
        ...$data,
      "id" => $id
    ]);
}

function users(){
    global $conn;

    $data = [];
    $sql = $conn->prepare("SELECT * FROM users
    order BY first_name, last_name ASC");

    $sql->execute();
    $data["users"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function create_user($data){
    global $conn;
    
    $sql = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, irsz, address, invoice_address, invoice_irsz, name, tax_number)
                          values( :first_name, :last_name, :email, :phone, :irsz, :address, :invoice_address, :invoice_irsz, :name, :tax_number)");
    $sql->execute([
        ...$data
    ]);
}

function check_email($data, $excludedId){
    global $conn;

    $sql = $conn->prepare("SELECT count(*) as db FROM users WHERE email = :email AND id != :excludedId");

    $sql->execute([
        ...$data,
        "excludedId" => $excludedId]);
    $result = $sql->fetch(PDO::FETCH_ASSOC);

    return $result;
}

function check_tax_number($data, $excludedId){
    global $conn;

    $sql = $conn->prepare("SELECT count(*) as db FROM users WHERE tax_number = :tax_number AND id != :excludedId");

    $sql->execute([...$data,
        "excludedId" => $excludedId]);
    $result = $sql->fetch(PDO::FETCH_ASSOC);

    return $result;
}

function deliverys(){
    global $conn;
    $data = [];
    $sql = $conn->prepare("SELECT * FROM delivery
    order BY arriving_at desc");

    $sql->execute();
    $data["deliverys"] = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function createDelivery($data){
  global $conn;
  
  $sql = $conn->prepare("INSERT INTO `delivery` (`name`, `arriving_at`) VALUES (:name, :arriving_at)");
  $sql->execute([
    ...$data
  ]);
}

function edit_delivery($id) {
    global $conn;
    $sql = $conn->prepare("SELECT * FROM delivery WHERE id = :id");

    $sql->execute(["id" => $id]);
    $data["delivery"] = $sql->fetch(PDO::FETCH_ASSOC);

    $sql = $conn->prepare("SELECT t.*, p.product_name, b.name as brand_name FROM transactions t 
    inner join products p on p.id = t.product_id
    inner join brands b on b.id = p.brand_id
    WHERE t.inner_table_id = :id and t.type = 'IN'
    ");

    $sql->execute(["id" => $id]);
    $data["prodcuts_list"] = $sql->fetchAll(PDO::FETCH_ASSOC);
    return $data;
}

function delete_delivery($id) {
    global $conn;
    
    $sql = $conn->prepare("DELETE FROM transactions where inner_table_id = :id AND status != 'COMPLETED'");
    $sql->execute(["id" => $id]);

    $sql = $conn->prepare("DELETE FROM delivery 
                          WHERE id = :id AND status != 'COMPLETED'");
    $sql->execute(["id" => $id]);
}

function close_delivery($id) {
    global $conn;

    $sql = $conn->prepare("UPDATE delivery SET status = 'COMPLETED'
                          WHERE id = :id");
    $sql->execute(["id" => $id]);

    $sql = $conn->prepare("UPDATE transactions SET status = 'COMPLETED'
                          WHERE inner_table_id = :id");
    $sql->execute(["id" => $id]);
}

function search_by_ean($ean){
    global $conn;
    $sql = $conn->prepare("SELECT * FROM products
    where ean = :ean");

    $sql->execute(["ean" => $ean]);
    $data = $sql->fetchAll(PDO::FETCH_ASSOC);

    return $data;
}

function add_to_deliverylist($data){
    global $conn;
  
    $sql = $conn->prepare("INSERT INTO `transactions` (`type`, `status`, `inner_table_id`, `product_id`, qty) VALUES ('IN', 'PENDING', :inner_table_id, :product_id, 1)");
    $sql->execute([
        ...$data
    ]);
}

function search_in_transaction($id, $inner_table_id){
    global $conn;

    $sql = $conn->prepare("SELECT * from `transactions`
    where id = :id and inner_table_id = :inner_table_id and type = 'IN'");
    $sql->execute(
        ["id" => $id,
        "inner_table_id" => $inner_table_id]
    );
    return $data = $sql->fetchAll(PDO::FETCH_ASSOC);
}

function modify_product_on_delivery_list($data, $id){
    global $conn;

    $sql = $conn->prepare("UPDATE transactions 
                          SET net_price = :net_price,
                              sale_price = :sale_price,
                              qty = :qty
                          WHERE id = :id");
    $sql->execute([
        ...$data,
      "id" => $id
    ]);
}

function delete_product_on_delivery_list($id){
    global $conn;
    
    $sql = $conn->prepare("DELETE FROM transactions 
                          WHERE id = :id AND status is not 'COMPLETED'");
    $sql->execute(["id" => $id]);
}

function storno_delivery($id){
    global $conn;

    $sql = $conn->prepare("UPDATE transactions 
                          SET status = 'STORNO'
                          WHERE id = :id");
    $sql->execute([
      "id" => $id
    ]);
    
    $sql = $conn->prepare("UPDATE delivery 
                          SET status = 'STORNO'
                          WHERE id = :id");
    $sql->execute([
      "id" => $id
    ]);
}
?>