

<?php $__env->startSection('content'); ?>

<h1 class="mb-4">Form Mahasiswa</h1>

<?php if($errors->any()): ?>

    <div class="alert alert-danger">

        <ul>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

    </div>

<?php endif; ?>
<form action="/simpan" method="POST">
    <?php echo csrf_field(); ?>

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control">
    </div>

    <div class="mb-3">
        <label>Jurusan</label>
        <input type="text" name="jurusan" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">
        Kirim
    </button>
</form>

<hr>

<h2>Data Mahasiswa</h2>

<form action="/" method="GET" class="mb-3">

    <input type="text"
           name="search"
           class="form-control"
           placeholder="Cari nama mahasiswa">

</form>

<table class="table table-bordered table-striped mt-4">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    <?php $__currentLoopData = $mahasiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($loop->iteration); ?></td>
        <td><?php echo e($data->nama); ?></td>
        <td><?php echo e($data->jurusan); ?></td>

        <td>
            <a href="/edit/<?php echo e($data->id); ?>"
               class="btn btn-warning btn-sm">
               Edit
            </a>

            <form action="/delete/<?php echo e($data->id); ?>"
                  method="POST"
                  style="display:inline;">

                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <button type="submit"
                        class="btn btn-danger btn-sm">
                        Delete
                </button>
            </form>
        </td>

    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</table>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\firstweb\firstweb\resources\views/home.blade.php ENDPATH**/ ?>