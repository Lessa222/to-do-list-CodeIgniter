<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <h2>Ajouter une nouvelle tache</h2>
    <?php echo date('Y-m-d H:i:s'); ?> 
<?= $this->endSection() ?>
<?= $this->section('content2') ?>
    <form action="<?=base_url('task/store')?>" method="post" >
        <br><label for="">nom</label>
        <input type="text" name="title">
        <br><label for="">desription</label>
        <input type="text" name="description" >
        <br><label for="">deadline</label>
        <input type="date" name="date_final" >
        <br><input type="submit" value="Enregistrer">
    </form>
<?= $this->endSection() ?>
