<?php require __DIR__.'/../layout/header.php'; ?>
<h2>Vendas</h2>
<table>
<tr><th>Id</th><th>Cliente</th><th>Data</th><th>Total</th><th>Ações</th></tr>
<?php foreach($sales as $s): ?>
  <tr>
    <td><?=htmlspecialchars($s['id'])?></td>
    <td><?=htmlspecialchars($s['client_name'])?></td>
    <td><?=htmlspecialchars($s['date'])?></td>
    <td><?=number_format($s['total'],2,',','.')?></td>
    <td><a href="/sales/<?= $s['id'] ?>">ver</a></td>
  </tr>
<?php endforeach; ?>
</table>
<?php require __DIR__.'/../layout/footer.php'; ?>