<section class="auth-card">
    <p class="eyebrow">MAKE IT A CELEBRATION</p><h1>Create your account</h1>
    <form method="post" action="index.php?page=register" class="stack-form" data-validate>
        <?= csrf_field() ?><input type="hidden" name="action" value="register">
        <label>Full name<input name="full_name" maxlength="150" required></label>
        <label>Phone<input name="phone" maxlength="30" type="tel"></label>
        <label>Username<input name="username" minlength="3" maxlength="60" pattern="[\p{L}\p{N}_.-]+" required autocomplete="username"></label>
        <label>Email<input name="email" type="email" maxlength="190" required autocomplete="email"></label>
        <label>Password<input name="password" type="password" minlength="8" required autocomplete="new-password"></label>
        <button class="button" type="submit">Register</button>
    </form>
    <p>Already registered? <a href="index.php?page=login">Sign in</a></p>
</section>
