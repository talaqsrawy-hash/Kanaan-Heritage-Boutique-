<?php
// Product class - encapsulates a single product record

class Product {
    // Private properties
    private $productId;
    private $productName;
    private $category;
    private $description;
    private $price;
    private $quantity;
    private $rating;
    private $photo1;
    private $photo2;
    private $photo3;
    private $defaultPhoto;

    // Constructor
    public function __construct($productId, $productName, $category, $description, $price, $quantity, $rating, $photo1, $photo2, $photo3, $defaultPhoto) {
        $this->productId = $productId;
        $this->productName = $productName;
        $this->category = $category;
        $this->description = $description;
        $this->price = $price;
        $this->quantity = $quantity;
        $this->rating = $rating;
        $this->photo1 = $photo1;
        $this->photo2 = $photo2;
        $this->photo3 = $photo3;
        $this->defaultPhoto = $defaultPhoto;
    }

    // Getter methods
    public function getProductId() { return $this->productId; }
    public function getProductName() { return $this->productName; }
    public function getCategory() { return $this->category; }
    public function getDescription() { return $this->description; }
    public function getPrice() { return $this->price; }
    public function getQuantity() { return $this->quantity; }
    public function getRating() { return $this->rating; }
    public function getPhoto1() { return $this->photo1; }
    public function getPhoto2() { return $this->photo2; }
    public function getPhoto3() { return $this->photo3; }
    public function getDefaultPhoto() { return $this->defaultPhoto; }

    // Setter methods
    public function setProductId($productId) { $this->productId = $productId; }
    public function setProductName($productName) { $this->productName = $productName; }
    public function setCategory($category) { $this->category = $category; }
    public function setDescription($description) { $this->description = $description; }
    public function setPrice($price) { $this->price = $price; }
    public function setQuantity($quantity) { $this->quantity = $quantity; }
    public function setRating($rating) { $this->rating = $rating; }
    public function setPhoto1($photo1) { $this->photo1 = $photo1; }
    public function setPhoto2($photo2) { $this->photo2 = $photo2; }
    public function setPhoto3($photo3) { $this->photo3 = $photo3; }
    public function setDefaultPhoto($defaultPhoto) { $this->defaultPhoto = $defaultPhoto; }

    // Helper to get badge class
    private function getBadgeClass() {
        $slug = strtolower(str_replace(' ', '-', $this->category));
        return 'badge badge-' . $slug;
    }

    // Display a product row in the products table (legacy, kept for compatibility)
    public function displayInTable() {
        $html = "<tr>";
        $html .= "<td><img src=\"images/" . htmlspecialchars($this->defaultPhoto) . "\" alt=\"" . htmlspecialchars($this->productName) . "\" width=\"80\"></td>";
        $html .= "<td><a href=\"view.php?id=" . $this->productId . "\">" . $this->productId . "</a></td>";
        $html .= "<td>" . htmlspecialchars($this->productName) . "</td>";
        $html .= "<td>" . htmlspecialchars($this->category) . "</td>";
        $html .= "<td>$" . number_format($this->price, 2) . "</td>";
        $html .= "<td>" . $this->quantity . "</td>";
        $html .= "<td>";
        $role = 'guest';
        if (isset($_SESSION['role'])) { $role = $_SESSION['role']; }
        $html .= "<a href=\"view.php?id=" . $this->productId . "\">View</a> ";
        if ($role == 'Employee') {
            $html .= "<a href=\"edit.php?id=" . $this->productId . "\">Edit</a>";
        } else {
            $html .= "<a href=\"add_to_basket.php?id=" . $this->productId . "\">Add to Basket</a>";
        }
        $html .= "</td>";
        $html .= "</tr>";
        return $html;
    }

