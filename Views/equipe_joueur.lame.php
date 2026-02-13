<section>
  <h2>Liste des joueurs avec leur équipe</h2>
  <table>
    <thead><tr><th>Équipe</th><th>Blason</th><th>Joueur</th><th>Poste</th><th>Photo</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['equipe']) ?></td>
          <td><?php if ($r['blason']): ?><img src="<?= $r['blason'] ?>" class="thumb" alt="blason"><?php endif; ?></td>
          <td><?= htmlspecialchars($r['prenom'] . ' ' . $r['nom']) ?></td>
          <td><?= htmlspecialchars($r['poste']) ?></td>
          <td><?php if ($r['photo']): ?><img src="<?= $r['photo'] ?>" class="thumb" alt="photo"><?php endif; ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>