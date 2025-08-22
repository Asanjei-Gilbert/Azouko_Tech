<?php
/**
 * Product Model
 * Handles all product-related database operations
 */

class Product {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Create a new product
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO products (name, slug, description, short_description, category, subcategory, 
                                        price, sale_price, cost_price, sku, stock_quantity, min_stock_level, 
                                        weight, dimensions, featured, meta_title, meta_description, meta_keywords) 
                    VALUES (:name, :slug, :description, :short_description, :category, :subcategory, 
                           :price, :sale_price, :cost_price, :sku, :stock_quantity, :min_stock_level, 
                           :weight, :dimensions, :featured, :meta_title, :meta_description, :meta_keywords)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':slug', $data['slug']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':short_description', $data['short_description'] ?? null);
            $stmt->bindParam(':category', $data['category']);
            $stmt->bindParam(':subcategory', $data['subcategory'] ?? null);
            $stmt->bindParam(':price', $data['price']);
            $stmt->bindParam(':sale_price', $data['sale_price'] ?? null);
            $stmt->bindParam(':cost_price', $data['cost_price'] ?? null);
            $stmt->bindParam(':sku', $data['sku'] ?? null);
            $stmt->bindParam(':stock_quantity', $data['stock_quantity'] ?? 0);
            $stmt->bindParam(':min_stock_level', $data['min_stock_level'] ?? 5);
            $stmt->bindParam(':weight', $data['weight'] ?? null);
            $stmt->bindParam(':dimensions', $data['dimensions'] ?? null);
            $stmt->bindParam(':featured', $data['featured'] ?? false);
            $stmt->bindParam(':meta_title', $data['meta_title'] ?? null);
            $stmt->bindParam(':meta_description', $data['meta_description'] ?? null);
            $stmt->bindParam(':meta_keywords', $data['meta_keywords'] ?? null);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Product creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get product by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT p.*, GROUP_CONCAT(pi.image_url) as images 
                    FROM products p 
                    LEFT JOIN product_images pi ON p.id = pi.product_id 
                    WHERE p.id = :id AND p.status = 'active'
                    GROUP BY p.id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($product && $product['images']) {
                $product['images'] = explode(',', $product['images']);
            }
            
            return $product;
        } catch (PDOException $e) {
            error_log("Product retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get product by slug
     */
    public function getBySlug($slug) {
        try {
            $sql = "SELECT p.*, GROUP_CONCAT(pi.image_url) as images 
                    FROM products p 
                    LEFT JOIN product_images pi ON p.id = pi.product_id 
                    WHERE p.slug = :slug AND p.status = 'active'
                    GROUP BY p.id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':slug', $slug);
            $stmt->execute();
            
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($product && $product['images']) {
                $product['images'] = explode(',', $product['images']);
            }
            
            return $product;
        } catch (PDOException $e) {
            error_log("Product retrieval by slug error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all products with pagination
     */
    public function getAll($limit = 20, $offset = 0, $category = null, $featured = null) {
        try {
            $where = "WHERE p.status = 'active'";
            $params = [];
            
            if ($category) {
                $where .= " AND p.category = :category";
                $params[':category'] = $category;
            }
            
            if ($featured !== null) {
                $where .= " AND p.featured = :featured";
                $params[':featured'] = $featured;
            }
            
            $sql = "SELECT p.*, GROUP_CONCAT(pi.image_url) as images 
                    FROM products p 
                    LEFT JOIN product_images pi ON p.id = pi.product_id 
                    $where
                    GROUP BY p.id 
                    ORDER BY p.created_at DESC 
                    LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Process images for each product
            foreach ($products as &$product) {
                if ($product['images']) {
                    $product['images'] = explode(',', $product['images']);
                }
            }
            
            return $products;
        } catch (PDOException $e) {
            error_log("Products retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get featured products
     */
    public function getFeatured($limit = 6) {
        try {
            $sql = "SELECT p.*, GROUP_CONCAT(pi.image_url) as images 
                    FROM products p 
                    LEFT JOIN product_images pi ON p.id = pi.product_id 
                    WHERE p.status = 'active' AND p.featured = TRUE
                    GROUP BY p.id 
                    ORDER BY p.created_at DESC 
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($products as &$product) {
                if ($product['images']) {
                    $product['images'] = explode(',', $product['images']);
                }
            }
            
            return $products;
        } catch (PDOException $e) {
            error_log("Featured products retrieval error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Search products
     */
    public function search($query, $limit = 20, $offset = 0) {
        try {
            $sql = "SELECT p.*, GROUP_CONCAT(pi.image_url) as images 
                    FROM products p 
                    LEFT JOIN product_images pi ON p.id = pi.product_id 
                    WHERE p.status = 'active' 
                    AND (p.name LIKE :query OR p.description LIKE :query OR p.meta_keywords LIKE :query)
                    GROUP BY p.id 
                    ORDER BY p.created_at DESC 
                    LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            $searchQuery = "%$query%";
            $stmt->bindParam(':query', $searchQuery);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($products as &$product) {
                if ($product['images']) {
                    $product['images'] = explode(',', $product['images']);
                }
            }
            
            return $products;
        } catch (PDOException $e) {
            error_log("Product search error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update product
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE products SET 
                    name = :name, slug = :slug, description = :description, 
                    short_description = :short_description, category = :category, 
                    subcategory = :subcategory, price = :price, sale_price = :sale_price, 
                    cost_price = :cost_price, sku = :sku, stock_quantity = :stock_quantity, 
                    min_stock_level = :min_stock_level, weight = :weight, dimensions = :dimensions, 
                    featured = :featured, meta_title = :meta_title, meta_description = :meta_description, 
                    meta_keywords = :meta_keywords, updated_at = CURRENT_TIMESTAMP
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':slug', $data['slug']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':short_description', $data['short_description'] ?? null);
            $stmt->bindParam(':category', $data['category']);
            $stmt->bindParam(':subcategory', $data['subcategory'] ?? null);
            $stmt->bindParam(':price', $data['price']);
            $stmt->bindParam(':sale_price', $data['sale_price'] ?? null);
            $stmt->bindParam(':cost_price', $data['cost_price'] ?? null);
            $stmt->bindParam(':sku', $data['sku'] ?? null);
            $stmt->bindParam(':stock_quantity', $data['stock_quantity'] ?? 0);
            $stmt->bindParam(':min_stock_level', $data['min_stock_level'] ?? 5);
            $stmt->bindParam(':weight', $data['weight'] ?? null);
            $stmt->bindParam(':dimensions', $data['dimensions'] ?? null);
            $stmt->bindParam(':featured', $data['featured'] ?? false);
            $stmt->bindParam(':meta_title', $data['meta_title'] ?? null);
            $stmt->bindParam(':meta_description', $data['meta_description'] ?? null);
            $stmt->bindParam(':meta_keywords', $data['meta_keywords'] ?? null);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Product update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update product stock
     */
    public function updateStock($id, $quantity, $operation = 'subtract') {
        try {
            if ($operation === 'add') {
                $sql = "UPDATE products SET stock_quantity = stock_quantity + :quantity WHERE id = :id";
            } else {
                $sql = "UPDATE products SET stock_quantity = GREATEST(0, stock_quantity - :quantity) WHERE id = :id";
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':quantity', $quantity);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Stock update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete product (soft delete)
     */
    public function delete($id) {
        try {
            $sql = "UPDATE products SET status = 'archived', updated_at = CURRENT_TIMESTAMP WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Product deletion error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Count products by category
     */
    public function countByCategory($category = null) {
        try {
            if ($category) {
                $sql = "SELECT COUNT(*) FROM products WHERE status = 'active' AND category = :category";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':category', $category);
            } else {
                $sql = "SELECT COUNT(*) FROM products WHERE status = 'active'";
                $stmt = $this->db->prepare($sql);
            }
            
            $stmt->execute();
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Product count error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get product categories
     */
    public function getCategories() {
        try {
            $sql = "SELECT DISTINCT category, COUNT(*) as count 
                    FROM products 
                    WHERE status = 'active' 
                    GROUP BY category 
                    ORDER BY count DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Categories retrieval error: " . $e->getMessage());
            return false;
        }
    }
}
?> 