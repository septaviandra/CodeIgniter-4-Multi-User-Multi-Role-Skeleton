<div class="row justify-content-center">
    <div class="col-md-6">
        <h3>Login</h3>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <form method="post" action="/auth/attempt">
            <div class="mb-3">
                <label>Username</label>
                <input class="form-control" name="username">
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" class="form-control" name="password">
            </div>
            <button class="btn btn-primary">Login</button>
        </form>
    </div>
</div>