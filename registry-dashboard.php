<?php
require 'includes/db.php';
require 'includes/auth.php';

// Check if user is from registry department
function checkRegistryAuth() {
    checkAuth();
    if (!isset($_SESSION['department']) || $_SESSION['department'] !== 'registry') {
        header('Location: view-mails.php?error=not_registry');
        exit;
    }
}

checkRegistryAuth();

// Get mails that need processing by registry
$query = "SELECT m.*, d.name as department_name, u.email as sender_email,
          TIMESTAMPDIFF(HOUR, m.received_at, NOW()) as hours_since_received
          FROM mails m 
          LEFT JOIN departments d ON m.department_id = d.id
          LEFT JOIN users u ON m.sender_id = u.id
          WHERE (m.status = 'new' OR m.leader_action IS NOT NULL) 
          AND m.registry_processed = 0
          ORDER BY 
            CASE 
                WHEN m.leader_action IS NOT NULL THEN 0
                ELSE 1
            END,
            m.received_at DESC";

$stmt = $pdo->query($query);
$mails = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mail_id']) && isset($_POST['summary']) && isset($_POST['forward_to'])) {
        $mailId = $_POST['mail_id'];
        $summary = $_POST['summary'];
        $forwardTo = $_POST['forward_to'];
        $action = $_POST['action'] ?? null;
        
        try {
            $pdo->beginTransaction();
            
            // Update mail status and add summary
            $stmt = $pdo->prepare("
                UPDATE mails 
                SET summary = ?, 
                    status = ?, 
                    registry_processed = 1,
                    forward_department_id = ?,
                    processed_at = NOW()
                WHERE id = ?
            ");
            
            $status = 'summarized';
            if ($action === 'forward') {
                $status = 'forwarded';
            }
            
            $stmt->execute([$summary, $status, $forwardTo, $mailId]);
            
            // Add to mail_history
            $stmt = $pdo->prepare("
                INSERT INTO mail_history (mail_id, action, department_id, comments, created_at)
                VALUES (?, ?, ?, ?, NOW())
            ");
            
            $comments = "Processed by Registry Department";
            if ($action === 'forward') {
                $comments .= " and forwarded to department";
            }
            
            $stmt->execute([$mailId, $action ?? 'summarize', $forwardTo, $comments]);
            
            $pdo->commit();
            header('Location: registry-dashboard.php?success=true');
            exit;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error processing mail: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">📋 Registry Department Dashboard</h3>
                </div>
                
                <div class="card-body">
                    <ul class="nav nav-tabs" id="mailTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="new-tab" data-bs-toggle="tab" href="#new" role="tab">
                                New Mails
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="leader-tab" data-bs-toggle="tab" href="#leader" role="tab">
                                Leader Actioned
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content mt-3" id="mailTabsContent">
                        <div class="tab-pane fade show active" id="new" role="tabpanel">
                            <?php foreach ($mails as $mail): ?>
                                <?php if ($mail['leader_action'] === null): ?>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo htmlspecialchars($mail['subject']); ?></h5>
                                            <div class="meta-info text-muted mb-3">
                                                From: <?php echo htmlspecialchars($mail['sender_name']); ?> 
                                                (<?php echo htmlspecialchars($mail['sender_email']); ?>)
                                                <br>
                                                Received: <?php echo date('Y-m-d H:i', strtotime($mail['received_at'])); ?>
                                            </div>
                                            
                                            <form action="" method="POST" class="summarize-form">
                                                <input type="hidden" name="mail_id" value="<?php echo $mail['id']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Mail Content</label>
                                                    <div class="border p-3 bg-light">
                                                        <?php echo nl2br(htmlspecialchars($mail['content'])); ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Summary</label>
                                                    <textarea name="summary" class="form-control" rows="4" required></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Forward to Department</label>
                                                    <select name="forward_to" class="form-select">
                                                        <option value="">-- Select Department --</option>
                                                        <?php 
                                                        $deptStmt = $pdo->query("SELECT * FROM departments ORDER BY name");
                                                        while ($dept = $deptStmt->fetch()): 
                                                        ?>
                                                            <option value="<?php echo $dept['id']; ?>">
                                                                <?php echo htmlspecialchars($dept['name']); ?>
                                                            </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="d-flex gap-2">
                                                    <button type="submit" class="btn btn-primary">
                                                        Submit Summary
                                                    </button>
                                                    <button type="submit" name="action" value="forward" class="btn btn-success">
                                                        Forward to Department
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="tab-pane fade" id="leader" role="tabpanel">
                            <?php foreach ($mails as $mail): ?>
                                <?php if ($mail['leader_action'] !== null): ?>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo htmlspecialchars($mail['subject']); ?></h5>
                                            <div class="meta-info text-muted mb-3">
                                                From: <?php echo htmlspecialchars($mail['sender_name']); ?>
                                                <br>
                                                Leader Action: 
                                                <span class="badge bg-<?php 
                                                    echo match($mail['leader_action']) {
                                                        'Approved' => 'success',
                                                        'Rejected' => 'danger',
                                                        'Follow Up' => 'warning',
                                                        default => 'secondary'
                                                    };
                                                ?>">
                                                    <?php echo htmlspecialchars($mail['leader_action']); ?>
                                                </span>
                                            </div>
                                            
                                            <form action="" method="POST" class="forward-form">
                                                <input type="hidden" name="mail_id" value="<?php echo $mail['id']; ?>">
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Current Summary</label>
                                                    <div class="border p-3 bg-light">
                                                        <?php echo nl2br(htmlspecialchars($mail['summary'])); ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Leader's Comments</label>
                                                    <div class="border p-3 bg-light">
                                                        <?php echo nl2br(htmlspecialchars($mail['leader_comments'] ?? 'No comments')); ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Forward to Department</label>
                                                    <select name="forward_to" class="form-select" required>
                                                        <option value="">-- Select Department --</option>
                                                        <?php 
                                                        $deptStmt = $pdo->query("SELECT * FROM departments ORDER BY name");
                                                        while ($dept = $deptStmt->fetch()): 
                                                        ?>
                                                            <option value="<?php echo $dept['id']; ?>">
                                                                <?php echo htmlspecialchars($dept['name']); ?>
                                                            </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>
                                                
                                                <button type="submit" name="action" value="forward" class="btn btn-success">
                                                    Forward to Department
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