    // Display product card (for grid layout)
    public function displayCard() {
        $role = 'guest';
        if (isset($_SESSION['role'])) { $role = $_SESSION['role']; }
        $isEmployee = ($role == 'Employee');
        $badgeClass = $this->getBadgeClass();

        $html = '<article class="product-card">';
        $html .= '<div class="card-image"><img src="images/' . htmlspecialchars($this->defaultPhoto) . '" alt="' . htmlspecialchars($this->productName) . '"></div>';
        $html .= '<p class="card-id"><a href="view.php?id=' . $this->productId . '">#' . $this->productId . '</a></p>';
        $html .= '<h4 class="card-name" title="' . htmlspecialchars($this->productName) . '">' . htmlspecialchars($this->productName) . '</h4>';

        // Thumbnails
        $html .= '<div class="card-thumbnails">';
        $active1 = ($this->defaultPhoto == $this->photo1) ? 'active-photo' : '';
        $active2 = ($this->defaultPhoto == $this->photo2) ? 'active-photo' : '';
        $active3 = ($this->defaultPhoto == $this->photo3) ? 'active-photo' : '';
        $html .= '<a href="view.php?id=' . $this->productId . '&photo=1" class="' . $active1 . '"><img src="images/' . htmlspecialchars($this->photo1) . '" alt="Photo 1"></a>';
        $html .= '<a href="view.php?id=' . $this->productId . '&photo=2" class="' . $active2 . '"><img src="images/' . htmlspecialchars($this->photo2) . '" alt="Photo 2"></a>';
        $html .= '<a href="view.php?id=' . $this->productId . '&photo=3" class="' . $active3 . '"><img src="images/' . htmlspecialchars($this->photo3) . '" alt="Photo 3"></a>';
        $html .= '</div>';

        $html .= '<span class="' . $badgeClass . '">' . htmlspecialchars($this->category) . '</span>';
        $html .= '<p class="card-price">$' . number_format($this->price, 2) . '</p>';

        $html .= '<div class="card-actions">';
        $html .= '<a href="view.php?id=' . $this->productId . '" class="btn btn-view">View</a>';
        if ($isEmployee) {
            $html .= '<a href="edit.php?id=' . $this->productId . '" class="btn btn-edit">Edit</a>';
        } else {
            $html .= '<a href="add_to_basket.php?id=' . $this->productId . '" class="btn btn-basket">+ Basket</a>';
        }
        $html .= '</div>';
        $html .= '</article>';
        return $html;
    }

