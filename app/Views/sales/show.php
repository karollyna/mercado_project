<?php require __DIR__.'/../layout/header.php'; ?>
<h2>Venda #<?= $sale['id'] ?></h2>
<p>Cliente: <?= htmlspecialchars($sale['client_id']) ?> | Data: <?= htmlspecialchars($sale['date']) ?></p>
<table>
<tr><th>Produto</th><th>Qtd</th><th>Subtotal</th></tr>
<?php foreach($items as $it): ?>
  <tr>
    <td><?=htmlspecialchars($it['product_name'])?></td>
    <td><?=htmlspecialchars($it['quantity'])?></td>
    <td><?=number_format($it['subtotal'],2,',','.')?></td>
  </tr>
<?php endforeach; ?>
</table>
<p>Total: <?=number_format($sale['total'],2,',','.')?></p>
<?php require __DIR__.'/../layout/footer.php'; ?>