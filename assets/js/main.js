// Main JavaScript for Glassdoor Platform

// Search Autocomplete
document.addEventListener('DOMContentLoaded', function() {
    const searchBox = document.getElementById('searchBox');
    const searchSuggestions = document.getElementById('searchSuggestions');
    
    if (searchBox) {
        let searchTimeout;
        
        searchBox.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length < 2) {
                searchSuggestions.classList.remove('active');
                return;
            }
            
            searchTimeout = setTimeout(() => {
                fetch(`search.php?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        displaySearchSuggestions(data);
                    })
                    .catch(error => console.error('Search error:', error));
            }, 300);
        });
        
        // Close suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchBox.contains(e.target) && !searchSuggestions.contains(e.target)) {
                searchSuggestions.classList.remove('active');
            }
        });
    }
});

function displaySearchSuggestions(companies) {
    const searchSuggestions = document.getElementById('searchSuggestions');
    
    if (companies.length === 0) {
        searchSuggestions.innerHTML = '<div class="suggestion-item">No companies found</div>';
        searchSuggestions.classList.add('active');
        return;
    }
    
    let html = '';
    companies.forEach(company => {
        html += `
            <a href="company.php?slug=${company.slug}" class="suggestion-item">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 40px; height: 40px; background: #f3f4f6; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #0caa41;">
                        ${company.name.charAt(0)}
                    </div>
                    <div>
                        <div style="font-weight: 600;">${company.name}</div>
                        <div style="font-size: 0.875rem; color: #6b7280;">${company.review_count || 0} reviews • ${company.avg_rating || 'N/A'} ★</div>
                    </div>
                </div>
            </a>
        `;
    });
    
    searchSuggestions.innerHTML = html;
    searchSuggestions.classList.add('active');
}

// Read More / Read Less Toggle
function toggleReadMore(element) {
    const reviewBody = element.previousElementSibling;
    reviewBody.classList.toggle('collapsed');
    element.textContent = reviewBody.classList.contains('collapsed') ? 'Read more' : 'Read less';
}

// Filter Reviews
function filterReviews() {
    const sentiment = document.querySelector('input[name="sentiment"]:checked')?.value || 'all';
    const sort = document.getElementById('sortReviews')?.value || 'recent';
    const urlParams = new URLSearchParams(window.location.search);
    const slug = urlParams.get('slug');
    
    let url = `company.php?slug=${slug}`;
    if (sentiment !== 'all') url += `&sentiment=${sentiment}`;
    if (sort !== 'recent') url += `&sort=${sort}`;
    
    window.location.href = url;
}

// Modal Functions
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
});

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.style.borderColor = '#ef4444';
        } else {
            input.style.borderColor = '#e0e0e0';
        }
    });
    
    return isValid;
}

// File Upload Preview
function previewFile(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);
    
    if (file && preview) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (file.type.startsWith('image/')) {
                preview.innerHTML = `<img src="${e.target.result}" style="max-width: 200px; max-height: 200px; border-radius: 8px;">`;
            } else {
                preview.innerHTML = `<p>File selected: ${file.name}</p>`;
            }
        };
        reader.readAsDataURL(file);
    }
}

// Bulk Import Preview
function previewBulkImport(input) {
    const file = input.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('file', file);
    formData.append('action', 'preview');
    
    fetch('bulk_reviews.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        displayImportPreview(data);
    })
    .catch(error => {
        console.error('Preview error:', error);
        alert('Error previewing file. Please check the format.');
    });
}

function displayImportPreview(data) {
    const previewDiv = document.getElementById('importPreview');
    if (!previewDiv) return;
    
    if (data.error) {
        previewDiv.innerHTML = `<div class="alert alert-error">${data.error}</div>`;
        return;
    }
    
    let html = `
        <div class="alert alert-info">
            Found ${data.total_rows} rows. Showing first 10:
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Title</th>
                        <th>Rating</th>
                        <th>Sentiment</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    data.preview.forEach(row => {
        html += `
            <tr>
                <td>${row.company_slug}</td>
                <td>${row.title}</td>
                <td>${row.rating} ★</td>
                <td><span class="sentiment-badge" style="background: ${getSentimentColor(row.sentiment)}">${row.sentiment}</span></td>
            </tr>
        `;
    });
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    previewDiv.innerHTML = html;
}

function getSentimentColor(sentiment) {
    switch(sentiment.toLowerCase()) {
        case 'happy': return '#10b981';
        case 'sad': return '#ef4444';
        default: return '#6b7280';
    }
}

// Confirm Delete
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}

// Copy to Clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Copied to clipboard!', 'success');
    }).catch(err => {
        console.error('Copy failed:', err);
    });
}

// Show Notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '10000';
    notification.style.minWidth = '300px';
    notification.style.animation = 'slideInRight 0.3s ease-out';
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Loading Spinner
function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'globalLoader';
    loader.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 99999;
    `;
    loader.innerHTML = `
        <div style="background: white; padding: 2rem; border-radius: 12px; text-align: center;">
            <div style="border: 4px solid #f3f4f6; border-top: 4px solid #0caa41; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 0 auto;"></div>
            <p style="margin-top: 1rem; color: #1d1d1d;">Loading...</p>
        </div>
    `;
    
    document.body.appendChild(loader);
}

function hideLoading() {
    const loader = document.getElementById('globalLoader');
    if (loader) loader.remove();
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// ==========================================
// USER FEATURES - Favorites, Bookmarks, Comments
// ==========================================

// Toggle Favorite Company
async function toggleFavorite(companyId) {
    const btn = document.getElementById('favoriteBtn');
    if (!btn) return;
    
    const icon = document.getElementById('favoriteIcon');
    const text = document.getElementById('favoriteText');
    
    try {
        const response = await fetch('api/favorite_company.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=toggle&company_id=${companyId}`
        });
        
        const data = await response.json();
        
        if (data.success) {
            if (data.favorited) {
                icon.textContent = '❤️';
                text.textContent = 'Favorited';
                btn.classList.add('favorited');
            } else {
                icon.textContent = '🤍';
                text.textContent = 'Favorite';
                btn.classList.remove('favorited');
            }
            showToast(data.message);
        } else {
            showToast(data.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('An error occurred', 'error');
    }
}

