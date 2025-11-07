<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <h2>Ajouter une nouvelle tache</h2>
    <?php echo date('Y-m-d H:i:s'); ?> 
<?= $this->endSection() ?>
<?= $this->section('content2') ?>
    <form action="<?=base_url('task/store')?>" method="post" >
        <label for="">nom</label><br>
        <input type="text" name="title">
        <label for="">desription</label><br>
        <input type="text" name="description" >
        <label for="">deadline</label><br>
        <input type="date" name="date_final" >
    </form>
<?= $this->endSection() ?>
