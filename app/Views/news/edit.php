<h2><?= esc($title) ?></h2>

<form action="<?= site_url('news/' . esc($news['slug'], 'url') . '/update') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label for="title">Title</label><br>
        <input type="text" id="title" name="title" value="<?= esc((string) old('title', $news['title'])) ?>" size="45" required>
    </p>

    <p>
        <label for="body">Text</label><br>
        <textarea id="body" name="body" cols="45" rows="4" required><?= esc((string) old('body', $news['body'])) ?></textarea>
    </p>

    <p>
        <input type="submit" name="submit" value="Save news item">
        <a href="<?= site_url('news/' . esc($news['slug'], 'url')) ?>">Cancel</a>
    </p>
</form>