// Check Favorite Status on Page Load
async function checkFavoriteStatus(companyId) {
    try {
        const response = await fetch('api/favorite_company.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=check&company_id=${companyId}`
        });
        
        const data = await response.json();
        
        if (data.success && data.favorited) {
            const icon = document.getElementById('favoriteIcon');
            const text = document.getElementById('favoriteText');
            const btn = document.getElementById('favoriteBtn');
            
            if (icon) icon.textContent = '❤️';
            if (text) text.textContent = 'Favorited';
            if (btn) btn.classList.add('favorited');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// Toggle Bookmark Review
async function toggleBookmark(reviewId, button) {
    const icon = button.querySelector('.bookmark-icon');
    const text = button.querySelector('.bookmark-text');
    
    try {
        const response = await fetch('api/bookmark_review.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=toggle&review_id=${reviewId}`
        });
        
        const data = await response.json();
        
        if (data.success) {
            if (data.bookmarked) {
                icon.textContent = '📌';
                text.textContent = 'Bookmarked';
                button.classList.add('bookmarked');
            } else {
                icon.textContent = '🔖';
                text.textContent = 'Bookmark';
                button.classList.remove('bookmarked');
            }
            showToast(data.message);
        } else {
            showToast(data.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('An error occurred', 'error');
    }
}

// Check Bookmark Statuses for All Reviews
async function checkBookmarkStatuses() {
    const bookmarkButtons = document.querySelectorAll('.bookmark-btn');
    
    bookmarkButtons.forEach(async (btn) => {
        const reviewId = btn.dataset.reviewId;
        
        try {
            const response = await fetch('api/bookmark_review.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=check&review_id=${reviewId}`
            });
            
            const data = await response.json();
            
            if (data.success && data.bookmarked) {
                const icon = btn.querySelector('.bookmark-icon');
                const text = btn.querySelector('.bookmark-text');
                if (icon) icon.textContent = '📌';
                if (text) text.textContent = 'Bookmarked';
                btn.classList.add('bookmarked');
            }
        } catch (error) {
            console.error('Error:', error);
        }
    });
}

// Add User Comment
async function addUserComment(event, reviewId) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    formData.append('review_id', reviewId);
    
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Posting...';
    
    try {
        const response = await fetch('api/add_comment.php', {
            method: 'POST',
            body: new URLSearchParams(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Comment posted successfully!');
            
            // Find or create comments section
            let commentsSection = form.closest('.review-card').querySelector('.comments-section');
            if (!commentsSection) {
                commentsSection = document.createElement('div');
                commentsSection.className = 'comments-section';
                commentsSection.innerHTML = '<h4 style="margin-bottom: 1rem; color: #5f6368; font-size: 0.875rem; font-weight: 600;">💬 Comments</h4>';
                form.parentNode.insertBefore(commentsSection, form);
            }
            
            // Update comment count
            const commentCount = commentsSection.querySelectorAll('.comment').length + 1;
            const heading = commentsSection.querySelector('h4');
            if (heading) {
                heading.textContent = `💬 ${commentCount} Comment${commentCount !== 1 ? 's' : ''}`;
            }
            
            // Create comment element
            const commentHTML = `
                <div class="comment">
                    <div class="comment-header">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span class="comment-author">${escapeHtml(data.comment.author_name)}</span>
                            ${getSentimentBadgeHTML(data.comment.sentiment)}
                        </div>
                        <span style="font-size: 0.75rem; color: #9ca3af;">just now</span>
                    </div>
                    <p class="comment-text">${escapeHtml(data.comment.comment_text)}</p>
                </div>
            `;
            
            commentsSection.insertAdjacentHTML('beforeend', commentHTML);
            
            // Reset form
            form.reset();
        } else {
            showToast(data.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('An error occurred', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    }
}

// Get Sentiment Badge HTML
function getSentimentBadgeHTML(sentiment) {
    const colors = {
        'happy': '#10b981',
        'sad': '#ef4444',
        'neutral': '#6b7280'
    };
    const text = sentiment.charAt(0).toUpperCase() + sentiment.slice(1);
    return `<span class="sentiment-badge" style="background: ${colors[sentiment]};">${text}</span>`;
}

// Toast Notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#10b981' : '#ef4444'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 9999;
        animation: slideInRight 0.3s ease-out;
        font-weight: 500;
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize tooltips and other UI enhancements
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
    
    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    
    // Initialize user features if on company page
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('slug')) {
        // Check favorite status
        const favoriteBtn = document.getElementById('favoriteBtn');
        if (favoriteBtn) {
            const onclickAttr = favoriteBtn.getAttribute('onclick');
            if (onclickAttr) {
                const companyId = onclickAttr.match(/\d+/);
                if (companyId) {
                    checkFavoriteStatus(companyId[0]);
                }
            }
        }
        
        // Check bookmark statuses
        if (document.querySelectorAll('.bookmark-btn').length > 0) {
            checkBookmarkStatuses();
        }
    }
});
