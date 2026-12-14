<?php
require __DIR__ . '/db.php';

$students  = [];
$loadError = '';
$flash     = flash_get();

try {
    $students = $pdo->query(
        'SELECT id, student_number, first_name, last_name, email, course, year_level, birthdate, created_at
         FROM students ORDER BY id DESC'
    )->fetchAll();
} catch (PDOException $e) {
    $loadError = 'Unable to load records. Make sure the database has been imported.';
}

$pageTitle = 'Student Records';
$active    = 'records';
require __DIR__ . '/header.php';
?>
        <div class="page-head">
            <div>
                <h1 class="page-title">Student Records</h1>
                <p class="page-sub">Total students: <strong><?= count($students) ?></strong></p>
            </div>
            <a href="create.php" class="btn btn-primary">Add New</a>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"
                 role="<?= $flash['type'] === 'success' ? 'status' : 'alert' ?>"><?= h($flash['message']) ?></div>
        <?php endif; ?>

        <?php if ($loadError): ?>
            <div class="alert alert-error" role="alert"><?= h($loadError) ?></div>
        <?php elseif (!$students): ?>
            <div class="card empty">No records found.</div>
        <?php else: ?>
            <div class="card table-wrap">
                <table class="records">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student No.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Year</th>
                            <th>Birthdate</th>
                            <th>Date Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                            <tr>
                                <td data-label="#"><?= h($s['id']) ?></td>
                                <td data-label="Student No."><?= h($s['student_number']) ?></td>
                                <td data-label="Name"><?= h($s['last_name'] . ', ' . $s['first_name']) ?></td>
                                <td data-label="Email"><?= h($s['email']) ?></td>
                                <td data-label="Course"><?= h($s['course']) ?></td>
                                <td data-label="Year"><?= h($s['year_level']) ?></td>
                                <td data-label="Birthdate"><?= h(date('M d, Y', strtotime($s['birthdate']))) ?></td>
                                <td data-label="Date Added"><?= h(date('M d, Y h:i A', strtotime($s['created_at']))) ?></td>
                                <td data-label="Actions" class="row-actions">
                                    <a href="edit.php?id=<?= (int)$s['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <a href="delete.php?id=<?= (int)$s['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
