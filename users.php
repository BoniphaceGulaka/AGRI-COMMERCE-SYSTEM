<?php
define('ABSPATH', true);
require_once '../includes/admin-header.php';

$activeTab = $_GET['tab'] ?? 'all';
$pageTitle = $activeTab == 'farmers' ? 'Manage Farmers' : 'Manage Users';

// Handle user deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $userId = (int)$_GET['delete'];
    // Prevent deleting own account
    if ($userId != getSession('user_id')) {
        delete('users', 'id = ?', [$userId]);
        $_SESSION['flash_message'] = 'User deleted successfully.';
        $_SESSION['flash_type'] = 'success';
    }
    header('Location: users.php?tab=' . $activeTab);
    exit;
}

// Fetch users based on tab
if ($activeTab == 'farmers') {
    $users = fetchAll("
        SELECT u.id, u.email, u.first_name, u.last_name, u.phone, u.created_at, u.is_active,
               f.farm_name, f.verification_status
        FROM users u
        JOIN farmers f ON u.id = f.user_id
        ORDER BY u.created_at DESC
    ");
} elseif ($activeTab == 'buyers') {
    $users = fetchAll("
        SELECT u.id, u.email, u.first_name, u.last_name, u.phone, u.created_at, u.is_active
        FROM users u
        WHERE u.user_type = 'buyer'
        ORDER BY u.created_at DESC
    ");
} elseif ($activeTab == 'admins') {
    $users = fetchAll("
        SELECT u.id, u.email, u.first_name, u.last_name, u.phone, u.created_at, u.is_active
        FROM users u
        WHERE u.user_type = 'admin'
        ORDER BY u.created_at DESC
    ");
} else {
    // All users (except maybe hide own?)
    $users = fetchAll("
        SELECT u.id, u.email, u.first_name, u.last_name, u.phone, u.user_type, u.created_at, u.is_active,
               f.farm_name, f.verification_status
        FROM users u
        LEFT JOIN farmers f ON u.id = f.user_id
        ORDER BY u.created_at DESC
    ");
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $pageTitle; ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="add-user.php" class="btn btn-sm btn-success">
            <i class="bi bi-plus-circle"></i> Add New User
        </a>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?php echo $activeTab == 'all' ? 'active' : ''; ?>" href="users.php?tab=all">All Users</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $activeTab == 'farmers' ? 'active' : ''; ?>" href="users.php?tab=farmers">Farmers</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $activeTab == 'buyers' ? 'active' : ''; ?>" href="users.php?tab=buyers">Buyers</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $activeTab == 'admins' ? 'active' : ''; ?>" href="users.php?tab=admins">Admins</a>
    </li>
</ul>

<!-- Search & Filter -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="input-group">
            <input type="text" id="searchInput" class="form-control" placeholder="Search users...">
            <button class="btn btn-outline-success" type="button" onclick="searchUsers()">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>
    <div class="col-md-6 text-md-end">
        <span class="text-muted">Total: <?php echo count($users); ?> users</span>
    </div>
</div>

<!-- Users Table -->
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <?php if ($activeTab == 'farmers' || $activeTab == 'all'): ?>
                            <th>Farm Name</th>
                            <th>Verification</th>
                        <?php endif; ?>
                        <?php if ($activeTab == 'all'): ?>
                            <th>Type</th>
                        <?php endif; ?>
                        <th>Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>#<?php echo $user['id']; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'] . ' ' . $user['last_name']); ?>&background=28a745&color=fff" 
                                     alt="User" class="rounded-circle me-2" width="32" height="32">
                                <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                        
                        <?php if ($activeTab == 'farmers' || $activeTab == 'all'): ?>
                            <td><?php echo htmlspecialchars($user['farm_name'] ?? '-'); ?></td>
                            <td>
                                <?php if (isset($user['verification_status'])): ?>
                                    <span class="badge bg-<?php 
                                        echo $user['verification_status'] == 'verified' ? 'success' : 
                                            ($user['verification_status'] == 'pending' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php echo ucfirst($user['verification_status']); ?>
                                    </span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>

                        <?php if ($activeTab == 'all'): ?>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $user['user_type'] == 'admin' ? 'danger' : 
                                        ($user['user_type'] == 'farmer' ? 'success' : 'info'); 
                                ?>">
                                    <?php echo ucfirst($user['user_type']); ?>
                                </span>
                            </td>
                        <?php endif; ?>

                        <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'secondary'; ?>">
                                <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($user['id'] != getSession('user_id')): ?>
                                <a href="?tab=<?php echo $activeTab; ?>&delete=<?php echo $user['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Are you sure you want to delete this user?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function searchUsers() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let rows = document.querySelectorAll('#usersTable tbody tr');
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(input) ? '' : 'none';
    });
}
</script>

<?php
require_once '../includes/admin-footer.php';
?>