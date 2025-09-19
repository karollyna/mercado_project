<?php
namespace App\Core;

class View {
  public static function render($template, $params = []) {
    extract($params);
    $path = __DIR__ . '/../Views/' . $template . '.php';
    if (!file_exists($path)) {
      throw new \Exception('View não encontrada: ' . $path);
    }
    require $path;
  }
}
