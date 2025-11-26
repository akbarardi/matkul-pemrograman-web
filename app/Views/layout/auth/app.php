<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>">
    <title><?= $title; ?></title>
	<link rel="stylesheet" href="<?= base_url('css/template/bootstrap.min.css') ?>" />
</head>

<body>

    <?= $this->renderSection('content') ?>

    <footer class="text-center mt-5">
        <p><em><small>© <?= date('Y'); ?> Akbar Ardiansyah. All Rights Reserved</small></em></p>
    </footer>

    <script src="<?= base_url('js/template/popper.min.js') ?>"></script>
    <script src="<?= base_url('js/template/jquery.min.js') ?>"></script>
	<script src="<?= base_url('js/template/bootstrap.bundle.min.js') ?>"></script>

</body>

</html>
