<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "due_it_now";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
  // NOTE: no "Connected successfully" echo here — printing anything before
  // header('Location: ...') breaks redirects after login/register.
} catch(PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}
?>
