<?php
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
    // Додаємо маршрут для сторінки реєстрації
    else if(isset($_GET["action"]) && $_GET["action"] == "registration")
    {
        require_once("views/registration.php");
    }
    // Додаємо маршрут для сторінки успішної реєстрації
    else if(isset($_GET["action"]) && $_GET["action"] == "registration_successful")
    {
        require_once("views/registration_successful.php");
    }
    else 
    {
        require_once("views/main.php");
    }
    
    require_once("layout/footer.php");
?>