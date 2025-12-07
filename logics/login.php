<?php include("../config/config.php") ?>
<?php

$email = $_POST['email'];
$pass = $_POST['password'];


if (empty($email) || empty($pass)) {

 echo json_encode(['code' => 0, 'msg' => "All fields are required❗"]);
} else {

 $sql = "SELECT * FROM users WHERE user_email = :email";
 $sql = $conn->prepare($sql);
 $sql->bindParam(":email", $email);
 $sql->execute();
 $email = $sql->fetchAll(PDO::FETCH_ASSOC);

 if (count($email) > 0) {
  if ($email[0]['user_password'] == $pass) {

   $_SESSION['user_id'] = $email[0]['user_id'];
   $_SESSION['user_name'] = $email[0]['user_name'];
   $_SESSION['user_email'] = $email[0]['user_email'];
   $_SESSION['user_role'] = $email[0]['user_role'];
   $_SESSION['user_thumbnail'] = $email[0]['user_thumbnail'];
   
   echo json_encode(['code' => 1, 'msg' => "WELCOME TO DASHBOARD"]);
  } else {

   echo json_encode(['code' => 0, 'msg' => "INCORRECT PASSWORD❗"]);
  };
 } else {

  echo json_encode(['code' => 0, 'msg' => "INCORRECT EMAIL❗"]);
 }
}




?>