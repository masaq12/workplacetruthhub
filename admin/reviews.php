<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$pageTitle = "Manage Reviews";
$message = '';
$error = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    
    if ($action === 'approve') {
        $stmt = mysqli_prepare($conn, "UPDATE reviews SET status = 'approved' WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Review approved';
            logActivity('Review Approved', "Review ID: {$id}");
        }
    } elseif ($action === 'reject') {
        $stmt = mysqli_prepare($conn, "UPDATE reviews SET status = 'rejected' WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Review rejected';
            logActivity('Review Rejected', "Review ID: {$id}");
        }
    } elseif ($action === 'delete') {
        $stmt = mysqli_prepare($conn, "DELETE FROM reviews WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Review deleted';
            logActivity('Review Deleted', "Review ID: {$id}");
        }
    } elseif ($action === 'toggle_verified') {
        $stmt = mysqli_prepare($conn, "UPDATE reviews SET is_verified = NOT is_verified WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Verification status updated';
            logActivity('Review Verification Toggled', "Review ID: {$id}");
        }
    } elseif ($action === 'edit') {
        $title = sanitize($_POST['title'] ?? '');
        $body = sanitize($_POST['body'] ?? '');
        $rating = floatval($_POST['rating'] ?? 0);
        $sentiment = sanitize($_POST['sentiment'] ?? 'neutral');
        $pros = sanitize($_POST['pros'] ?? '');
        $cons = sanitize($_POST['cons'] ?? '');
        $author_name = sanitize($_POST['author_name'] ?? 'Anonymous');
        $job_title = sanitize($_POST['job_title'] ?? '');
        $employment_status = sanitize($_POST['employment_status'] ?? 'current');
        
        $stmt = mysqli_prepare($conn, "UPDATE reviews SET title=?, body=?, rating=?, sentiment=?, pros=?, cons=?, author_name=?, job_title=?, employment_status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssdssssssi", $title, $body, $rating, $sentiment, $pros, $cons, $author_name, $job_title, $employment_status, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Review updated successfully';
            logActivity('Review Edited', "Review ID: {$id} - {$title}");
        } else {
            $error = 'Error updating review: ' . mysqli_error($conn);
        }
    }
}

// Filters
$status = isset($_GET['status']) ? sanitize($_GET['status']) : 'all';
$sentiment = isset($_GET['sentiment']) ? sanitize($_GET['sentiment']) : 'all';

// Build query
$where = [];
if ($status !== 'all') {
    $where[] = "r.status = '{$status}'";
}
if ($sentiment !== 'all') {
    $where[] = "r.sentiment = '{$sentiment}'";
}
$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * ITEMS_PER_PAGE;

// Get reviews
$reviewsQuery = "
    SELECT r.*, c.name as company_name, c.slug as company_slug
    FROM reviews r
    JOIN companies c ON r.company_id = c.id
    {$whereClause}
    ORDER BY r.created_at DESC
    LIMIT " . ITEMS_PER_PAGE . " OFFSET {$offset}
";
$reviews = mysqli_query($conn, $reviewsQuery);

