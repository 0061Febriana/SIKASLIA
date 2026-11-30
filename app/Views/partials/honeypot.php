<?php
/**
 * Kolom honeypot (perlindungan bot) - wajib menyertai setiap form POST
 * karena filter 'honeypot' diaktifkan secara global.
 */
?>
<div style="display:none">
    <label>Fill This Field</label>
    <input type="text" name="honeypot" value="">
</div>