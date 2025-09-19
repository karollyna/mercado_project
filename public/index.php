<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Core\Router;

$router = new Router();

// Product routes
$router->add('GET','/','App@redirect');
$router->add('GET','/products','ProductController@index');
$router->add('GET','/products/create','ProductController@create');
$router->add('POST','/products/store','ProductController@store');
$router->add('GET','/products/{id}/edit','ProductController@edit');
$router->add('POST','/products/{id}/update','ProductController@update');
$router->add('GET','/products/{id}/delete','ProductController@delete');

// Client routes
$router->add('GET','/clients','ClientController@index');
$router->add('GET','/clients/create','ClientController@create');
$router->add('POST','/clients/store','ClientController@store');
$router->add('GET','/clients/{id}/edit','ClientController@edit');
$router->add('POST','/clients/{id}/update','ClientController@update');
$router->add('GET','/clients/{id}/delete','ClientController@delete');

// Sale routes
$router->add('GET','/sales','SaleController@index');
$router->add('GET','/sales/create','SaleController@create');
$router->add('POST','/sales/store','SaleController@store');
$router->add('GET','/sales/{id}','SaleController@show');

// Simple redirect and helper for root
class App {
  public function redirect() {
    header('Location: /products');
  }
}

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$router->dispatch($method, $uri);