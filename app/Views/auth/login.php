<h2>Login</h2>

<p>Demo account: <code>admin</code> / <code>admin123</code> (or <a href="<?= site_url('register') ?>">Create Account</a>)</p>

<form action="<?= site_url('login') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label for="username">Username</label><br>
        <input type="text" id="username" name="username" value="<?= esc((string) old('username', '')) ?>" required>
    </p>

    <p>
        <label for="password">Password</label><br>
        <input type="password" id="password" name="password" required>
    </p>

    <p>
        <input type="submit" value="Login">
    </p>
</form>
