<?php 
    $title = 'recieve';
    require_once './includes/header.php';
    require_once './db/conn.php';
 ?>

<?php    echo $_POST['email']; ?>
<?php    echo $_POST['address']; ?>
<?php    echo $_POST['city']; ?>
<?php    echo $_POST['province']; ?>
<?php    echo $_POST['postal_code']; ?>
<h1>Testing!!</h1>

<?php
require_once '../includes/footer.php';
?>