<!DOCTYPE html>
<html>
<head>
    <title>Website Saya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container-fluid">

    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-2 bg-dark text-white min-vh-100 p-3">

            <h3 class="mb-4">MyApp</h3>

            <ul class="nav flex-column">

                <li class="nav-item mb-2">
                    <a href="/"
                       class="nav-link text-white bg-secondary rounded">
                       Dashboard
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="/mahasiswa"
                       class="nav-link text-white bg-secondary rounded">
                       Mahasiswa
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="/about"
                       class="nav-link text-white bg-secondary rounded">
                       About
                    </a>
                </li>

            </ul>

        </div>

        <!-- CONTENT -->
        <div class="col-10 p-4">

            <?php echo $__env->yieldContent('content'); ?>

        </div>

    </div>

</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\firstweb\firstweb\resources\views/layout/master.blade.php ENDPATH**/ ?>