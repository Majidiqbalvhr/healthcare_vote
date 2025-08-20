<?php
include '../config.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get current user's area_id
$user_id = $_SESSION['user_id'];
$user_area_query = "SELECT area_id FROM users WHERE id = $user_id";
$user_area_result = $conn->query($user_area_query);
$user_area = $user_area_result->fetch_assoc()['area_id'] ?? 0;

// Fetch filter values
$search = isset($_GET['search']) ? $_GET['search'] : "";
$price_min = isset($_GET['price_min']) && $_GET['price_min'] !== "" ? $_GET['price_min'] : null;
$price_max = isset($_GET['price_max']) && $_GET['price_max'] !== "" ? $_GET['price_max'] : null;

// Build the product filter query (Filter by user's area_id)
$sql = "SELECT * FROM products WHERE is_active = '1' AND area_id = $user_area";

// Apply price filter based on the provided values
if ($price_min !== null && $price_max !== null) {
    $sql .= " AND price BETWEEN $price_min AND $price_max"; // Both min & max provided
} elseif ($price_min !== null) {
    $sql .= " AND price >= $price_min"; // Only min provided
} elseif ($price_max !== null) {
    $sql .= " AND price <= $price_max"; // Only max provided
}

// Apply search filter if provided
if (!empty($search)) {
    $sql .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
}

$result = $conn->query($sql);

// Function to get vote count
function getVoteCount($product_id, $conn) {
    $vote_query = "SELECT COUNT(*) AS vote_count FROM votes WHERE product_id = $product_id";
    $vote_result = $conn->query($vote_query);
    $row = $vote_result->fetch_assoc();
    return $row['vote_count'];
}

// Function to check if the user has already voted
function hasUserVoted($user_id, $product_id, $conn) {
    $check_vote = "SELECT * FROM votes WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = $conn->query($check_vote);
    return $check_result->num_rows > 0;
}

// Handle voting/unvoting
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id']) && isset($_SESSION['user_id'])) {
    $product_id = $_POST['product_id'];

    if (isset($_POST['unvote'])) {
        // Remove vote
        $unvote_sql = "DELETE FROM votes WHERE user_id = $user_id AND product_id = $product_id";
        $conn->query($unvote_sql);
    } else {
        // Add vote if not already voted
        if (!hasUserVoted($user_id, $product_id, $conn)) {
            $vote_sql = "INSERT INTO votes (user_id, product_id) VALUES ($user_id, $product_id)";
            $conn->query($vote_sql);
        }
    }
    header("Location: index.php?" . http_build_query($_GET)); // Preserve filters on reload
    exit();
}
?>
<?php include '../navbar.php' ?>

<div class="container mt-3">
    <h2 class="text-white text-center mb-4">All Products in Your Area</h2>

    <!-- Filter Form -->
    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="text" name="search" id="search" class="form-control"
                       placeholder="Search by name or description"
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label for="price_min" class="form-label">Min Price</label>
                <input type="number" name="price_min" id="price_min" class="form-control"
                       placeholder="Enter min price"
                       value="<?= htmlspecialchars($price_min) ?>">
            </div>
            <div class="col-md-3">
                <label for="price_max" class="form-label">Max Price</label>
                <input type="number" name="price_max" id="price_max" class="form-control"
                       placeholder="Enter max price"
                       value="<?= htmlspecialchars($price_max) ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-light w-100">Filter</button>
            </div>
        </div>
    </form>

    <!-- Product Cards -->
    <div class="row">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?= $row['image'] ? uploadPath($row['image']) : uploadPath('default.png') ?>" class="product-image" alt="Product Image">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                            <p class="card-text"><?= mb_strimwidth(htmlspecialchars($row['description']), 0, 30, "...") ?></p>
                            <p class="card-text"><strong>Price:</strong> $<?= htmlspecialchars($row['price']) ?></p>
                            <p class="card-text"><strong>Votes:</strong> <?= getVoteCount($row['id'], $conn) ?></p>

                            <!-- Vote / Unvote Button -->
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <?php if ($row['is_available'] == 1): // Check if product is available ?>
                                    <form method="POST">
                                        <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                        <?php if (hasUserVoted($_SESSION['user_id'], $row['id'], $conn)): ?>
                                            <button type="submit" name="unvote" class="btn btn-unvote w-100">Unvote</button>
                                        <?php else: ?>
                                            <button type="submit" class="btn btn-vote w-100">Vote</button>
                                        <?php endif; ?>
                                    </form>
                                <?php else: ?>
                                    <p class="text-muted">Voting is unavailable for this product.</p>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="../login.php" class="text-danger">Login to vote</a>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            <?php endwhile;
        } else {
            echo "<p>No products found in your area. <a href='index.php'>Clear Filter?</a></p>";
        }
        ?>
    </div>
</div>

</body>
</html>
