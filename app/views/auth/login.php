<section class="auth-card">
    <p class="eyebrow">WELCOME BACK</p><h1>Sign in</h1>
    <form method="post" action="index.php?page=login" class="stack-form">
        <?= csrf_field() ?><input type="hidden" name="action" value="login">
        <label>Email<input type="email" name="email" maxlength="190" required autocomplete="email"></label>
        <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
        <button class="button" type="submit">Sign in</button>
    </form>
    <p>New to Shekna? <a href="index.php?page=register">Create an account</a></p>
</section>
