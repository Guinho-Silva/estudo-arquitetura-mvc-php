<?php

// Namespece de identificação
namespace App;

// Classe de configuração da rota
class Route{
    // Classificar as rotas da aplicação

    private $routes;

    // Método construtor
    public function __construct()
    {
        $this->initRoutes();
    }

    // Pega as rotas
    public function getRoutes(){
        return $this->routes;
    
    }

    // Seta as rotas
    public function setRoutes(array $routes){

        $this->routes = $routes;
    
    }


    public function initRoutes(){
        // Configurando o arrays para consumir o através de rotas o controller

        $routes['home'] = array(
            // difinição do indicie
            'route' => '/',
            'controller' => 'indexController',
            'action' => 'index'
        );

        $routes['sobre_nos'] = array(
            // difinição do indicie
            'route' => '/sobre_nos',
            'controller' => 'indexController',
            'action' => 'sobreNos'
        );

        // Passando os arrays das rotas definidas para metedo setRoutes
        $this->setRoutes($routes);
    }
    
    // Recebemos um paramentro, para sabermos, qual é a url sendo usado no momento 
    public function run(){

    }

    public function getUrl(){
        // Retorna o caminho atual
        return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }
}

?>