<?php  

require_once 'Database.php';
require_once 'User.php';
/**
 * Class for handling Category-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Category extends Database {
    /**
     * Creates a new category record.
     * @param string $category_name The category name.
     */
    public function createCategory($category_name) {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->executeNonQuery($sql, [$category_name]);
    }

    public function getAllCategories() {
        $sql = "SELECT * FROM categories ORDER BY created_at ASC";
        return $this->executeQuery($sql, []);
    }

    public function getCategoriesAndArticleCount() {
        $sql = "SELECT categories.category_id, categories.category_name,
                COUNT(articles.article_id) AS article_count
                FROM categories
                LEFT JOIN articles ON articles.category_id = categories.category_id
                GROUP BY categories.category_id, categories.category_name
                ORDER BY categories.created_at ASC";
        return $this->executeQuery($sql, []);
    }
}
?>