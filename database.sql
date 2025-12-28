-- Glassdoor-Style Review Platform Database Schema

CREATE DATABASE IF NOT EXISTS glassdoor_reviews CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE glassdoor_reviews;

-- Companies Table
CREATE TABLE IF NOT EXISTS companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    logo VARCHAR(255) DEFAULT NULL,
    description TEXT,
    website VARCHAR(255),
    industry VARCHAR(100),
    company_size VARCHAR(50),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    pros TEXT,
    cons TEXT,
    rating DECIMAL(2,1) NOT NULL CHECK (rating >= 1 AND rating <= 5),
    sentiment ENUM('happy', 'sad', 'neutral') DEFAULT 'neutral',
    author_name VARCHAR(100) DEFAULT 'Anonymous',
    job_title VARCHAR(100),
    employment_status ENUM('current', 'former') DEFAULT 'current',
    is_verified TINYINT(1) DEFAULT 0,
    is_demo TINYINT(1) DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
    ceo_approval ENUM('approve', 'disapprove', 'neutral') DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    INDEX idx_company (company_id),
    INDEX idx_rating (rating),
    INDEX idx_sentiment (sentiment),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comments Table
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    review_id INT NOT NULL,
    comment_text TEXT NOT NULL,
    sentiment ENUM('happy', 'sad', 'neutral') DEFAULT 'neutral',
    author_name VARCHAR(100) DEFAULT 'Anonymous',
    is_demo TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE,
    INDEX idx_review (review_id),
    INDEX idx_sentiment (sentiment),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity Logs Table
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(100) NOT NULL,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user (user),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Sample Companies
INSERT INTO companies (name, slug, description, industry, company_size, status) VALUES
('TechCorp Solutions', 'techcorp-solutions', 'Leading technology solutions provider specializing in cloud computing and enterprise software.', 'Technology', '1000-5000', 'active'),
('Global Finance Inc', 'global-finance-inc', 'International financial services company offering banking and investment solutions.', 'Finance', '5000-10000', 'active'),
('HealthCare Plus', 'healthcare-plus', 'Comprehensive healthcare services provider with state-of-the-art facilities.', 'Healthcare', '500-1000', 'active'),
('EduLearn Academy', 'edulearn-academy', 'Online education platform providing courses and certifications.', 'Education', '100-500', 'active'),
('RetailMart Corp', 'retailmart-corp', 'Large retail chain with stores nationwide offering diverse products.', 'Retail', '10000+', 'active'),
('Creative Studios', 'creative-studios', 'Digital marketing and creative agency serving global brands.', 'Marketing', '50-100', 'active'),
('AutoDrive Motors', 'autodrive-motors', 'Innovative automotive manufacturer focusing on electric vehicles.', 'Automotive', '5000-10000', 'active'),
('FoodDelight Restaurants', 'fooddelight-restaurants', 'Popular restaurant chain known for quality food and service.', 'Food & Beverage', '1000-5000', 'active');

-- Insert Sample Reviews for TechCorp Solutions
INSERT INTO reviews (company_id, title, body, pros, cons, rating, sentiment, author_name, job_title, employment_status, is_verified, is_demo, status) VALUES
(1, 'Great place to grow your career', 'I have been working at TechCorp for 3 years now and it has been an amazing journey. The company culture is fantastic, and there are plenty of opportunities for professional development.', 'Excellent work-life balance, competitive salary, great benefits package', 'Sometimes projects can be rushed near deadlines', 4.5, 'happy', 'John Doe', 'Software Engineer', 'current', 1, 0, 'approved'),
(1, 'Good company but needs improvement', 'TechCorp has potential but management could be more transparent about company decisions. The work itself is interesting and challenging.', 'Interesting projects, smart colleagues, modern tech stack', 'Lack of communication from upper management, limited remote work options', 3.5, 'neutral', 'Jane Smith', 'Product Manager', 'former', 1, 0, 'approved'),
(1, 'Excellent benefits and culture', 'One of the best companies I have worked for. The benefits are comprehensive and the team is very supportive. Management truly cares about employee wellbeing.', 'Outstanding benefits, supportive team, career growth opportunities', 'Office location could be better', 5.0, 'happy', 'Mike Johnson', 'Senior Developer', 'current', 1, 0, 'approved');

-- Insert Sample Reviews for Global Finance Inc
INSERT INTO reviews (company_id, title, body, pros, cons, rating, sentiment, author_name, job_title, employment_status, is_verified, is_demo, status) VALUES
(2, 'Solid company with good pay', 'Global Finance offers competitive compensation and the work is stable. Good place to build a long-term career in finance.', 'Excellent compensation, job security, professional environment', 'Work can be repetitive, slow promotion process', 4.0, 'happy', 'Sarah Williams', 'Financial Analyst', 'current', 1, 0, 'approved'),
(2, 'Not what I expected', 'The interview process was great but the actual work environment is very different. Long hours and high pressure are the norm here.', 'Good salary, prestigious company name', 'Very long hours, high stress, poor work-life balance', 2.5, 'sad', 'Robert Brown', 'Investment Banker', 'former', 1, 0, 'approved');

-- Insert Sample Comments
INSERT INTO comments (review_id, comment_text, sentiment, author_name, is_demo) VALUES
(1, 'I completely agree! TechCorp has been great for my career growth as well.', 'happy', 'Alex Turner', 0),
(1, 'The professional development opportunities are indeed excellent here.', 'happy', 'Emily Davis', 0),
(2, 'I had similar experiences with management communication. Hope they improve.', 'neutral', 'Chris Martin', 0),
(5, 'This is concerning. Was this a specific department or company-wide issue?', 'neutral', 'Lisa Anderson', 0);
