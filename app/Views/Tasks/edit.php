<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <?php echo date('Y-m-d H:i:s'); ?> 
<?= $this->endSection() ?>
<?= $this->section('content2') ?>
    <h2>Modifier une tâche</h2>

<form action="<?= base_url('/tasks/update/'.$task['id']) ?>" method="post">
    <label>Titre :</label><br>
    <input type="text" name="title" value="<?= $task['title'] ?>"><br>

    <label>Description :</label><br>
    <textarea name="description"><?= $task['description'] ?></textarea><br>

    <label>Date finale :</label><br>
    <input type="date" name="date_final" value="<?= $task['date_final'] ?>"><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<?= $this->endSection() ?>