    // Display the full product detail page
    public function displayProductPage($currentPhoto = null) {
        if ($currentPhoto === null) {
            $currentPhoto = $this->defaultPhoto;
        }
        $currentPath = "images/" . htmlspecialchars($currentPhoto);

        $role = 'guest';
        if (isset($_SESSION['role'])) { $role = $_SESSION['role']; }
        $isEmployee = ($role == 'Employee');

        // Determine active photo
        $active1 = ($currentPhoto == $this->photo1) ? 'active-photo' : '';
        $active2 = ($currentPhoto == $this->photo2) ? 'active-photo' : '';
        $active3 = ($currentPhoto == $this->photo3) ? 'active-photo' : '';

        $html = '<div class="detail-card">';
        $html .= '<h2>' . htmlspecialchars($this->productName) . '</h2>';

        // Main image
        $html .= '<div class="detail-main-image">';
        $html .= '<img src="' . $currentPath . '" alt="' . htmlspecialchars($this->productName) . '">';
        $html .= '</div>';

        // Photo thumbnails
        $html .= '<div class="detail-photos">';
        $html .= '<a href="view.php?id=' . $this->productId . '&photo=1" class="' . $active1 . '"><img src="images/' . htmlspecialchars($this->photo1) . '" alt="Photo 1"></a>';
        $html .= '<a href="view.php?id=' . $this->productId . '&photo=2" class="' . $active2 . '"><img src="images/' . htmlspecialchars($this->photo2) . '" alt="Photo 2"></a>';
        $html .= '<a href="view.php?id=' . $this->productId . '&photo=3" class="' . $active3 . '"><img src="images/' . htmlspecialchars($this->photo3) . '" alt="Photo 3"></a>';
        $html .= '</div>';

        // Form for employees
        if ($isEmployee) {
            $html .= '<form method="post" action="edit.php" enctype="multipart/form-data">';
            $html .= '<input type="hidden" name="product_id" value="' . $this->productId . '">';
        }

        $html .= '<fieldset>';
        $html .= '<legend>Product Details</legend>';

        // Product ID (disabled)
        $html .= '<div class="form-row">';
        $html .= '<label>Product ID:</label>';
        $html .= '<input type="text" value="' . $this->productId . '" disabled>';
        $html .= '</div>';

        // Product Name (disabled)
        $html .= '<div class="form-row">';
        $html .= '<label>Product Name:</label>';
        $html .= '<input type="text" value="' . htmlspecialchars($this->productName) . '" disabled>';
        $html .= '</div>';

        // Category (disabled)
        $html .= '<div class="form-row">';
        $html .= '<label>Category:</label>';
        $html .= '<select disabled><option>' . htmlspecialchars($this->category) . '</option></select>';
        $html .= '</div>';

        // Description
        $html .= '<div class="form-row">';
        $html .= '<label>Description:</label>';
        if ($isEmployee) {
            $html .= '<textarea name="description" rows="6" cols="50">' . htmlspecialchars($this->description) . '</textarea>';
        } else {
            $html .= '<textarea rows="6" cols="50" disabled>' . htmlspecialchars($this->description) . '</textarea>';
        }
        $html .= '</div>';

        // Price
        $html .= '<div class="form-row">';
        $html .= '<label>Price:</label>';
        if ($isEmployee) {
            $html .= '<input type="number" name="price" step="0.01" value="' . $this->price . '">';
        } else {
            $html .= '<input type="number" step="0.01" value="' . $this->price . '" disabled>';
        }
        $html .= '</div>';

        // Quantity
        $html .= '<div class="form-row">';
        $html .= '<label>Quantity:</label>';
        if ($isEmployee) {
            $html .= '<input type="number" name="quantity" value="' . $this->quantity . '">';
        } else {
            $html .= '<input type="number" value="' . $this->quantity . '" disabled>';
        }
        $html .= '</div>';

        // Rating (disabled)
        $html .= '<div class="form-row">';
        $html .= '<label>Rating:</label>';
        $html .= '<input type="text" value="' . $this->rating . '" disabled>';
        $html .= '</div>';

        // Default Photo
        $html .= '<div class="form-row">';
        $html .= '<label>Default Photo:</label>';
        if ($isEmployee) {
            $html .= '<div class="radio-group">';
            $html .= '<label><input type="radio" name="default_photo" value="photo1" id="dp1"' . ($this->defaultPhoto == $this->photo1 ? " checked" : "") . '> Photo 1</label>';
            $html .= '<label><input type="radio" name="default_photo" value="photo2" id="dp2"' . ($this->defaultPhoto == $this->photo2 ? " checked" : "") . '> Photo 2</label>';
            $html .= '<label><input type="radio" name="default_photo" value="photo3" id="dp3"' . ($this->defaultPhoto == $this->photo3 ? " checked" : "") . '> Photo 3</label>';
            $html .= '</div>';
        } else {
            $html .= '<div class="radio-group">';
            $html .= '<label><input type="radio" disabled' . ($this->defaultPhoto == $this->photo1 ? " checked" : "") . '> Photo 1</label>';
            $html .= '<label><input type="radio" disabled' . ($this->defaultPhoto == $this->photo2 ? " checked" : "") . '> Photo 2</label>';
            $html .= '<label><input type="radio" disabled' . ($this->defaultPhoto == $this->photo3 ? " checked" : "") . '> Photo 3</label>';
            $html .= '</div>';
        }
        $html .= '</div>';

        $html .= '</fieldset>';

        if ($isEmployee) {
            $html .= '<div class="detail-actions">';
            $html .= '<button type="submit" name="save_changes" class="btn btn-save">Save Changes</button>';
            $html .= '</div>';
            $html .= '</form>';
        }

        // Action buttons
        $html .= '<div class="detail-actions">';
        $html .= '<a href="products.php" class="btn btn-back">Back to Products</a>';
        if (!$isEmployee) {
            $html .= '<a href="add_to_basket.php?id=' . $this->productId . '" class="btn btn-basket">Add to Basket</a>';
        }
        $html .= '</div>';

        $html .= '</div>';
        return $html;
    }
}
