<?= $this->extend('layouts/layout') ?>

<?= $this->section('customtitle') ?>
    Outils Météorologiques
<?= $this->endSection() ?>
   
<?= $this->section('custommain') ?>

            <style>
                .outil-container {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 20px;
                    margin-top: 30px;
                }

                .outil-card {
                    border: 1px solid #eee;
                    border-radius: 10px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                    padding: 15px;
                    width: 220px;
                    text-align: center;
                    background-color: white;
                    transition: 0.3s;
                }

                .outil-card img {
                    width: 100%;
                    height: 150px;
                    object-fit: cover;
                    border-radius: 8px;
                }

                .outil-card h3 {
                    font-size: 1.1em;
                    margin: 10px 0 5px;
                    color: #2c3e50;
                }

                .outil-card p {
                    font-size: 0.9em;
                    color: #555;
                }

                .outil-card .prix {
                    font-weight: bold;
                    color: rgb(13, 112, 233);
                    margin-top: 5px;
                }

                .outil-card form {
                    margin-top: 10px;
                }

                .outil-card button {
                    background-color: rgb(13, 112, 233);
                    color: white;
                    border: none;
                    padding: 10px 15px;
                    border-radius: 5px;
                    cursor: pointer;
                    transition: 0.2s;
                }

                .outil-card button:hover {
                    background-color: rgb(13, 112, 233);
                }
            </style>

        <main style="max-width: 1000px; margin: auto; padding: 30px; background: #f9f9f9; border-radius: 10px;">

            <h1 style="text-align: center;">Outils Météorologiques</h1>

               


            <!-- Zone de cartes produits -->
            <div class="outil-container">
                <?php foreach ($outils as $outil): ?>
                    <div class="outil-card">
                        <?php if (!empty($outil['image'])): ?>
                            <img src="<?= base_url('/uploads/' . esc($outil['image'])) ?>" alt="<?= esc($outil['nom']) ?>">
                        <?php endif; ?>

                        <h3><?= esc($outil['nom']) ?></h3>
                        <p><?= esc($outil['description']) ?></p>
                        <p class="prix"><?= esc($outil['prix']) ?> €</p>

                        <form action="<?= base_url('/panier/ajouter/' . $outil['id']) ?>" method="post">
                            <button type="submit"> Ajouter au panier</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

        </main>

<?= $this->endSection() ?>
