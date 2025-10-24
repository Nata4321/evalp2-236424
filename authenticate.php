<?php
$user = "admin";
$pass = "1234";

if ($_POST['username'] === $user && $_POST['password'] === $pass) {
  header("Location: dashboard.php");
} else {
  echo "<script>alert('Credenciales incorrectas'); window.location='login.php';</script>";
}
?>