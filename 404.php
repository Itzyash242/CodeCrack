<?php
include_once 'dbconfig.php';
http_response_code(404);
$page_title = 'Page not found';
include 'header.php';
?>
<section class="section">
  <div class="wrap err-page">
    <div class="big">404</div>
    <h1>Page not found</h1>
    <p class="lead" style="margin:0 auto 24px">The page you are looking for does not exist or has been moved.</p>
    <a class="btn" href="index.php">Back to home</a>
    <a class="btn btn-ghost" href="courses.php">Browse courses</a>
  </div>
</section>
<?php include 'footer.php'; ?>
