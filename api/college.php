<?php 
include 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare("SELECT * FROM colleges WHERE college_id = ?");
$stmt->execute([$id]);
$college = $stmt->fetch();

if (!$college) {
    die("College not found.");
}

// Get courses mapped to this college
$c_stmt = $pdo->prepare("SELECT co.* FROM courses co 
                         JOIN college_courses cc ON co.course_id = cc.course_id 
                         WHERE cc.college_id = ?");
$c_stmt->execute([$id]);
$courses = $c_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title><?= sanitize($college['college_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container"><a class="navbar-brand" href="index.php">🎓 CollegeFinder India</a></div>
</nav>

<div class="container my-5">
    <div class="card shadow p-4 mb-4">
        <h1 class="fw-bold text-dark mb-2"><?= sanitize($college['college_name']) ?></h1>
        <p class="text-muted fs-5">📍 <?= sanitize($college['address']) ?>, <?= sanitize($college['city']) ?>, <?= sanitize($college['state']) ?></p>
        <hr>
        <h4>About the Institution</h4>
        <p class="text-dark leading-relaxed"><?= nl2br(sanitize($college['description'])) ?></p>
        
        <div class="row mt-4 g-3">
            <div class="col-md-4"><strong>🌐 Website:</strong> <a href="<?= sanitize($college['website']) ?>" target="_blank"><?= sanitize($college['website']) ?></a></div>
            <div class="col-md-4"><strong>📞 Phone:</strong> <?= sanitize($college['phone']) ?></div>
            <div class="col-md-4"><strong>📧 Email:</strong> <?= sanitize($college['email']) ?></div>
        </div>
    </div>

    <h3 class="fw-bold mb-3">Available Programs & Fees</h3>
    <div class="table-responsive bg-white rounded shadow-sm p-3">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Course Title</th><th>Duration</th><th>Annual Fees</th></tr>
            </thead>
            <tbody>
                <?php if(count($courses) > 0): foreach($courses as $course): ?>
                    <tr>
                        <td class="fw-bold"><?= sanitize($course['course_name']) ?></td>
                        <td><?= sanitize($course['duration']) ?></td>
                        <td class="text-success fw-bold">₹<?= number_format($course['fees'], 2) ?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="3" class="text-muted text-center py-3">No courses currently listed for this college.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>