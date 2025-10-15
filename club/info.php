<?php
session_start();
$errorname='';
$errorcount='';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   if (empty($_POST['name'])) {
    $errorname="<div class='alert alert-danger'>Enter Your Name</div>";
   }
   if (empty($_POST['count'])) {
    $errorcount="<div class='alert alert-danger'>Enter Family Count</div>";
   }
    if (empty($errorname) && empty($errorcount)) {
      $_SESSION['name'] = $_POST['name'];
      $_SESSION['count'] = $_POST['count'];
      header("Location: subscribe.php");
      exit;
   }
}

?>
<!doctype html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
  <body>
      <form method="post">
        <label for="">Member Name</label><br>
        <input type="text" name="name" value="<?= isset($_POST['name']) ? $_POST['name'] : ''?>">
        <?=$errorname?><br>
        <h6>Club Subscribion Starts With <b>10,000 EGP</b></h6><br>
        <label for="">Count Of Family Members</label><br>
        <input type="number" name="count" value="<?= isset($_POST['count']) ? $_POST['count'] : ''?>">
        <?=$errorcount?><br>
        <h6>Cost Of Each Member Is <b>2,500 EGP</b></h6><br>
        <button name="go">Go</button>
      </form>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>