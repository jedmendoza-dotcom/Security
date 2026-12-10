<?php
require __DIR__ . '/php/bootstrap.php';
http_response_code(404);
page_start('Page Not Found', '', 'bg-login');
?>
<div class="card"><h1>Page Not Found</h1><p>The page you asked for does not exist.</p><a class="btn" href="index.php">Go Home</a></div>
<?php page_end(); ?>
