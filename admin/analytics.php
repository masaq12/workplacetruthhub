<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$pageTitle = "Analytics Dashboard";

// Get overall platform statistics
$overallStats = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        COUNT(DISTINCT c.id) as total_companies,
        COUNT(r.id) as total_reviews,
        ROUND(AVG(r.rating), 2) as avg_rating,
        SUM(CASE WHEN r.sentiment = 'happy' THEN 1 ELSE 0 END) as happy_count,
        SUM(CASE WHEN r.sentiment = 'sad' THEN 1 ELSE 0 END) as sad_count,
        SUM(CASE WHEN r.sentiment = 'neutral' THEN 1 ELSE 0 END) as neutral_count
    FROM companies c
    LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
    WHERE c.status = 'active'
"));

// Get reviews per company (top 10)
$reviewsPerCompany = mysqli_query($conn, "
    SELECT 
        c.name,
        c.slug,
        COUNT(r.id) as review_count,
        ROUND(AVG(r.rating), 2) as avg_rating,
        SUM(CASE WHEN r.sentiment = 'happy' THEN 1 ELSE 0 END) as happy,
        SUM(CASE WHEN r.sentiment = 'sad' THEN 1 ELSE 0 END) as sad,
        SUM(CASE WHEN r.sentiment = 'neutral' THEN 1 ELSE 0 END) as neutral
    FROM companies c
    LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
    WHERE c.status = 'active'
    GROUP BY c.id
    HAVING review_count > 0
    ORDER BY review_count DESC
    LIMIT 10
");

// Get monthly trend (last 6 months)
$monthlyTrend = mysqli_query($conn, "
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        COUNT(*) as review_count,
        ROUND(AVG(rating), 2) as avg_rating,
        SUM(CASE WHEN sentiment = 'happy' THEN 1 ELSE 0 END) as happy,
        SUM(CASE WHEN sentiment = 'sad' THEN 1 ELSE 0 END) as sad,
        SUM(CASE WHEN sentiment = 'neutral' THEN 1 ELSE 0 END) as neutral
    FROM reviews
    WHERE status = 'approved' AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month
    ORDER BY month ASC
");

// Get rating distribution
$ratingDist = mysqli_query($conn, "
    SELECT 
        FLOOR(rating) as rating_level,
        COUNT(*) as count
    FROM reviews
    WHERE status = 'approved'
    GROUP BY rating_level
    ORDER BY rating_level DESC
");

// Calculate sentiment percentage
$sentimentTotal = $overallStats['happy_count'] + $overallStats['sad_count'] + $overallStats['neutral_count'];
$happyPercent = $sentimentTotal > 0 ? ($overallStats['happy_count'] / $sentimentTotal) * 100 : 0;
$sadPercent = $sentimentTotal > 0 ? ($overallStats['sad_count'] / $sentimentTotal) * 100 : 0;
$neutralPercent = $sentimentTotal > 0 ? ($overallStats['neutral_count'] / $sentimentTotal) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Work Place Truth</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-sidebar">
        <h2 style="color: #0caa41;">⭐ Work Place Truth</h2>
        <ul class="admin-menu">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="companies.php">🏢 Companies</a></li>
            <li><a href="reviews.php">⭐ Reviews</a></li>
            <li><a href="comments.php">💬 Comments</a></li>
            <li><a href="bulk_reviews.php">📤 Bulk Reviews</a></li>
            <li><a href="bulk_comments.php">📤 Bulk Comments</a></li>
            <li><a href="analytics.php" class="active">📈 Analytics</a></li>
            <li><a href="activity_logs.php">📋 Activity Logs</a></li>
            <li><a href="<?php echo SITE_URL; ?>/index.php">🏠 View Site</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h1>📈 Analytics Dashboard</h1>
            <div style="color: #5f6368;">
                Platform insights and trends
            </div>
        </div>
        
        <!-- Overall Statistics -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div style="background: linear-gradient(135deg, #0caa41, #0a8a35); color: white; padding: 1.5rem; border-radius: 12px;">
                <div style="font-size: 0.875rem; opacity: 0.9;">Total Reviews</div>
                <div style="font-size: 2.5rem; font-weight: 700; margin: 0.5rem 0;">
                    <?php echo number_format($overallStats['total_reviews']); ?>
                </div>
                <div style="font-size: 0.875rem; opacity: 0.9;">
                    Across <?php echo $overallStats['total_companies']; ?> companies
                </div>
            </div>
            
            <div style="background: linear-gradient(135deg, #1861bf, #144fa3); color: white; padding: 1.5rem; border-radius: 12px;">
                <div style="font-size: 0.875rem; opacity: 0.9;">Average Rating</div>
                <div style="font-size: 2.5rem; font-weight: 700; margin: 0.5rem 0;">
                    <?php echo number_format($overallStats['avg_rating'], 2); ?> ★
                </div>
                <div style="font-size: 0.875rem; opacity: 0.9;">
                    Platform-wide
                </div>
            </div>
            
            <div style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 1.5rem; border-radius: 12px;">
                <div style="font-size: 0.875rem; opacity: 0.9;">Happy Reviews</div>
                <div style="font-size: 2.5rem; font-weight: 700; margin: 0.5rem 0;">
                    <?php echo number_format($happyPercent, 1); ?>%
                </div>
                <div style="font-size: 0.875rem; opacity: 0.9;">
                    <?php echo number_format($overallStats['happy_count']); ?> reviews
                </div>
            </div>
            
            <div style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; padding: 1.5rem; border-radius: 12px;">
                <div style="font-size: 0.875rem; opacity: 0.9;">Sad Reviews</div>
                <div style="font-size: 2.5rem; font-weight: 700; margin: 0.5rem 0;">
                    <?php echo number_format($sadPercent, 1); ?>%
                </div>
                <div style="font-size: 0.875rem; opacity: 0.9;">
                    <?php echo number_format($overallStats['sad_count']); ?> reviews
                </div>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <!-- Sentiment Distribution -->
            <div class="admin-card">
                <h2 style="margin-bottom: 1.5rem;">Sentiment Distribution</h2>
                <canvas id="sentimentChart" height="200"></canvas>
            </div>
            
            <!-- Rating Distribution -->
            <div class="admin-card">
                <h2 style="margin-bottom: 1.5rem;">Rating Distribution</h2>
                <canvas id="ratingChart" height="200"></canvas>
            </div>
        </div>
        
        <!-- Monthly Trend -->
        <div class="admin-card" style="margin-bottom: 2rem;">
            <h2 style="margin-bottom: 1.5rem;">Review Trends (Last 6 Months)</h2>
            <canvas id="trendChart" height="80"></canvas>
        </div>
        
        <!-- Top Companies by Review Count -->
        <div class="admin-card">
            <h2 style="margin-bottom: 1.5rem;">Top 10 Companies by Review Count</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Company</th>
                            <th>Reviews</th>
                            <th>Avg Rating</th>
                            <th>Sentiment Breakdown</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $rank = 1;
                        while ($company = mysqli_fetch_assoc($reviewsPerCompany)): 
                            $total = $company['review_count'];
                            $happyPct = $total > 0 ? ($company['happy'] / $total) * 100 : 0;
                            $sadPct = $total > 0 ? ($company['sad'] / $total) * 100 : 0;
                            $neutralPct = $total > 0 ? ($company['neutral'] / $total) * 100 : 0;
                        ?>
                            <tr>
                                <td>
                                    <div style="width: 30px; height: 30px; background: #0caa41; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                        <?php echo $rank++; ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="<?php echo SITE_URL; ?>/company.php?slug=<?php echo $company['slug']; ?>" style="color: #0caa41; text-decoration: none; font-weight: 600;">
                                        <?php echo htmlspecialchars($company['name']); ?>
                                    </a>
                                </td>
                                <td><strong><?php echo number_format($company['review_count']); ?></strong></td>
                                <td><?php echo number_format($company['avg_rating'], 2); ?> ★</td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                                        <div style="flex: 1; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden; display: flex;">
                                            <div style="width: <?php echo $happyPct; ?>%; background: #10b981;"></div>
                                            <div style="width: <?php echo $sadPct; ?>%; background: #ef4444;"></div>
                                            <div style="width: <?php echo $neutralPct; ?>%; background: #6b7280;"></div>
                                        </div>
                                        <div style="font-size: 0.75rem; color: #5f6368; min-width: 100px;">
                                            <?php echo $company['happy']; ?>😊 <?php echo $company['sad']; ?>😔 <?php echo $company['neutral']; ?>😐
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
    // Sentiment Distribution Chart
    const sentimentCtx = document.getElementById('sentimentChart').getContext('2d');
    new Chart(sentimentCtx, {
        type: 'doughnut',
        data: {
            labels: ['Happy 😊', 'Sad 😔', 'Neutral 😐'],
            datasets: [{
                data: [
                    <?php echo $overallStats['happy_count']; ?>,
                    <?php echo $overallStats['sad_count']; ?>,
                    <?php echo $overallStats['neutral_count']; ?>
                ],
                backgroundColor: ['#10b981', '#ef4444', '#6b7280']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    
    // Rating Distribution Chart
    const ratingCtx = document.getElementById('ratingChart').getContext('2d');
    const ratingData = {
        <?php
        mysqli_data_seek($ratingDist, 0);
        $ratings = array_fill(1, 5, 0);
        while ($row = mysqli_fetch_assoc($ratingDist)) {
            $ratings[$row['rating_level']] = $row['count'];
        }
        ?>
    };
    new Chart(ratingCtx, {
        type: 'bar',
        data: {
            labels: ['1 Star', '2 Stars', '3 Stars', '4 Stars', '5 Stars'],
            datasets: [{
                label: 'Number of Reviews',
                data: [<?php echo implode(',', $ratings); ?>],
                backgroundColor: '#fbbf24'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    
    // Monthly Trend Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: [
                <?php
                mysqli_data_seek($monthlyTrend, 0);
                $months = [];
                $counts = [];
                $happyData = [];
                $sadData = [];
                $neutralData = [];
                while ($row = mysqli_fetch_assoc($monthlyTrend)) {
                    $months[] = "'" . date('M Y', strtotime($row['month'] . '-01')) . "'";
                    $counts[] = $row['review_count'];
                    $happyData[] = $row['happy'];
                    $sadData[] = $row['sad'];
                    $neutralData[] = $row['neutral'];
                }
                echo implode(',', $months);
                ?>
            ],
            datasets: [
                {
                    label: 'Happy Reviews',
                    data: [<?php echo implode(',', $happyData); ?>],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Sad Reviews',
                    data: [<?php echo implode(',', $sadData); ?>],
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Neutral Reviews',
                    data: [<?php echo implode(',', $neutralData); ?>],
                    borderColor: '#6b7280',
                    backgroundColor: 'rgba(107, 114, 128, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
    </script>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
