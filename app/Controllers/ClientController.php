<?php
namespace App\Controllers;
use App\Core\View;
use App\Models\Client;

class ClientController {
  public function index() {
    $clients = Client::all();
    View::render('clients/index', ['clients'=>$clients]);
  }
  public function create() {
    View::render('clients/create');
  }
  public function store() {
    Client::save($_POST);
    header('Location: /clients');
  }
  public function edit($id) {
    $client = Client::find($id);
    View::render('clients/edit', ['client'=>$client]);
  }
  public function update($id) {
    Client::update($id, $_POST);
    header('Location: /clients');
  }
  public function delete($id) {
    Client::delete($id);
    header('Location: /clients');
  }
}
