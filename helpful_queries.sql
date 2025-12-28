-- Helpful SQL Queries for Glassdoor Platform
-- Run these in phpMyAdmin SQL tab as needed

-- ============================================
-- STATISTICS QUERIES
-- ============================================

-- Get overall platform statistics
SELECT 
    (SELECT COUNT(*) FROM companies WHERE status = 'active') as active_companies,
    (SELECT COUNT(*) FROM reviews WHERE status = 'approved') as approved_reviews,
    (SELECT COUNT(*) FROM reviews WHERE status = 'pending') as pending_reviews,
    (SELECT COUNT(*) FROM comments) as total_comments,
    (SELECT ROUND(AVG(rating), 2) FROM reviews WHERE status = 'approved') as avg_rating;

-- Get top 10 companies by review count
SELECT 
    c.name, 
    c.slug,
    COUNT(r.id) as review_count,
    ROUND(AVG(r.rating), 2) as avg_rating
FROM companies c
LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
GROUP BY c.id
ORDER BY review_count DESC, avg_rating DESC
LIMIT 10;

-- Get sentiment distribution
SELECT 
    sentiment,
    COUNT(*) as count,
    ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM reviews WHERE status = 'approved'), 2) as percentage
FROM reviews 
WHERE status = 'approved'
GROUP BY sentiment;

-- Get rating distribution
SELECT 
    FLOOR(rating) as rating_level,
    COUNT(*) as count
FROM reviews 
WHERE status = 'approved'
GROUP BY rating_level
ORDER BY rating_level DESC;

-- ============================================
-- DATA QUALITY QUERIES
-- ============================================

-- Find companies without reviews
SELECT c.id, c.name, c.slug, c.created_at
FROM companies c
LEFT JOIN reviews r ON c.id = r.company_id
WHERE r.id IS NULL AND c.status = 'active';

-- Find reviews without comments
SELECT r.id, r.title, c.name as company_name, r.created_at
FROM reviews r
JOIN companies c ON r.company_id = c.id
LEFT JOIN comments cm ON r.id = cm.review_id
WHERE cm.id IS NULL AND r.status = 'approved'
ORDER BY r.created_at DESC
LIMIT 20;

-- Find duplicate company names
SELECT name, COUNT(*) as count
FROM companies
GROUP BY name
HAVING count > 1;

-- ============================================
-- CLEANUP QUERIES
-- ============================================

-- Delete all demo reviews (BE CAREFUL!)
-- DELETE FROM reviews WHERE is_demo = 1;

-- Delete all demo comments (BE CAREFUL!)
-- DELETE FROM comments WHERE is_demo = 1;

-- Delete rejected reviews older than 30 days (BE CAREFUL!)
-- DELETE FROM reviews 
-- WHERE status = 'rejected' 
-- AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);

-- Delete activity logs older than 90 days (BE CAREFUL!)
-- DELETE FROM activity_logs 
-- WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);

-- ============================================
-- BULK UPDATE QUERIES
-- ============================================

-- Approve all pending reviews from a specific company
-- UPDATE reviews 
-- SET status = 'approved' 
-- WHERE company_id = 1 AND status = 'pending';

-- Mark all unverified reviews as demo
-- UPDATE reviews 
-- SET is_demo = 1 
-- WHERE is_verified = 0;

-- Change sentiment for reviews based on rating
-- UPDATE reviews 
-- SET sentiment = CASE 
--     WHEN rating >= 4 THEN 'happy'
--     WHEN rating <= 2 THEN 'sad'
--     ELSE 'neutral'
-- END;

-- ============================================
-- ADVANCED ANALYTICS
-- ============================================

-- Get monthly review trends (last 6 months)
SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as review_count,
    ROUND(AVG(rating), 2) as avg_rating
FROM reviews 
WHERE status = 'approved'
AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
GROUP BY month
ORDER BY month DESC;

-- Get employee sentiment by company
SELECT 
    c.name as company,
    SUM(CASE WHEN r.sentiment = 'happy' THEN 1 ELSE 0 END) as happy_count,
    SUM(CASE WHEN r.sentiment = 'neutral' THEN 1 ELSE 0 END) as neutral_count,
    SUM(CASE WHEN r.sentiment = 'sad' THEN 1 ELSE 0 END) as sad_count,
    COUNT(r.id) as total_reviews
FROM companies c
LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
WHERE c.status = 'active'
GROUP BY c.id
HAVING total_reviews > 0
ORDER BY happy_count DESC;

-- Get most active reviewers
SELECT 
    author_name,
    COUNT(*) as review_count,
    ROUND(AVG(rating), 2) as avg_rating_given
FROM reviews
WHERE status = 'approved' AND author_name != 'Anonymous'
GROUP BY author_name
HAVING review_count > 1
ORDER BY review_count DESC
LIMIT 10;

