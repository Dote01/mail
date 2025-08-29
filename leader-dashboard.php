<?php
// Start session at the very beginning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'includes/db.php';
require 'includes/auth.php';

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Debug information
if (isset($_SESSION)) {
    error_log("Session data: " . print_r($_SESSION, true));
}

// Check authentication
checkLeaderAuth();

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Fetch summarized mails that need leader's attention
$search = isset($_GET['search']) ? $_GET['search'] : '';
$dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$filterPurpose = isset($_GET['filter_purpose']) ? $_GET['filter_purpose'] : '';
$filterDepartment = isset($_GET['filter_department']) ? $_GET['filter_department'] : '';

// Base query for summarized mails
$query = "SELECT m.*, 
                 d.name as department_name,
                 TIMESTAMPDIFF(HOUR, m.received_at, NOW()) as hours_since_received
          FROM mails m 
          LEFT JOIN departments d ON m.department_id = d.id
          WHERE m.status = 'summarized'";
$params = [];

if (!empty($search)) {
    $query .= " AND (m.subject LIKE ? OR m.sender_name LIKE ? OR m.summary LIKE ? OR m.sender_email LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
}

if (!empty($dateFrom)) {
    $query .= " AND DATE(m.received_at) >= ?";
    $params[] = $dateFrom;
}

if (!empty($dateTo)) {
    $query .= " AND DATE(m.received_at) <= ?";
    $params[] = $dateTo;
}

if (!empty($filterPurpose)) {
    $query .= " AND m.purpose = ?";
    $params[] = $filterPurpose;
}

if (!empty($filterDepartment)) {
    $query .= " AND m.department_id = ?";
    $params[] = $filterDepartment;
}

// Order by received date, most recent first
$query .= " ORDER BY m.received_at DESC";

// Execute the query
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$mails = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle mail download
if (isset($_GET['download']) && is_numeric($_GET['download'])) {
    $mailId = $_GET['download'];
    $stmt = $pdo->prepare("SELECT * FROM mails WHERE id = ?");
    $stmt->execute([$mailId]);
    $mail = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($mail) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="mail_' . $mailId . '.pdf"');
        echo $mail['content']; // Assuming the content is stored in PDF format
        exit;
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">📬 Leader Dashboard – Review Summarized Mails</h3>
                </div>
                
                <!-- Search and Filter Section -->
                <div class="card-body border-bottom">
                    <form method="GET" class="row g-3">
                        <!-- Search Bar -->
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Search in subject, sender, or summary..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                        </div>

                        <!-- Date Range -->
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text">Date Range</span>
                                <input type="date" class="form-control" name="date_from" 
                                       value="<?php echo htmlspecialchars($dateFrom); ?>">
                                <span class="input-group-text">to</span>
                                <input type="date" class="form-control" name="date_to" 
                                       value="<?php echo htmlspecialchars($dateTo); ?>">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Apply Filters
                            </button>
                            <a href="leader-dashboard.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>

                        <!-- Additional Filters -->
                        <div class="col-md-3">
                            <select class="form-select" name="filter_purpose">
                                <option value="">All Purposes</option>
                                <option value="Action" <?php echo $filterPurpose === 'Action' ? 'selected' : ''; ?>>Action Required</option>
                                <option value="Information" <?php echo $filterPurpose === 'Information' ? 'selected' : ''; ?>>Information Only</option>
                                <option value="record" <?php echo $filterPurpose === 'record' ? 'selected' : ''; ?>>Record</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select class="form-select" name="filter_department">
                                <option value="">All Departments</option>
                                <?php 
                                // Get list of departments
                                $deptStmt = $pdo->query("SELECT id, name FROM departments ORDER BY name");
                                while ($dept = $deptStmt->fetch(PDO::FETCH_ASSOC)): 
                                ?>
                                    <option value="<?php echo $dept['id']; ?>" 
                                            <?php echo $filterDepartment == $dept['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <button type="button" class="btn btn-success" onclick="exportToExcel()">
                                <i class="fas fa-file-excel"></i> Export Results
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <a href="view-mails.php" class="btn btn-outline-secondary">📋 View All Mails</a>
                        <a href="submit-mail.php" class="btn btn-outline-success">+ Submit New Mail</a>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        Found <?php echo count($mails); ?> summarized mail(s) <?php 
                        echo !empty($search) ? ' matching your search' : ''; ?>
                    </div>

                    <?php if (empty($mails)): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-circle"></i>
                            No summarized mails found. All mails have been processed or no mails match your search criteria.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="mailsTable">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>From</th>
                                        <th>Subject & Summary</th>
                                        <th>Purpose</th>
                                        <th>Department</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mails as $mail): ?>
                                        <tr>
                                            <td>
                                                <div><?php echo date('Y-m-d', strtotime($mail['received_at'])); ?></div>
                                                <small class="text-muted">
                                                    <?php
                                                    $hours = $mail['hours_since_received'];
                                                    echo $hours < 24 ? 
                                                         "$hours hours ago" : 
                                                         floor($hours/24) . " days ago";
                                                    ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div><?php echo htmlspecialchars($mail['sender_name']); ?></div>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars($mail['sender_email']); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($mail['subject']); ?></strong>
                                                <div class="text-muted small mt-1">
                                                    <?php 
                                                    $summary = $mail['summary'];
                                                    echo strlen($summary) > 100 ? 
                                                         htmlspecialchars(substr($summary, 0, 100)) . '...' : 
                                                         htmlspecialchars($summary);
                                                    ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $mail['purpose'] === 'Action' ? 'danger' : 
                                                         ($mail['purpose'] === 'Information' ? 'info' : 'secondary'); 
                                                    ?>">
                                                    <?php echo htmlspecialchars($mail['purpose']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($mail['department_name'] ?? 'N/A'); ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="view-mail-details.php?id=<?php echo $mail['id']; ?>" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <?php if ($mail['attachment']): ?>
                                                        <a href="download.php?id=<?php echo $mail['id']; ?>" 
                                                           class="btn btn-sm btn-success">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <button type="button" 
                                                            class="btn btn-sm btn-primary"
                                                            onclick="openActionModal(<?php echo $mail['id']; ?>)">
                                                        <i class="fas fa-check-circle"></i> Make Decision
                                                    </button>
                                                </div>
                                                <?php if ($mail['leader_action']): ?>
                                                    <div class="mt-2">
                                                        <span class="badge bg-<?php 
                                                            echo match($mail['leader_action']) {
                                                                'Approved' => 'success',
                                                                'Rejected' => 'danger',
                                                                'Action' => 'warning',
                                                                'Information' => 'info',
                                                                'Record' => 'secondary',
                                                                default => 'secondary'
                                                            };
                                                        ?>">
                                                            <?php echo htmlspecialchars($mail['leader_action']); ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Excel Export functionality -->
<script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
<script>
function downloadSummary(mailId) {
    window.location.href = `download-summary.php?id=${mailId}`;
}

function exportToExcel() {
    const table = document.getElementById('mailsTable');
    const ws = XLSX.utils.table_to_sheet(table);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Summarized Mails');
    XLSX.writeFile(wb, `summarized_mails_${new Date().toISOString().split('T')[0]}.xlsx`);
}
</script>

<?php include 'includes/footer.php'; ?>
