<?php
    // Обов'язково стартуємо сесію на самому початку файлу!
    session_start();
    
    require_once("layout/header.php");
    require_once("layout/left_menu.php");
    
    if(isset($_GET["action"]) && $_GET["action"] == "main")
    {
        require_once("views/main.php");
    }
    else if(isset($_GET["action"]) && $_GET["action"] == "about")
    {
        require_once("views/about.php");
    }
    else if(isset($_GET["action"]) && $_GET["action"] == "registration")
    {
        require_once("views/registration.php");
    }
    else if(isset($_GET["action"]) && $_GET["action"] == "registration_successful")
    {
        require_once("views/registration_successful.php");
    }
    // ДОДАНО: маршрут для сторінки авторизації
    else if(isset($_GET["action"]) && $_GET["action"] == "login")
    {
        require_once("views/login.php");
    }
    else if(isset($_GET["action"]) && $_GET["action"] == "laptops") {
        require_once("views/laptops.php");
    }
    else if(isset($_GET["action"]) && $_GET["action"] == "create_laptop") {
        require_once("views/create_laptop.php");
    }
    else if(isset($_GET["action"]) && $_GET["action"] == "view_laptop") {
        require_once("views/view_laptop.php");
    }
    else if(isset($_GET["action"]) && $_GET["action"] == "update_laptop") {
        require_once("views/update_laptop.php");
    }
    else if(isset($_GET["action"]) && $_GET["action"] == "delete_laptop") {
        require_once("views/delete_laptop.php");
    }
    else 
    {
        require_once("views/main.php");
    }
    
    require_once("layout/footer.php");
?>

