<?php if (!defined('DB_NAME')) { http_response_code(403); exit('Direct access is not allowed.'); } ?>
</main>
<footer class="site-footer admin-footer">
    <div class="container"><p class="small">&copy; <?= date('Y') ?> <?= e(RESTAURANT_NAME) ?> · Admin panel</p></div>
</footer>
<script src="../assets/js/admin.js"></script>
</body>
</html>
