<?php if (!empty($sidebar)): ?>
</main>
</div>
<?php endif; ?>
<script>window.CSRF_TOKEN = "<?= h(generate_csrf_token()) ?>";</script>
<script src="assets/js/ajax.js"></script>
</body>
</html>
