<?php
require __DIR__ . '/db.php';

/*
 * GET  delete.php?id=N  -> shows a confirmation page only (nothing is deleted).
 * POST delete.php       -> performs the deletion after the user confirmed.
 */

$errors  = [];
$student = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = valid_id($_POST['id'] ?? null);

    if (!csrf_valid()) {
        flash_set('error', 'Your session expired. The record was not deleted.');
    } elseif ($id === null) {
        flash_set('error', 'Invalid student id. Nothing was deleted.');
    } else {
        try {
            // Prepared DELETE; the primary key in WHERE removes only the selected record
            $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() === 1) {
                flash_set('success', 'Student record was deleted successfully.');
            } else {
                flash_set('error', 'Student record not found. It may have already been deleted.');
            }
        } catch (PDOException $e) {
            flash_set('error', 'Something went wrong while deleting the record. Please try again.');
        }
    }
    header('Location: index.php');
    exit;
}

// ---- GET: confirmation page ----
$id = valid_id($_GET['id'] ?? null);
if ($id === null) {
    $errors[] = 'Invalid or missing student id.';
} else {
    try {
        $stmt = $pdo->prepare('SELECT id, student_number, first_name, last_name, course, year_level FROM students WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch() ?: null;
        if (!$student) {
            $errors[] = 'Student record not found. It may have already been deleted.';
        }
    } catch (PDOException $e) {
        $errors[] = 'Unable to load the record. Please try again.';
    }
}

$pageTitle = 'Delete Student';
$active    = '';
require __DIR__ . '/header.php';
?>
        <h1 class="page-title">Delete Student</h1>

        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert"><?= h($errors[0]) ?></div>
            <a href="index.php" class="btn btn-outline">Back to Records</a>
        <?php else: ?>
            <div class="card confirm-box">
                <p class="confirm-title">Are you sure you want to delete this record?</p>
                <dl class="detail">
                    <dt>Student No.</dt><dd><?= h($student['student_number']) ?></dd>
                    <dt>Name</dt><dd><?= h($student['last_name'] . ', ' . $student['first_name']) ?></dd>
                    <dt>Course</dt><dd><?= h($student['course']) ?></dd>
                    <dt>Year</dt><dd><?= h($student['year_level']) ?></dd>
                </dl>
                <p class="warning">This action cannot be undone.</p>

                <form method="post" action="delete.php" class="actions">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    <a href="index.php" class="btn btn-outline">Cancel</a>
                </form>
            </div>
        <?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
