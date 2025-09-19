<?php
namespace App\Controllers;
use App\Core\View;
use App\Models\Product;

class ProductController {
  public function index() {
    $products = Product::all();
    View::render('products/index', ['products'=>$products]);
  }
  public function create() {
    View::render('products/create');
  }
  public function store() {
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? null;
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $p = new Product($name, $price, $stock, $category);
    $p->save();
    header('Location: /products');
  }
  public function edit($id) {
    $product = Product::find($id);
    View::render('products/edit', ['product'=>$product]);
  }
  public function update($id) {
    Product::update($id, $_POST);
    header('Location: /products');
  }
  public function delete($id) {
    Product::delete($id);
    header('Location: /products');
  }
}
