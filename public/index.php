<?php

    require "../vendor/autoload.php"; // caminho par o autoload

    // Objeto que carregará o caminho da rota
    $route = new \App\Route; 

    // testes
    echo 'Esta funcionando';
    
    echo '<hr/>';
    print_r($route->getUrl());

    echo '<hr/>';
    echo '<pre>';
    print_r($route->getRoutes());
    echo '</pre>';

?>