<h2><?= esc($title) ?></h2>

<form action="<?= site_url('news') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label for="title">Title</label><br>
        <input type="text" id="title" name="title" value="<?= set_value('title') ?>" size="45" required>
    </p>

    <p>
        <label for="body">Text</label><br>
        <textarea id="body" name="body" cols="45" rows="4" required><?= set_value('body') ?></textarea>
    </p>

    <p>
        <input type="submit" name="submit" value="Create news item">
        <a href="<?= site_url('news') ?>">Cancel</a>
    </p>
</form>
