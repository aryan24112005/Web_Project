<?= $this->extend('frontend/layouts/defaultlayout') ?>
<?= $this->section('content') ?>


<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Login Portal</h1>
                        <p class="mb-0">
                            Welcome to <strong>CNPS Public School</strong>. Login securely as
                            Student, Teacher or Administrator.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="<?= base_url('home') ?>">Home</a></li>
                    <li class="current">Login</li>
                </ol>
            </div>
        </nav>
    </div>
    <!-- End Page Title -->


    <!-- Login Section -->
    <section class="section">

        <div class="container" data-aos="fade-up">

            <div class="row justify-content-center align-items-center">

                <!-- Left Side -->
                <div class="col-lg-6 mb-5 mb-lg-0">

                    <img src="<?= base_url('assets/img/about-2.jpg') ?>" class="img-fluid rounded shadow" alt="Login">

                    <div class="mt-4">

                        <h2 class="fw-bold">
                            Welcome Back
                        </h2>

                        <p class="text-muted">
                            Access your school portal using your authorized credentials.
                            Students, Teachers and Administrators can securely login from here.
                        </p>

                    </div>

                </div>

                <!-- Right Side -->
                <div class="col-lg-5">

                    <div class="card border-0 shadow-lg rounded-4">

                        <div class="card-body p-5">

                            <?php if (session()->getFlashdata('success')) : ?>

                                <div class="alert alert-success alert-dismissible fade show">

                                    <?= session()->getFlashdata('success'); ?>

                                    <button class="btn-close" data-bs-dismiss="alert"></button>

                                </div>

                            <?php endif; ?>

                            <?php if (session()->getFlashdata('error')) : ?>

                                <div class="alert alert-danger alert-dismissible fade show">

                                    <?= session()->getFlashdata('error'); ?>

                                    <button class="btn-close" data-bs-dismiss="alert"></button>

                                </div>

                            <?php endif; ?>

                            <h3 class="text-center mb-4">
                                Login Portal
                            </h3>

                            <!-- Login Role -->

                            <label class="form-label fw-semibold">
                                Login As
                            </label>

                            <div class="row mb-4">

                                <div class="col-4">
                                    <input class="btn-check"
                                        type="radio"
                                        name="role"
                                        id="student"
                                        checked>

                                    <label class="btn btn-outline-success w-100"
                                        for="student">
                                        Student
                                    </label>
                                </div>

                                <div class="col-4">

                                    <input class="btn-check"
                                        type="radio"
                                        name="role"
                                        id="teacher">

                                    <label class="btn btn-outline-success w-100"
                                        for="teacher">
                                        Teacher
                                    </label>

                                </div>

                                <div class="col-4">

                                    <input class="btn-check"
                                        type="radio"
                                        name="role"
                                        id="admin">

                                    <label class="btn btn-outline-success w-100"
                                        for="admin">
                                        Admin
                                    </label>

                                </div>

                            </div>

                            <!-- Login Form -->

                            <form action="<?= base_url('login/auth') ?>" method="post">

                                <?= csrf_field(); ?>

                                <!-- Login ID -->

                                <div class="mb-3">

                                    <label class="form-label">
                                        Login ID / Email
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-text">
                                            <i class="bi bi-person-circle"></i>
                                        </span>

                                        <input type="text"
                                            name="username"
                                            class="form-control"
                                            placeholder="Enter Login ID or Email"
                                            required>

                                    </div>

                                </div>

                                <!-- Password -->

                                <div class="mb-3">

                                    <label class="form-label">
                                        Password
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-text">
                                            <i class="bi bi-lock-fill"></i>
                                        </span>

                                        <input type="password"
                                            name="password"
                                            id="password"
                                            class="form-control"
                                            placeholder="Enter Password"
                                            required>

                                        <button class="btn btn-outline-secondary"
                                            type="button"
                                            onclick="togglePassword()">

                                            <i class="bi bi-eye" id="eyeIcon"></i>

                                        </button>

                                    </div>

                                </div>

                                <!-- Remember -->

                                <div class="d-flex justify-content-between align-items-center mb-4">

                                    <div class="form-check">

                                        <input class="form-check-input"
                                            type="checkbox"
                                            id="remember">

                                        <label class="form-check-label"
                                            for="remember">

                                            Remember Me

                                        </label>

                                    </div>

                                    <a href="<?= base_url('forgot-password') ?>"
                                        class="text-success text-decoration-none">

                                        Forgot Password?

                                    </a>

                                </div>

                                <!-- Login Button -->

                                <div class="d-grid">

                                    <button class="btn btn-success btn-lg">

                                        <i class="bi bi-box-arrow-in-right"></i>

                                        Login

                                    </button>

                                </div>

                            </form>

                            <hr class="my-4">

                            <div class="text-center">

                                <p class="mb-2">

                                    Don't have an account?

                                </p>

                                <a href="<?= base_url('student-register') ?>"
                                    class="btn btn-outline-success me-2">

                                    Student Register

                                </a>

                                <a href="<?= base_url('teacher-register') ?>"
                                    class="btn btn-success">

                                    Teacher Register

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

    </section>

</main>

<script>
    function togglePassword() {

        let password = document.getElementById("password");

        let eye = document.getElementById("eyeIcon");

        if (password.type === "password") {

            password.type = "text";

            eye.classList.remove("bi-eye");

            eye.classList.add("bi-eye-slash");

        } else {

            password.type = "password";

            eye.classList.remove("bi-eye-slash");

            eye.classList.add("bi-eye");

        }

    }
</script>

<?= $this->endSection() ?>