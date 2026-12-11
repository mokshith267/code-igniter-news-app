<p><?= nl2br(esc($news['body'])) ?></p>

<?php if (session()->get('user')): ?>
    <p>
        <a href="<?= site_url('news/' . esc($news['slug'], 'url') . '/edit') ?>">Edit</a> |
        <form
            action="<?= site_url('news/' . esc($news['slug'], 'url') . '/delete') ?>"
            method="post"
            style="display:inline;"
            onsubmit="return confirm('Delete this news item?');"
        >
            <?= csrf_field() ?>
            <button type="submit">Delete</button>
        </form>
    </p>
<?php endif; ?>

<p><a href="<?= site_url('news') ?>">Back to News archive</a></p>
