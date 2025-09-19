<?php require __DIR__.'/../layout/header.php'; ?>
<h2>Novo Cliente</h2>
<form method="post" action="/clients/store">
  <label>Nome: <input name="name" required></label><br>
  <label>Email: <input name="email" type="email"></label><br>
  <label>Tipo:
    <select name="type">
      <option value="regular">regular</option>
      <option value="vip">vip</option>
    </select>
  </label><br>
  <button>Salvar</button>
</form>
<?php require __DIR__.'/../layout/footer.php'; ?>