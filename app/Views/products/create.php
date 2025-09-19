<?php require __DIR__.'/../layout/header.php'; ?>
<h2>Novo Produto</h2>
<form method="post" action="/products/store">
  <label>Nome: <input name="name" required></label><br>
  <label>Categoria: <input name="category"></label><br>
  <label>Preço: <input name="price" required type="number" step="0.01"></label><br>
  <label>Estoque: <input name="stock" type="number" value="0"></label><br>
  <button>Salvar</button>
</form>
<?php require __DIR__.'/../layout/footer.php'; ?>