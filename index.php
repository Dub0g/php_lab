<?php
session_start();

require_once("layout/header.php");
require_once("layout/left_menu.php");

$action = $_GET["action"] ?? "main";

if ($action === "main") {
    require_once("views/main.php");
} elseif ($action === "about") {
    require_once("views/about.php");
} elseif ($action === "registration") {
    require_once("views/registration.php");
} elseif ($action === "registration_successful") {
    require_once("views/registration_successful.php");
} elseif ($action === "login") {
    require_once("views/login.php");
} elseif ($action === "laptops") {
    require_once("views/laptops.php");
} elseif ($action === "create_laptop") {
    require_once("views/create_laptop.php");
} elseif ($action === "view_laptop") {
    require_once("views/view_laptop.php");
} elseif ($action === "update_laptop") {
    require_once("views/update_laptop.php");
} elseif ($action === "delete_laptop") {
    require_once("views/delete_laptop.php");
} elseif ($action === "categories") {
    require_once("views/categories.php");
} else {
    require_once("views/main.php");
}

require_once("layout/footer.php");
?>