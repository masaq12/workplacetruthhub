<?php
require_once 'includes/config.php';

// Quick test page to verify user features
$pageTitle = "Test User Features";
include 'includes/header.php';

// Get test data
$testCompany = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM companies LIMIT 1"));
$testReview = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM reviews LIMIT 1"));
?>

<div class="container" style="padding: 2rem; max-width: 1200px; margin: 0 auto;">
    <h1>🧪 User Features Test Page</h1>
    
    <div style="background: white; padding: 2rem; border-radius: 12px; margin: 2rem 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h2>Status Check</h2>
        <div style="margin: 1rem 0;">
            <p><strong>User Status:</strong> <?php echo isLoggedIn() ? '✅ Logged In as ' . htmlspecialchars(getUserName()) : '❌ Not Logged In'; ?></p>
            <p><strong>User ID:</strong> <?php echo getUserId() ? getUserId() : 'N/A'; ?></p>
            <p><strong>JavaScript Loaded:</strong> <span id="jsCheck">❌ Checking...</span></p>
        </div>
    </div>

    <?php if (isLoggedIn()): ?>
        <div style="background: white; padding: 2rem; border-radius: 12px; margin: 2rem 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h2>Test Favorite Button</h2>
            <div style="margin: 1rem 0;">
                <button onclick="toggleFavorite(<?php echo $testCompany['id']; ?>)" 
                        id="favoriteBtn" 
                        class="btn-favorite">
                    <span id="favoriteIcon">🤍</span>
                    <span id="favoriteText">Favorite</span>
                </button>
                <p style="margin-top: 1rem; color: #666;">
                    Test Company: <?php echo htmlspecialchars($testCompany['name']); ?>
                </p>
            </div>
        </div>

        <div style="background: white; padding: 2rem; border-radius: 12px; margin: 2rem 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h2>Test Bookmark Button</h2>
            <div style="margin: 1rem 0;">
                <button onclick="toggleBookmark(<?php echo $testReview['id']; ?>, this)" 
                        class="btn-icon bookmark-btn"
                        data-review-id="<?php echo $testReview['id']; ?>">
                    <span class="bookmark-icon">🔖</span>
                    <span class="bookmark-text">Bookmark</span>
                </button>
                <p style="margin-top: 1rem; color: #666;">
                    Test Review: <?php echo htmlspecialchars($testReview['title']); ?>
                </p>
            </div>
        </div>

        <div style="background: white; padding: 2rem; border-radius: 12px; margin: 2rem 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h2>Test Comment Form</h2>
            <form onsubmit="addUserComment(event, <?php echo $testReview['id']; ?>)" style="margin: 1rem 0;">
                <div class="form-group">
                    <textarea 
                        name="comment_text" 
                        class="form-control" 
                        placeholder="Test comment..." 
                        rows="3" 
                        required></textarea>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <select name="sentiment" class="form-control" style="max-width: 150px;">
                        <option value="neutral">😐 Neutral</option>
                        <option value="happy">😊 Happy</option>
                        <option value="sad">😔 Sad</option>
                    </select>
                    <button type="submit" class="btn btn-primary">
                        Post Test Comment
                    </button>
                </div>
            </form>
        </div>

        <div style="background: white; padding: 2rem; border-radius: 12px; margin: 2rem 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h2>API Test</h2>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <button onclick="testFavoriteAPI()" class="btn btn-outline">Test Favorite API</button>
                <button onclick="testBookmarkAPI()" class="btn btn-outline">Test Bookmark API</button>
                <button onclick="testCommentAPI()" class="btn btn-outline">Test Comment API</button>
            </div>
            <pre id="apiResult" style="background: #f5f5f5; padding: 1rem; border-radius: 6px; margin-top: 1rem; overflow-x: auto;">
API results will appear here...
            </pre>
        </div>
    <?php else: ?>
        <div style="background: #fef3c7; padding: 2rem; border-radius: 12px; margin: 2rem 0; border-left: 4px solid #f59e0b;">
            <h2>⚠️ Please Login</h2>
            <p>You need to be logged in to test user features.</p>
            <a href="login.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">
                Login Now
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
// Check if JavaScript is loaded
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('jsCheck').textContent = '✅ JavaScript Loaded';
    
    // Check if functions exist
    console.log('toggleFavorite exists:', typeof toggleFavorite);
    console.log('toggleBookmark exists:', typeof toggleBookmark);
    console.log('addUserComment exists:', typeof addUserComment);
});

// API Test Functions
async function testFavoriteAPI() {
    const result = document.getElementById('apiResult');
    try {
        const response = await fetch('api/favorite_company.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'action=check&company_id=<?php echo $testCompany['id']; ?>'
        });
        const data = await response.json();
        result.textContent = 'Favorite API Response:\n' + JSON.stringify(data, null, 2);
    } catch (error) {
        result.textContent = 'Favorite API Error:\n' + error.message;
    }
}

async function testBookmarkAPI() {
    const result = document.getElementById('apiResult');
    try {
        const response = await fetch('api/bookmark_review.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'action=check&review_id=<?php echo $testReview['id']; ?>'
        });
        const data = await response.json();
        result.textContent = 'Bookmark API Response:\n' + JSON.stringify(data, null, 2);
    } catch (error) {
        result.textContent = 'Bookmark API Error:\n' + error.message;
    }
}

async function testCommentAPI() {
    const result = document.getElementById('apiResult');
    try {
        const response = await fetch('api/add_comment.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'review_id=<?php echo $testReview['id']; ?>&comment_text=Test comment&sentiment=happy'
        });
        const data = await response.json();
        result.textContent = 'Comment API Response:\n' + JSON.stringify(data, null, 2);
    } catch (error) {
        result.textContent = 'Comment API Error:\n' + error.message;
    }
}
</script>

<?php include 'includes/footer.php'; ?>
