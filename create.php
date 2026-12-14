<?php
require __DIR__ . '/db.php';

$errors = [];
$old = [
    'student_number' => '', 'first_name' => '', 'last_name' => '',
    'email' => '', 'course' => '', 'year_level' => '', 'birthdate' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) {
        $old[$key] = trim((string)($_POST[$key] ?? ''));
    }

    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please submit the form again.';
    } else {
        $errors = validate_student($old, $courses);
    }

    // Insert using a prepared statement
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO students (student_number, first_name, last_name, email, course, year_level, birthdate)
                 VALUES (:student_number, :first_name, :last_name, :email, :course, :year_level, :birthdate)'
            );
            $stmt->execute([
                ':student_number' => $old['student_number'],
                ':first_name'     => $old['first_name'],
                ':last_name'      => $old['last_name'],
                ':email'          => $old['email'],
                ':course'         => $old['course'],
                ':year_level'     => (int)$old['year_level'],
                ':birthdate'      => $old['birthdate'],
            ]);
            flash_set('success', 'Student record was added successfully.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'That student number is already registered.';
            } else {
                $errors[] = 'Something went wrong while saving the record. Please try again.';
            }
        }
    }
}

$pageTitle = 'Add Student';
$active    = 'add';
require __DIR__ . '/header.php';
?>
        <h1 class="page-title">Add New Student</h1>
        <p class="page-sub">Fields marked <span class="req">*</span> are required.</p>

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

        <form method="post" action="create.php" class="card form-grid" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="student_number">Student Number <span class="req">*</span></label>
                <input type="text" id="student_number" name="student_number"
                       placeholder="2024-00001" maxlength="10" value="<?= h($old['student_number']) ?>">
            </div>

            <div class="field">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email"
                       placeholder="name@example.com" maxlength="100" value="<?= h($old['email']) ?>">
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
                <label for="course">Course <span class="req">*</span></label>
                <select id="course" name="course">
                    <option value="">-- Select course --</option>
                    <?php foreach ($courses as $c): ?>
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
                <button type="submit" class="btn btn-primary">Save Student</button>
                <a href="index.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
<?php require __DIR__ . '/footer.php'; ?>
