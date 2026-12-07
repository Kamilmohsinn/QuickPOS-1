<?php foreach (asset_files('assets/js', 'js') as $js): ?>
<script src="<?= e($js) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
