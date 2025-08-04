<?php
if (!isset($_GET['ref'])) {
    header("Location: submit-mail.php");
    exit;
}

$mail_id = htmlspecialchars($_GET['ref']);
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-success">
                <div class="card-header bg-success text-white text-center">
                    <h3 class="mb-0">✅ Mail Submitted Successfully!</h3>
                </div>
                <div class="card-body text-center">
                    <p class="card-text">Thank you for submitting your mail. Our team will review it shortly.</p>

                    <div class="alert alert-success" role="alert">
                        <strong>📌 Your Reference ID: #<?php echo $mail_id; ?></strong>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="submit-mail.php" class="btn btn-primary">🔁 Submit Another Mail</a>
                        <a href="view-mails.php" class="btn btn-outline-secondary">📋 View All Mails</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
