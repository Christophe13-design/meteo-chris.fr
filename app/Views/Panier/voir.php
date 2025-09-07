<?= $this->extend('layouts/layout') ?>

<?= $this->section('customtitle') ?>Mon panier<?= $this->endSection() ?>

<?= $this->section('custommain') ?>
<main style="max-width: 800px; margin: auto; padding: 20px;">

    <h1>Mon panier</h1>

        <table style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <thead style="background-color: #f8f9fa;">
                <tr>
                    <th style="padding: 10px;">Nom</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($panier as $item): ?>
                    <tr>
                        <td style="padding: 10px;"><?= esc($item['nom']) ?></td>
                        <td><?= number_format($item['prix'], 2) ?> €</td>
                        <td><?= $item['quantite'] ?></td>
                        <td><?= number_format($item['prix'] * $item['quantite'], 2) ?> €</td>
                        <td><a href="<?= base_url('/panier/supprimer/' . $item['id']) ?>" style="color: red;">❌</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3 style="margin-top: 20px;">Total : <?= number_format($total, 2) ?> €</h3>

        <form action="<?= base_url('/panier/valider') ?>" method="post">
            <button type="submit" style="margin-top: 15px; padding: 10px 25px; background-color: #007bff; border: none; color: white; border-radius: 5px; cursor: pointer;">
                  Valider ma commande
            </button>
        </form>

</main>
<?= $this->endSection() ?>
