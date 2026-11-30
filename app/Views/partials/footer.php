</main>

        <footer class="footer">
            <p>
                <strong>SikasLia</strong> &mdash; Sistem Informasi Kasir Berbasis Web untuk UMKM Makanan Ringan.
                Dibangun dengan Framework CodeIgniter 4 dan metode Rapid Application Development (RAD).
            </p>
        </footer>
    </div>
</div>

<script src="<?= base_url('assets/js/sikaslia.js') ?>?v=<?= time() ?>"></script>
<?php if (! empty($scriptFooter)) : ?>
    <?= $scriptFooter ?>
<?php endif; ?>
</body>
</html>