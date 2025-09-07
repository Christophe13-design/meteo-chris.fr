<?= $this->extend('layouts/layout') ?>

<?= $this->section('customtitle') ?>
    Ajouter un outil
<?= $this->endSection() ?>

<?= $this->section('custommain') ?>

    <main style="max-width: 700px; margin: auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">

        <h1 style="margin-bottom: 25px;">➕ Ajouter un outil météo</h1>

            <form action="<?= base_url('/meteo/ajouterOutil') ?>" method="post" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">
                <input type="text" name="nom" placeholder="Nom de l'outil" value="<?= old('nom') ?>" style="padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
                <?php if (session('errors')['nom'] ?? false): ?>
                    <p style="color:red"><?= session('errors')['nom'] ?></p>
                <?php endif; ?>

                <textarea name="description" placeholder="Description" rows="3" style="padding: 10px; border-radius: 5px; border: 1px solid #ccc;"><?= old('description') ?></textarea>
                <?php if (session('errors')['description'] ?? false): ?>
                    <p style="color:red"><?= session('errors')['description'] ?></p>
                <?php endif; ?>

                <input type="number" step="0.01" name="prix" placeholder="Prix (€)" value="<?= old('prix') ?>" style="padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
                <input type="number" name="stock" placeholder="Stock" value="<?= old('stock') ?>" style="padding: 10px; border-radius: 5px; border: 1px solid #ccc;">

                <input type="file" name="image">
                <?php if (session('errors')['image'] ?? false): ?>
                    <p style="color:red"><?= session('errors')['image'] ?></p>
                <?php endif; ?>

                <button type="submit" style="background-color:rgb(13, 112, 233); color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                     Ajouter l'outil
                </button>
            </form>

    </main>

<?= $this->endSection() ?>
