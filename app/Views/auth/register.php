<h2>Create Account</h2>

<form action="<?= site_url('register') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label for="username">Username</label><br>
        <input type="text" id="username" name="username" value="<?= esc((string) old('username', '')) ?>" required minlength="3" maxlength="50">
    </p>

    <p>
        <label for="password">Password</label><br>
        <input type="password" id="password" name="password" required minlength="4">
    </p>

    <p>
        <label for="password_confirm">Confirm Password</label><br>
        <input type="password" id="password_confirm" name="password_confirm" required minlength="4">
    </p>

    <p>
        <input type="submit" value="Create Account">
    </p>
</form>
