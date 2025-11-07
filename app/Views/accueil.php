<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <h2>Bienvenue sur la page d’accueil</h2>
    <p>Ceci est le contenu de la page d’accueil.</p>
    <h3>LISTE DES TACHES</h3>
        <table>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Date Final</th>
                <th>date de creation</th>
                <th>derniere modification</th>
            </tr>
            <?php foreach ($tasks as $task): ?>
            <tr>
                <td><?= esc($task['title']) ?></td>
                <td><?= esc($task['description']) ?></td>
                <td><?= esc($task['date_final']) ?></td>
                <td><?= esc($task['created_at']) ?></td>
                <td><?= esc($task['updated_at']) ?></td>
            </tr>
            <?php endforeach; ?>

        </table>
<?= $this->endSection() ?>
<?= $this->section('content2') ?>
    <?php echo date('Y-m-d H:i:s'); ?>  
<?= $this->endSection() ?>
