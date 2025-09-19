<?php require __DIR__.'/../layout/header.php'; ?>
<h2>Editar Produto</h2>
<form method="post" action="/products/<?= $product['id'] ?>/update">
  <label>Nome: <input name="name" value="<?=htmlspecialchars($product['name'])?>" required></label><br>
  <label>Categoria: <input name="category" value="<?=htmlspecialchars($product['category'])?>"></label><br>
  <label>Preço: <input name="price" value="<?=htmlspecialchars($product['price'])?>" required type="number" step="0.01"></label><br>
  <label>Estoque: <input name="stock" value="<?=htmlspecialchars($product['stock'])?>" type="number"></label><br>
  <button>Atualizar</button>
</form>
<?php require __DIR__.'/../layout/footer.php'; ?>