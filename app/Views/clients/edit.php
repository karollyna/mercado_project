<?php require __DIR__.'/../layout/header.php'; ?>
<h2>Editar Cliente</h2>
<form method="post" action="/clients/<?= $client['id'] ?>/update">
  <label>Nome: <input name="name" value="<?=htmlspecialchars($client['name'])?>" required></label><br>
  <label>Email: <input name="email" value="<?=htmlspecialchars($client['email'])?>" type="email"></label><br>
  <label>Tipo:
    <select name="type">
      <option value="regular" <?= $client['type']=='regular' ? 'selected' : '' ?>>regular</option>
      <option value="vip" <?= $client['type']=='vip' ? 'selected' : '' ?>>vip</option>
    </select>
  </label><br>
  <button>Atualizar</button>
</form>
<?php require __DIR__.'/../layout/footer.php'; ?>