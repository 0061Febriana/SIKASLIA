<?php
/**
 * Pesan notifikasi (flash message)
 * Menampilkan pesan sukses / error dari controller.
 */
if ($message = session()->getFlashdata('success')) : ?>
    <div class="alert alert-success" role="alert">
        <span class="alert-icon">&#10003;</span>
        <span><?= esc($message) ?></span>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<?php if ($message = session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger" role="alert">
        <span class="alert-icon">&#33;</span>
        <span><?= esc($message) ?></span>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>

<?php if ($message = session()->getFlashdata('warning')) : ?>
    <div class="alert alert-warning" role="alert">
        <span class="alert-icon">&#9888;</span>
        <span><?= esc($message) ?></span>
        <button type="button" class="alert-close" data-dismiss>&times;</button>
    </div>
<?php endif; ?>