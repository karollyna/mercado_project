<?php require __DIR__.'/../layout/header.php'; ?>
<h2>Registrar Venda</h2>
<form method="post" action="/sales/store">
  <label>Cliente:
    <select name="client_id" required>
      <option value="">-- selecione --</option>
      <?php foreach($clients as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label><br><br>

  <h3>Produtos</h3>
  <div id="items">
    <div class="item">
      <select name="product_id[]">
        <option value="">-- produto --</option>
        <?php foreach($products as $p): ?>
          <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (estoque: <?= $p['stock'] ?>) - <?= number_format($p['price'],2,',','.') ?></option>
        <?php endforeach; ?>
      </select>
      Qtd: <input name="quantity[]" type="number" value="1" min="1">
    </div>
  </div>
  <p><a href="#" onclick="addItem();return false;">+ adicionar produto</a></p>
  <button>Registrar Venda</button>
</form>

<script>
function addItem(){
  const div = document.createElement('div');
  div.className='item';
  div.innerHTML = document.querySelector('.item').innerHTML;
  document.getElementById('items').appendChild(div);
}
</script>

<?php require __DIR__.'/../layout/footer.php'; ?>