<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Protal Berita Codeigniter</title>

	<link rel="stylesheet" href="<?= base_url('css/template/bootstrap.min.css') ?>" />
</head>

<body>

    <?= $this->include('layout/page/navbar') ?>
    <?= $this->include('layout/page/header') ?>
    
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <?= $this->renderSection('content') ?>
            </div>
            <div class="col-md-4">
                <?= $this->include('layout/page/sidebar') ?>
            </div>
        </div>
    </div>

    <?= $this->include('layout/page/footer') ?>

	<script src="<?= base_url('js/template/jquery.min.js') ?>"></script>
	<script src="<?= base_url('js/template/bootstrap.bundle.min.js') ?>"></script>

</body>

</html>