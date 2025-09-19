<?php require __DIR__.'/../layout/header.php'; ?>
<h2>Clientes <a href="/clients/create">[+ novo]</a></h2>
<table>
<tr><th>Id</th><th>Nome</th><th>Email</th><th>Tipo</th><th>Ações</th></tr>
<?php foreach($clients as $c): ?>
  <tr>
    <td><?=htmlspecialchars($c['id'])?></td>
    <td><?=htmlspecialchars($c['name'])?></td>
    <td><?=htmlspecialchars($c['email'])?></td>
    <td><?=htmlspecialchars($c['type'])?></td>
    <td>
      <a href="/clients/<?= $c['id'] ?>/edit">editar</a> |
      <a href="/clients/<?= $c['id'] ?>/delete" onclick="return confirm('Excluir?')">excluir</a>
    </td>
  </tr>
<?php endforeach; ?>
</table>
<?php require __DIR__.'/../layout/footer.php'; ?>