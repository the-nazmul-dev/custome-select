<?php

include "db.php";

$page = $_POST['page'];
$search = $_POST['search'];
$type = $_POST['type'] ?? '';

$limit = 10;
$offset = ($page - 1) * $limit;

$sql = $mysqli->prepare("SELECT * FROM `users` WHERE `bangla_name` LIKE ? OR `english_name` LIKE ? ORDER BY `id` DESC LIMIT ? OFFSET ? ");
$search_param = "%$search%";
$sql->bind_param("ssii", $search_param, $search_param, $limit, $offset);
$sql->execute();
$result = $sql->get_result();

while ($row = $result->fetch_assoc()) {
    $id = htmlspecialchars($row['id']??'');
    $bangla_name = htmlspecialchars($row['bangla_name']??'');
    $english_name = htmlspecialchars($row['english_name']??'');
    ?>
    <div class="sb-item" data-id="<?php echo $id; ?>"><?php echo $english_name; ?></div>
    <?php
}