<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  


$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nerko+One&family=Playfair+Display&display=swap" rel="stylesheet">

    <style>
      body { 
        font-family: "Garamond";
      }
    </style>
    <title>Articles Submitted</title>
</head>
<body style="background-color: #CADCAE;">
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid my-4">
    <div class="row justify-content-center">
      <div class="col-md-8 p-3 mb-2" style="background-color: #ffffffff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);">
         <h3 style="font-family: Nerko One; text-align: center;">Double click to Edit your Article, <span class="text-success"><?= htmlspecialchars($username) ?></span>.</h3>
      </div>
      
      <div class="col-md-10">
        <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
        <?php if (empty($articles)): ?>
          <div class="alert alert-warning text-center mt-5">
            <strong>No articles to show as of now.</strong>
          </div>
        <?php else: ?>
          <?php foreach ($articles as $article) { ?>

          <div class="card mt-4 shadow articleCard">
            <div class="card-body">

              <!-- displays the article details -->
              <h1 class="text-center" style="font-family: Anton, sans-serif;"><?= htmlspecialchars($article['title']) ?></h1>

              <small class="d-block text-center my-2 p-2 border-top border-bottom">
                <strong class="text-success"><?= htmlspecialchars($article['username']) ?></strong> |
                <?= $article['created_at'] ?> |
                <?= htmlspecialchars($article['category_name'] ?? 'Uncategorized') ?> Article
              </small>

              <div class="text-center">
                <?php if ($article['is_active'] == 0) { ?>
                  <b><p class="text-danger">Status: PENDING</p></b>
                <?php } ?>
                <?php if ($article['is_active'] == 1) { ?>
                  <b><p class="text-success">Status: ACTIVE</p></b>
                <?php } ?>
              </div>
              
              <?php if (!empty($article['image_url'])): ?>
                <img src="../<?= htmlspecialchars($article['image_url']) ?>" alt="Article Header" class="img-fluid mb-3" style="width: 100%; height: 350px; object-fit: cover;" />
              <?php endif; ?>

              <p class="text-justify" style="font-size: 15px; font-family: Georgia;">
                <?= nl2br(htmlspecialchars($article['content'])) ?>
              </p>


              <form class="deleteArticleForm">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <input type="submit" class="btn btn-danger float-right mb-2 deleteArticleBtn" value="Delete">
              </form>
              <div class="updateArticleForm d-none">
                <h4>Edit the Article</h4>
                <form action="core/handleForms.php" method="POST">
                    <div style="flex: 1;">
                        <label for="category_id" style="display: block; margin-bottom: 5px;">Category:</label>
                        <select name="category_id" id="category_id" style="height: 48px; width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px;" required>
                            <option value="">Select a category</option>
                            <?php 
                                $categories = $categoryObj->getAllCategories(); 
                                foreach ($categories as $category) {
                                    $selected = ($category['category_id'] == $article['category_id']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($category['category_id']) . "' $selected>" . htmlspecialchars($category['category_name']) . "</option>";
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group mt-3">
                        <label for="title" style="display: block; margin-bottom: 5px;">Title:</label>
                        <input type="text" name="title" class="form-control" id="editTitle_<?= $article['article_id'] ?>" value="<?= htmlspecialchars($article['title']) ?>" required />
                    </div>

                    <div class="form-group">
                        <label for="description" style="display: block; margin-bottom: 5px;">Content:</label>
                        <textarea name="description" class="form-control" rows="8" id="editDescription_<?= $article['article_id'] ?>" required><?= htmlspecialchars($article['content']) ?></textarea>
                    </div>
                    <input type="hidden" name="article_id" value="<?= $article['article_id'] ?>" />
                    <div class="d-flex justify-content-end">
                        <input type="submit" class="btn btn-primary float-right mt-4" name="editArticleBtn">
                    </div>
                </form>
                
              </div>
            </div>
          </div>  
          <?php } ?> 
        <?php endif; ?>
      </div>
    </div>
  </div>
  <script>
    $('.articleCard').on('dblclick', function (event) {
      var updateArticleForm = $(this).find('.updateArticleForm');
      updateArticleForm.toggleClass('d-none');
    });

    $('.deleteArticleForm').on('submit', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).find('.article_id').val(),
        deleteArticleBtn: 1
      }
      if (confirm("Are you sure you want to delete this article?")) {
        $.ajax({
          type:"POST",
          url: "core/handleForms.php",
          data:formData,
          success: function (data) {
            if (data) {
              location.reload();
            }
            else{
              alert("Deletion failed");
            }
          }
        })
      }
    })
  </script>
</body>
</html>