-- Get most commented reviews
SELECT 
    r.id,
    r.title,
    c.name as company,
    COUNT(cm.id) as comment_count,
    r.rating
FROM reviews r
JOIN companies c ON r.company_id = c.id
LEFT JOIN comments cm ON r.id = cm.review_id
WHERE r.status = 'approved'
GROUP BY r.id
HAVING comment_count > 0
ORDER BY comment_count DESC
LIMIT 10;

-- ============================================
-- DATA INTEGRITY CHECKS
-- ============================================

-- Check for orphaned reviews (company deleted)
SELECT COUNT(*) as orphaned_reviews
FROM reviews r
LEFT JOIN companies c ON r.company_id = c.id
WHERE c.id IS NULL;

-- Check for orphaned comments (review deleted)
SELECT COUNT(*) as orphaned_comments
FROM comments cm
LEFT JOIN reviews r ON cm.review_id = r.id
WHERE r.id IS NULL;

-- Check for invalid ratings (should be between 1-5)
SELECT id, title, rating
FROM reviews
WHERE rating < 1 OR rating > 5;

-- Check for invalid sentiments
SELECT id, title, sentiment
FROM reviews
WHERE sentiment NOT IN ('happy', 'sad', 'neutral');

-- ============================================
-- EXPORT QUERIES
-- ============================================

-- Export all reviews for a company (for Excel/CSV export)
SELECT 
    r.id,
    r.title,
    r.body,
    r.rating,
    r.sentiment,
    r.author_name,
    r.job_title,
    r.employment_status,
    r.is_verified,
    r.created_at,
    (SELECT COUNT(*) FROM comments WHERE review_id = r.id) as comment_count
FROM reviews r
WHERE r.company_id = 1  -- Change this ID
AND r.status = 'approved'
ORDER BY r.created_at DESC;

-- Export company summary report
SELECT 
    c.id,
    c.name,
    c.industry,
    c.company_size,
    COUNT(r.id) as total_reviews,
    ROUND(AVG(r.rating), 2) as avg_rating,
    SUM(CASE WHEN r.sentiment = 'happy' THEN 1 ELSE 0 END) as happy_reviews,
    SUM(CASE WHEN r.sentiment = 'sad' THEN 1 ELSE 0 END) as sad_reviews,
    SUM(CASE WHEN r.sentiment = 'neutral' THEN 1 ELSE 0 END) as neutral_reviews
FROM companies c
LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
WHERE c.status = 'active'
GROUP BY c.id
ORDER BY total_reviews DESC;

-- ============================================
-- RESET/TESTING QUERIES
-- ============================================

-- DANGER: Reset all reviews to demo (FOR TESTING ONLY!)
-- UPDATE reviews SET is_demo = 1;

-- DANGER: Delete ALL demo data (FOR TESTING ONLY!)
-- DELETE FROM comments WHERE is_demo = 1;
-- DELETE FROM reviews WHERE is_demo = 1;

-- DANGER: Reset database to fresh install (FOR TESTING ONLY!)
-- This will delete ALL data and reimport from database.sql
-- DROP DATABASE IF EXISTS glassdoor_reviews;
-- Then reimport database.sql

-- ============================================
-- PERFORMANCE OPTIMIZATION
-- ============================================

-- Rebuild indexes (if slow queries)
-- ALTER TABLE reviews DROP INDEX idx_company;
-- ALTER TABLE reviews ADD INDEX idx_company (company_id);
-- 
-- ALTER TABLE reviews DROP INDEX idx_rating;
-- ALTER TABLE reviews ADD INDEX idx_rating (rating);
-- 
-- ALTER TABLE reviews DROP INDEX idx_sentiment;
-- ALTER TABLE reviews ADD INDEX idx_sentiment (sentiment);

-- Analyze tables for optimization
ANALYZE TABLE companies;
ANALYZE TABLE reviews;
ANALYZE TABLE comments;
ANALYZE TABLE activity_logs;

-- Check table sizes
SELECT 
    table_name AS 'Table',
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.TABLES
WHERE table_schema = 'glassdoor_reviews'
ORDER BY (data_length + index_length) DESC;

-- ============================================
-- BACKUP QUERIES
-- ============================================

-- Get company count by status (before backup)
SELECT status, COUNT(*) as count FROM companies GROUP BY status;

-- Get review count by status (before backup)
SELECT status, COUNT(*) as count FROM reviews GROUP BY status;

-- Get total comment count (before backup)
SELECT COUNT(*) as total_comments FROM comments;

-- ============================================
-- NOTES
-- ============================================

-- Always backup before running DELETE/UPDATE queries!
-- Test queries on a copy of the database first
-- Uncomment (remove --) only the queries you want to run
-- Some queries marked as "BE CAREFUL!" or "DANGER" can delete data
-- Export results using phpMyAdmin's export feature
