<?php
include 'includes/header.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch($page){
    case 'home':
        include 'pages/home.php';
        break;
    case 'about':
        include 'pages/about.php';
        break;
    case 'contact':
        include 'pages/contact.php';
        break;
    default:
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        echo '<a href="index.php?page=home">Kembali ke Home</a>';
        break;
}

include 'includes/footer.php';
?>