// Get count
$countQuery = "SELECT COUNT(*) as total FROM reviews r {$whereClause}";
$count = mysqli_fetch_assoc(mysqli_query($conn, $countQuery))['total'];
$totalPages = ceil($count / ITEMS_PER_PAGE);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Work Place Truth</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <div class="admin-sidebar">
        <h2 style="color: #0caa41;">⭐ Work Place Truth</h2>
        <ul class="admin-menu">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="companies.php">🏢 Companies</a></li>
            <li><a href="reviews.php" class="active">⭐ Reviews</a></li>
            <li><a href="comments.php">💬 Comments</a></li>
            <li><a href="bulk_reviews.php">📤 Bulk Reviews</a></li>
            <li><a href="bulk_comments.php">📤 Bulk Comments</a></li>
            <li><a href="analytics.php">📈 Analytics</a></li>
            <li><a href="activity_logs.php">📋 Activity Logs</a></li>
            <li><a href="<?php echo SITE_URL; ?>/index.php">🏠 View Site</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h1>Manage Reviews</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Filters -->
        <div class="admin-card">
            <form method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; align-items: end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>All</option>
                        <option value="approved" <?php echo $status === 'approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="rejected" <?php echo $status === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="sentiment">Sentiment</label>
                    <select id="sentiment" name="sentiment" class="form-control">
                        <option value="all" <?php echo $sentiment === 'all' ? 'selected' : ''; ?>>All</option>
                        <option value="happy" <?php echo $sentiment === 'happy' ? 'selected' : ''; ?>>Happy</option>
                        <option value="sad" <?php echo $sentiment === 'sad' ? 'selected' : ''; ?>>Sad</option>
                        <option value="neutral" <?php echo $sentiment === 'neutral' ? 'selected' : ''; ?>>Neutral</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Apply Filters</button>
            </form>
        </div>
        
        <!-- Reviews Table -->
        <div class="admin-card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Review</th>
                            <th>Company</th>
                            <th>Rating</th>
                            <th>Sentiment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($review = mysqli_fetch_assoc($reviews)): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($review['title']); ?></strong>
                                    <div style="font-size: 0.875rem; color: #9ca3af; margin-top: 0.25rem;">
                                        <?php echo htmlspecialchars(substr($review['body'], 0, 100)) . '...'; ?>
                                    </div>
                                    <div style="margin-top: 0.5rem;">
                                        <?php if ($review['is_verified']): ?>
                                            <span class="badge badge-verified" style="font-size: 0.75rem;">Verified</span>
                                        <?php endif; ?>
                                        <?php if ($review['is_demo']): ?>
                                            <span class="badge badge-demo" style="font-size: 0.75rem;">Demo</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="<?php echo SITE_URL; ?>/company.php?slug=<?php echo $review['company_slug']; ?>" style="color: #0caa41; text-decoration: none;">
                                        <?php echo htmlspecialchars($review['company_name']); ?>
                                    </a>
                                </td>
                                <td><?php echo getStarRating($review['rating'], 'small'); ?></td>
                                <td><?php echo getSentimentBadge($review['sentiment']); ?></td>
                                <td>
                                    <span class="badge" style="background: <?php 
                                        echo match($review['status']) {
                                            'approved' => '#10b981',
                                            'pending' => '#f59e0b',
                                            'rejected' => '#ef4444',
                                            default => '#9ca3af'
                                        };
                                    ?>; color: white;">
                                        <?php echo ucfirst($review['status']); ?>
                                    </span>
                                </td>
                                <td style="white-space: nowrap;"><?php echo timeAgo($review['created_at']); ?></td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                        <button onclick='editReview(<?php echo json_encode($review); ?>)' class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                            ✏️ Edit
                                        </button>
                                        
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="toggle_verified">
                                            <input type="hidden" name="id" value="<?php echo $review['id']; ?>">
                                            <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                                <?php echo $review['is_verified'] ? '✓ Verified' : '+ Verify'; ?>
                                            </button>
                                        </form>
                                        
                                        <?php if ($review['status'] !== 'approved'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="id" value="<?php echo $review['id']; ?>">
                                                <button type="submit" class="btn" style="padding: 0.5rem 1rem; font-size: 0.875rem; background: #10b981; color: white;">
                                                    ✓ Approve
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <?php if ($review['status'] !== 'rejected'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="reject">
                                                <input type="hidden" name="id" value="<?php echo $review['id']; ?>">
                                                <button type="submit" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.875rem; border-color: #f59e0b; color: #f59e0b;">
                                                    ✗ Reject
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <form method="POST" style="display: inline;" onsubmit="return confirmDelete('Delete this review?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $review['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                                🗑️
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $status; ?>&sentiment=<?php echo $sentiment; ?>">← Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <?php if ($i === $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>&status=<?php echo $status; ?>&sentiment=<?php echo $sentiment; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $status; ?>&sentiment=<?php echo $sentiment; ?>">Next →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Edit Review Modal -->
    <div id="editReviewModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h2>Edit Review</h2>
                <span class="modal-close" onclick="closeModal('editReviewModal')">&times;</span>
            </div>
            
            <form method="POST" id="editReviewForm">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-group">
                    <label for="edit_title">Review Title *</label>
                    <input type="text" id="edit_title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_body">Review Body *</label>
                    <textarea id="edit_body" name="body" class="form-control" rows="6" required></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="edit_rating">Rating *</label>
                        <select id="edit_rating" name="rating" class="form-control" required>
                            <option value="5">5 - Excellent</option>
                            <option value="4.5">4.5 - Very Good</option>
                            <option value="4">4 - Good</option>
                            <option value="3.5">3.5 - Above Average</option>
                            <option value="3">3 - Average</option>
                            <option value="2.5">2.5 - Below Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1.5">1.5 - Very Poor</option>
                            <option value="1">1 - Terrible</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_sentiment">Sentiment *</label>
                        <select id="edit_sentiment" name="sentiment" class="form-control" required>
                            <option value="happy">😊 Happy</option>
                            <option value="neutral">😐 Neutral</option>
                            <option value="sad">😔 Sad</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit_pros">Pros</label>
                    <textarea id="edit_pros" name="pros" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_cons">Cons</label>
                    <textarea id="edit_cons" name="cons" class="form-control" rows="3"></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="edit_author_name">Author Name</label>
                        <input type="text" id="edit_author_name" name="author_name" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_job_title">Job Title</label>
                        <input type="text" id="edit_job_title" name="job_title" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_employment_status">Employment Status</label>
                        <select id="edit_employment_status" name="employment_status" class="form-control">
                            <option value="current">Current Employee</option>
                            <option value="former">Former Employee</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Review</button>
            </form>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script>
    function editReview(review) {
        document.getElementById('edit_id').value = review.id;
        document.getElementById('edit_title').value = review.title;
        document.getElementById('edit_body').value = review.body;
        document.getElementById('edit_rating').value = review.rating;
        document.getElementById('edit_sentiment').value = review.sentiment;
        document.getElementById('edit_pros').value = review.pros || '';
        document.getElementById('edit_cons').value = review.cons || '';
        document.getElementById('edit_author_name').value = review.author_name || '';
        document.getElementById('edit_job_title').value = review.job_title || '';
        document.getElementById('edit_employment_status').value = review.employment_status || 'current';
        openModal('editReviewModal');
    }
    </script>
</body>
</html>
