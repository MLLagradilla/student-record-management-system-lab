<?php
require __DIR__ . '/db.php';

$errors    = [];
$success   = '';
$notFound  = '';
$student   = null;

// The id comes from the URL (first load) or a hidden field (form submit).
// It is never trusted: it is validated as a positive integer on every request.
$id = valid_id($_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));

if ($id === null) {
    $notFound = 'Invalid or missing student id.';
} else {
    // Retrieve the selected record with a prepared SELECT
    try {
        $stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        $errors[] = 'Unable to load the record. Please try again.';
    }
    if (!$student && !$errors) {
        $notFound = 'Student record not found. It may have been deleted.';
    }
}

// Values shown in the form (start with what is stored in the database)
$old = [];
if ($student) {
    foreach (['student_number', 'first_name', 'last_name', 'email', 'course', 'year_level', 'birthdate'] as $k) {
        $old[$k] = (string)$student[$k];
    }
}

// A record saved before the course list changed must still be editable
$allowedCourses = $courses;
if ($student && !in_array($student['course'], $allowedCourses, true)) {
    $allowedCourses[] = $student['course'];
}

if ($student && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) {
        $old[$key] = trim((string)($_POST[$key] ?? ''));
    }

    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please submit the form again.';
    } else {
        $errors = validate_student($old, $allowedCourses);
    }

    if (!$errors) {
        try {
            // Prepared UPDATE; the primary key in WHERE targets exactly one record
            $stmt = $pdo->prepare(
                'UPDATE students
                    SET student_number = :student_number,
                        first_name     = :first_name,
                        last_name      = :last_name,
                        email          = :email,
                        course         = :course,
                        year_level     = :year_level,
                        birthdate      = :birthdate
                  WHERE id = :id'
            );
            $stmt->execute([
                ':student_number' => $old['student_number'],
                ':first_name'     => $old['first_name'],
                ':last_name'      => $old['last_name'],
                ':email'          => $old['email'],
                ':course'         => $old['course'],
                ':year_level'     => (int)$old['year_level'],
                ':birthdate'      => $old['birthdate'],
                ':id'             => $id,
            ]);
            // Show the confirmation and the updated values (re-read from the database)
            $success = 'Student record was updated successfully.';
            $stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $student = $stmt->fetch();
            foreach ($old as $k => $_) {
                $old[$k] = (string)$student[$k];
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'That student number is already used by another record.';
            } else {
                $errors[] = 'Something went wrong while updating the record. Please try again.';
            }
        }
    }
}

$pageTitle = 'Edit Student';
$active    = '';
require __DIR__ . '/header.php';
?>
        <h1 class="page-title">Edit Student</h1>

        <?php if ($notFound): ?>
            <div class="alert alert-error" role="alert"><?= h($notFound) ?></div>
            <a href="index.php" class="btn btn-outline">Back to Records</a>
        <?php else: ?>
            <p class="page-sub">Fields marked <span class="req">*</span> are required.</p>

            <?php if ($success): ?>
                <div class="alert alert-success" role="status"><?= h($success) ?></div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="alert alert-error" role="alert">
                    <strong>Please fix the following:</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= h($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($student): ?>
            <form method="post" action="edit.php?id=<?= (int)$id ?>" class="card form-grid" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$id ?>">

                <div class="field">
                    <label for="record_id">Record ID</label>
                    <input type="text" id="record_id" value="<?= (int)$id ?>" readonly disabled>
                </div>

                <div class="field">
                    <label for="student_number">Student Number <span class="req">*</span></label>
                    <input type="text" id="student_number" name="student_number"
                           placeholder="2024-00001" maxlength="10" value="<?= h($old['student_number']) ?>">
                </div>

                <div class="field">
                    <label for="first_name">First Name <span class="req">*</span></label>
                    <input type="text" id="first_name" name="first_name" maxlength="50" value="<?= h($old['first_name']) ?>">
                </div>

                <div class="field">
                    <label for="last_name">Last Name <span class="req">*</span></label>
                    <input type="text" id="last_name" name="last_name" maxlength="50" value="<?= h($old['last_name']) ?>">
                </div>

                <div class="field">
                    <label for="email">Email <span class="req">*</span></label>
                    <input type="email" id="email" name="email" maxlength="100" value="<?= h($old['email']) ?>">
                </div>

                <div class="field">
                    <label for="course">Course <span class="req">*</span></label>
                    <select id="course" name="course">
                        <option value="">-- Select course --</option>
                        <?php foreach ($allowedCourses as $c): ?>
                            <option value="<?= h($c) ?>" <?= $old['course'] === $c ? 'selected' : '' ?>><?= h($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="year_level">Year Level <span class="req">*</span></label>
                    <select id="year_level" name="year_level">
                        <option value="">-- Select year --</option>
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <option value="<?= $i ?>" <?= $old['year_level'] === (string)$i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="birthdate">Birthdate <span class="req">*</span></label>
                    <input type="date" id="birthdate" name="birthdate"
                           max="<?= date('Y-m-d') ?>" value="<?= h($old['birthdate']) ?>">
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Update Student</button>
                    <a href="index.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
            <?php endif; ?>
        <?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
