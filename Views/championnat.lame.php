<section>
  <h2>Championnats</h2>

  <?php if (!empty($errors)): ?>
    <div class="alert">
      <?php foreach ($errors as $e): ?>
        <p><?= $e ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" action="?route=championnats&action=store">
    <fieldset>
      <legend>Ajouter</legend>
      <label>Nom <input type="text" name="nom" required></label><br/>
      <label>Pays <input name="pays" type="text" required></label><br/>
      <label>Blason</label>
<label class="file-upload btn">
  <input type="file" name="blason" accept="image/*">
  <span>Choisir un blason</span>
</label><br/><br/>
      <button class="file-upload btn">Créer</button>
    </fieldset>
  </form>

  <table>
    <thead>
      <tr>
        <th>ID</th><th>Nom</th><th>Pays</th><th>Blason</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($championnats as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><?= htmlspecialchars($c['nom']) ?></td>
          <td><?= htmlspecialchars($c['pays']) ?></td>
          <td>
            <?php if ($c['blason']): ?>
              <img src="<?= $c['blason'] ?>" alt="blason" class="thumb">
            <?php endif; ?>
          </td>
          <td>
            <details>
              <summary>Éditer</summary>
              <form method="post" enctype="multipart/form-data" action="?route=championnats&action=update">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <label>Nom <input name="nom" value="<?= htmlspecialchars($c['nom']) ?>" required></label>
                <label>Pays <input name="pays" value="<?= htmlspecialchars($c['pays']) ?>" required></label>
                <?php if ($c['blason']): ?>
                  <input type="hidden" name="blason_exist" value="<?= $c['blason'] ?>">
                <?php endif; ?>
                <label>Nouveau blason <input type="file" name="blason" accept="image/*"></label>
                <button>Mettre à jour</button>
              </form>
              <form method="post" action="?route=championnats&action=delete" onsubmit="return confirm('Supprimer ?')">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <button class="danger">Supprimer</button>
              </form>
            </details>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>