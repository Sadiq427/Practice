<?php include("../common/header.php") ?>
<?php if(!isset($_SESSION['user_id'])) echo header("location: {$url} ")  ?>
<?php include("../common/footer.php") ?>