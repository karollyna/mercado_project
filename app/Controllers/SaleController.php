<?php
namespace App\Controllers;
use App\Core\View;
use App\Models\Product;
use App\Models\Client;
use App\Models\Sale;

class SaleController {
  public function index() {
    $sales = Sale::all();
    View::render('sales/index', ['sales'=>$sales]);
  }
  public function create() {
    $products = Product::all();
    $clients = Client::all();
    View::render('sales/create', ['products'=>$products, 'clients'=>$clients]);
  }
  public function store() {
    $client_id = $_POST['client_id'] ?? null;
    $items = [];
    foreach ($_POST['product_id'] as $i => $pid) {
      $qty = (int)($_POST['quantity'][$i] ?? 0);
      if ($qty <= 0) continue;
      $prod = Product::find($pid);
      $items[] = ['product_id'=>$pid, 'quantity'=>$qty, 'price'=>$prod['price']];
    }
    if ($client_id && count($items)>0) {
      Sale::create($client_id, $items);
    }
    header('Location: /sales');
  }
  public function show($id) {
    $sale = Sale::find($id);
    $items = Sale::items($id);
    View::render('sales/show', ['sale'=>$sale, 'items'=>$items]);
  }
}
