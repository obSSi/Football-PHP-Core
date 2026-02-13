<section>
  <h2>Équipes</h2>
  <?php if (!empty($errors)): ?>
    <div class="alert">
      <?php foreach ($errors as $e): ?><p><?= $e ?></p><?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" action="?route=equipes&action=store">
    <fieldset>
      <legend>Ajouter</legend>
      <label>Nom <input name="nom" type="text" required></label><br/>
      <label>Ville <input name="ville" type="text" required></label><br/>
      <label>Championnat
        <select name="id_championnat" required>
          <option value="">— choisir —</option>
          <?php foreach ($championnats as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
          <?php endforeach; ?>
        </select>
      </label><br/>
      <label>Nouveau blason</label>
        <label class="file-upload btn">
          <input type="file" name="blason" accept="image/*">
          <span>Changer de blason</span>
        </label><br/><br/>
      <button class="file-upload btn">Créer</button>
    </fieldset>
  </form>

  <table>
    <thead><tr><th>ID</th><th>Nom</th><th>Ville</th><th>Championnat</th><th>Blason</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($equipes as $e): ?>
      <tr>
        <td><?= $e['id'] ?></td>
        <td><?= htmlspecialchars($e['nom']) ?></td>
        <td><?= htmlspecialchars($e['ville']) ?></td>
        <td><?= htmlspecialchars($e['championnat']) ?></td>
        <td><?php if ($e['blason']): ?><img src="<?= $e['blason'] ?>" alt="blason" class="thumb"><?php endif; ?></td>
        <td>
          <details>
            <summary>Éditer</summary>
            <form method="post" enctype="multipart/form-data" action="?route=equipes&action=update">
              <input type="hidden" name="id" value="<?= $e['id'] ?>">
              <label>Nom <input name="nom" value="<?= htmlspecialchars($e['nom']) ?>" required></label>
              <label>Ville <input name="ville" value="<?= htmlspecialchars($e['ville']) ?>" required></label>
              <label>Championnat
                <select name="id_championnat" required>
                  <?php foreach ($championnats as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id']==$e['id_championnat']?'selected':'' ?>><?= htmlspecialchars($c['nom']) ?></option>
                  <?php endforeach; ?>
                </select>
              </label>
              <?php if ($e['blason']): ?><input type="hidden" name="blason_exist" value="<?= $e['blason'] ?>"><?php endif; ?>
              <label>Nouveau blason <input type="file" name="blason" accept="image/*"></label>
              <button>Mettre à jour</button>
            </form>
            <form method="post" action="?route=equipes&action=delete" onsubmit="return confirm('Supprimer ?')">
              <input type="hidden" name="id" value="<?= $e['id'] ?>">
              <button class="danger">Supprimer</button>
            </form>
          </details>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</section>