<?= $this->extend('layouts/layout') ?>

<?= $this->section('customtitle') ?>
    Modifier outil
<?= $this->endSection() ?>

<?= $this->section('custommain') ?>

<main style="max-width: 800px; margin: auto; padding: 20px;">

    <h1>Modifier l'outil météo</h1>

    <form action="<?= base_url('/meteo/modifierOutil/' . $outil['id']) ?>" method="post" enctype="multipart/form-data">
        <input type="text" name="nom" value="<?= esc($outil['nom']) ?>" placeholder="Nom" style="width:100%; margin-bottom:10px;">
        <textarea name="description" rows="4" style="width:100%; margin-bottom:10px;"><?= esc($outil['description']) ?></textarea>
        <input type="number" step="0.01" name="prix" value="<?= esc($outil['prix']) ?>" placeholder="Prix (€)" style="width:100%; margin-bottom:10px;">
        <input type="number" name="stock" value="<?= esc($outil['stock']) ?>" placeholder="Stock" style="width:100%; margin-bottom:10px;">

        <p>Image actuelle :</p>
        <?php if (!empty($outil['image'])): ?>
            <img src="<?= base_url('/uploads/' . esc($outil['image'])) ?>" style="max-width:150px; margin-bottom:10px;"><br>
        <?php endif; ?>

        <label>Changer l'image (facultatif) :</label><br>
        <input type="file" name="image" style="margin-bottom:10px;"><br>

        <button type="submit">Enregistrer les modifications</button>
    </form>

</main>

<?= $this->endSection() ?>
