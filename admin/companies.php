<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$pageTitle = "Manage Companies";
$message = '';
$error = '';

// Handle add/edit company
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $name = sanitize($_POST['name'] ?? '');
        $slug = sanitize($_POST['slug'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $website = sanitize($_POST['website'] ?? '');
        $industry = sanitize($_POST['industry'] ?? '');
        $company_size = sanitize($_POST['company_size'] ?? '');
        $status = sanitize($_POST['status'] ?? 'active');
        
        if (empty($name) || empty($slug)) {
            $error = 'Name and slug are required';
        } else {
            // Handle logo upload
            $logo = '';
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $_FILES['logo']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    $logo = uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['logo']['tmp_name'], UPLOAD_PATH . 'logos/' . $logo);
                }
            }
            
            if ($action === 'add') {
                $stmt = mysqli_prepare($conn, "INSERT INTO companies (name, slug, logo, description, website, industry, company_size, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssssssss", $name, $slug, $logo, $description, $website, $industry, $company_size, $status);
                
                if (mysqli_stmt_execute($stmt)) {
                    $message = 'Company added successfully';
                    logActivity('Company Added', "Added company: {$name}");
                } else {
                    $error = 'Error adding company: ' . mysqli_error($conn);
                }
            } else {
                $id = intval($_POST['id']);
                
                if ($logo) {
                    $stmt = mysqli_prepare($conn, "UPDATE companies SET name=?, slug=?, logo=?, description=?, website=?, industry=?, company_size=?, status=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, "ssssssssi", $name, $slug, $logo, $description, $website, $industry, $company_size, $status, $id);
                } else {
                    $stmt = mysqli_prepare($conn, "UPDATE companies SET name=?, slug=?, description=?, website=?, industry=?, company_size=?, status=? WHERE id=?");
                    mysqli_stmt_bind_param($stmt, "sssssssi", $name, $slug, $description, $website, $industry, $company_size, $status, $id);
                }
                
                if (mysqli_stmt_execute($stmt)) {
                    $message = 'Company updated successfully';
                    logActivity('Company Updated', "Updated company: {$name}");
                } else {
                    $error = 'Error updating company: ' . mysqli_error($conn);
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id']);
        $stmt = mysqli_prepare($conn, "DELETE FROM companies WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Company deleted successfully';
            logActivity('Company Deleted', "Deleted company ID: {$id}");
        } else {
            $error = 'Error deleting company: ' . mysqli_error($conn);
        }
    }
}

// Get companies
$companies = mysqli_query($conn, "
    SELECT c.*, 
           COUNT(r.id) as review_count,
           COALESCE(AVG(r.rating), 0) as avg_rating
    FROM companies c
    LEFT JOIN reviews r ON c.id = r.company_id AND r.status = 'approved'
    GROUP BY c.id
    ORDER BY c.created_at DESC
");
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
            <li><a href="companies.php" class="active">🏢 Companies</a></li>
            <li><a href="reviews.php">⭐ Reviews</a></li>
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
            <h1>Manage Companies</h1>
            <button onclick="openModal('addCompanyModal')" class="btn btn-primary">
                ➕ Add Company
            </button>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="admin-card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Industry</th>
                            <th>Reviews</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($company = mysqli_fetch_assoc($companies)): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <div style="width: 40px; height: 40px; background: #f3f4f6; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #0caa41;">
                                            <?php if ($company['logo']): ?>
                                                <img src="<?php echo SITE_URL; ?>/uploads/logos/<?php echo $company['logo']; ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 6px;">
                                            <?php else: ?>
                                                <?php echo strtoupper(substr($company['name'], 0, 1)); ?>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($company['name']); ?></strong>
                                            <div style="font-size: 0.875rem; color: #9ca3af;"><?php echo htmlspecialchars($company['slug']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($company['industry'] ?? 'N/A'); ?></td>
                                <td><?php echo number_format($company['review_count']); ?></td>
                                <td><?php echo $company['review_count'] > 0 ? number_format($company['avg_rating'], 1) . ' ★' : 'N/A'; ?></td>
                                <td>
                                    <span class="badge" style="background: <?php echo $company['status'] === 'active' ? '#10b981' : '#9ca3af'; ?>; color: white;">
                                        <?php echo ucfirst($company['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="<?php echo SITE_URL; ?>/company.php?slug=<?php echo $company['slug']; ?>" class="btn btn-outline" style="padding: 0.5rem 1rem;">
                                            👁️ View
                                        </a>
                                        <button onclick='editCompany(<?php echo json_encode($company); ?>)' class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                                            ✏️ Edit
                                        </button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirmDelete('Are you sure you want to delete this company and all its reviews?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $company['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">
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
        </div>
    </div>
    
    <!-- Add Company Modal -->
    <div id="addCompanyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Company</h2>
                <span class="modal-close" onclick="closeModal('addCompanyModal')">&times;</span>
            </div>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label for="name">Company Name *</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="slug">Slug * (URL-friendly name)</label>
                    <input type="text" id="slug" name="slug" class="form-control" required placeholder="e.g., techcorp-solutions">
                </div>
                
                <div class="form-group">
                    <label for="logo">Logo</label>
                    <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label for="industry">Industry</label>
                    <input type="text" id="industry" name="industry" class="form-control" placeholder="e.g., Technology">
                </div>
                
                <div class="form-group">
                    <label for="company_size">Company Size</label>
                    <select id="company_size" name="company_size" class="form-control">
                        <option value="">Select size</option>
                        <option value="1-50">1-50</option>
                        <option value="50-100">50-100</option>
                        <option value="100-500">100-500</option>
                        <option value="500-1000">500-1000</option>
                        <option value="1000-5000">1000-5000</option>
                        <option value="5000-10000">5000-10000</option>
                        <option value="10000+">10000+</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="website">Website</label>
                    <input type="url" id="website" name="website" class="form-control" placeholder="https://example.com">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Add Company</button>
            </form>
        </div>
    </div>
    
    <!-- Edit Company Modal -->
    <div id="editCompanyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Company</h2>
                <span class="modal-close" onclick="closeModal('editCompanyModal')">&times;</span>
            </div>
            
            <form method="POST" enctype="multipart/form-data" id="editCompanyForm">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-group">
                    <label for="edit_name">Company Name *</label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_slug">Slug *</label>
                    <input type="text" id="edit_slug" name="slug" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_logo">Logo (leave empty to keep current)</label>
                    <input type="file" id="edit_logo" name="logo" class="form-control" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label for="edit_industry">Industry</label>
                    <input type="text" id="edit_industry" name="industry" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="edit_company_size">Company Size</label>
                    <select id="edit_company_size" name="company_size" class="form-control">
                        <option value="">Select size</option>
                        <option value="1-50">1-50</option>
                        <option value="50-100">50-100</option>
                        <option value="100-500">100-500</option>
                        <option value="500-1000">500-1000</option>
                        <option value="1000-5000">1000-5000</option>
                        <option value="5000-10000">5000-10000</option>
                        <option value="10000+">10000+</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit_website">Website</label>
                    <input type="url" id="edit_website" name="website" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" class="form-control" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_status">Status</label>
                    <select id="edit_status" name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Company</button>
            </form>
        </div>
    </div>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script>
    function editCompany(company) {
        document.getElementById('edit_id').value = company.id;
        document.getElementById('edit_name').value = company.name;
        document.getElementById('edit_slug').value = company.slug;
        document.getElementById('edit_industry').value = company.industry || '';
        document.getElementById('edit_company_size').value = company.company_size || '';
        document.getElementById('edit_website').value = company.website || '';
        document.getElementById('edit_description').value = company.description || '';
        document.getElementById('edit_status').value = company.status;
        openModal('editCompanyModal');
    }
    
    // Auto-generate slug from name
    document.getElementById('name').addEventListener('input', function() {
        const slug = this.value.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        document.getElementById('slug').value = slug;
    });
    </script>
</body>
</html>
