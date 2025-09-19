<?php require_once 'classloader.php'; ?>

<?php 

if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}  

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    
    <title>Category Management</title>

    <style>
        body { 
            font-family: "Garamond";
        }
    </style>
</head>
<body style="background-color: #FAF7F3;">
    <?php include 'includes/navbar.php'; ?>

    <div class="container-fluid my-4">
        <div class="row justify-content-center">
            <div class="col-md-5 p-3 mb-2" style="background-color: #ffffffff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);">
                <h3 style="font-family: Nerko One; text-align: center; color: #465C88;">Manage article categories here</h3>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8 p-4 mt-3 mb-2" style="background-color: #ffffffff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);">

                <?php  
                    if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                        if ($_SESSION['status'] == "200") {
                            echo "<h6 class='text-center' style='color: green; font-size: 18px;'>{$_SESSION['message']}</h6>";
                        } else {
                            echo "<h6 class='text-center' style='color: red; font-size: 18px;'>{$_SESSION['message']}</h6>"; 
                        }
                    }
                    unset($_SESSION['message']);
                    unset($_SESSION['status']);
                ?>

                <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                    <div class="form-row align-items-end">
            
                        <div class="col-md-9">
                            <label for="category">Category:</label>
                            <input type="text" class="form-control" name="category_name" id="title" placeholder="Input category name here" required>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-block" name="insertCategoryBtn">
                                Submit Category
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

       <div class="row justify-content-center mx-2">
            <div class="col-md-10 p-4 mt-3 mb-4" style="background-color: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);">
                <table class="table table-bordered table-striped table-hover w-100">
                    <thead>
                        <tr style="background-color: #465C88; color: #fff;">
                            <th class="px-4 py-2 text-center">Category Name</th>
                            <th class="px-4 py-2 text-center">Article Count</th>
                            <th class="px-4 py-2 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php 
                        $categories = $categoryObj->getCategoriesAndArticleCount();?>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td class="px-4 py-2"><?= htmlspecialchars($category['category_name']) ?></td>
                                    <td class="px-4 py-2"><?= isset($category['article_count']) ? (int)$category['article_count'] : 0 ?></td>
                                    <td class="px-4 py-2">
                                        <a href="category-management.php?editCategoryId=<?= $category['category_id'] ?>" class="text-primary">Edit</a> |
                                        <a href="category-management.php?deleteCategoryId=<?= $category['category_id'] ?>" class="text-danger" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">No categories available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>