<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Document</title>
 <?php include("links.php") ?>
</head>
<body>


<div class="container-fluid bg-light">
  <div class="row py-3">
    <div class="col-md-2 text-center">
      <div class="dashboard-profile-div">
        <img src="<?php echo $url?>assets/<?php if(isset($_SESSION['user_thumbnail'])) echo $_SESSION['user_thumbnail'] ?>" alt="">
        <h6 class="m-0 mt-1"><?php if(isset($_SESSION['user_name'])) echo $_SESSION['user_name']  ?></h6>
      </div>
    </div>
  </div>
</div>

  <div class="container-fluid dashboard-side-bar">
   <div class="row ">
    <div class="col-md-2 bg-light">
     <ul class="list-unstyled ">
      <li class="my-3 py-2 border-0 border-bottom fw-bold text-center"><a href="" class="text-decoration-none text-muted"><i class="fa-solid fa-grip"></i> Dashboard</a></li>
      <li class="my-3 py-2 border-0 border-bottom fw-bold text-center"><a href="<?php echo $url?>add-user.php" class="text-decoration-none text-muted"><i class="fa-solid fa-user"></i> Create User</a></li>
      <li class="my-3 py-2 border-0 border-bottom fw-bold text-center"><a href="" class="text-decoration-none text-muted"><i class="fa-solid fa-car"></i> Car</a></li>
      <li class="my-3 py-2 border-0 border-bottom fw-bold text-center"><a href="" class="text-decoration-none text-muted"><i class="fa-solid fa-user"></i> User</a></li>
      <li class="my-3 py-2 border-0 border-bottom fw-bold text-center"><a href="" class="text-decoration-none text-muted"><i class="fa-solid fa-users-line"></i> Clients</a></li>
      <li class="my-3 py-2 border-0 border-bottom fw-bold text-center"><a href="" class="text-decoration-none text-muted"><i class="fa-solid fa-code"></i> Divs team</a></li>
      <li class="my-3 py-2 border-0 border-bottom fw-bold text-center"><a href="" class="text-decoration-none text-muted"><i class="fa-solid fa-users-line"></i> Community</a></li>
            <li class="my-3 py-1 bg-warning fw-bold text-center"><a href="<?php echo $url?>logout.php" class="text-decoration-none text-muted"><i class="fa-solid fa-users-line"></i> Logout</a></li>
     </ul>

    </div>

    <div class="col-md-10">

