<?php require __DIR__.'/../layout/header.php'; ?>
<h2>Produtos <a href="/products/create">[+ novo]</a></h2>
<table>
<tr><th>Id</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr>
<?php foreach($products as $p): ?>
  <tr>
    <td><?=htmlspecialchars($p['id'])?></td>
    <td><?=htmlspecialchars($p['name'])?></td>
    <td><?=htmlspecialchars($p['category'])?></td>
    <td><?=number_format($p['price'],2,',','.')?></td>
    <td><?=htmlspecialchars($p['stock'])?></td>
    <td>
      <a href="/products/<?= $p['id'] ?>/edit">editar</a> |
      <a href="/products/<?= $p['id'] ?>/delete" onclick="return confirm('Excluir?')">excluir</a>
    </td>
  </tr>
<?php endforeach; ?>
</table>
<?php require __DIR__.'/../layout/footer.php'; ?>