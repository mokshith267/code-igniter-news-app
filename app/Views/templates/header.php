<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <p class="top-links">
        <a href="<?= site_url('news') ?>">News</a> |
        <?php if (session()->get('user')): ?>
            <a href="<?= site_url('news/new') ?>">Create News</a> |
            <a href="<?= site_url('logout') ?>">Logout (<?= esc((string) session()->get('user')) ?>)</a>
        <?php else: ?>
            <a href="<?= site_url('login') ?>">Login</a> |
            <a href="<?= site_url('register') ?>">Create Account</a>
        <?php endif; ?>
    </p>

    <h1><?= esc($title) ?></h1>

    <?php if (session()->getFlashdata('message')): ?>
        <p class="msg-ok"><?= esc((string) session()->getFlashdata('message')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p class="msg-err"><?= esc((string) session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <?php $errors = session()->getFlashdata('errors'); ?>
    <?php if (is_array($errors) && $errors !== []): ?>
        <div class="msg-err">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= esc((string) $error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
