<?php 
include 'config.php';

$query  = isset($_GET['query']) ? sanitize($_GET['query']) : '';
$state  = isset($_GET['state']) ? sanitize($_GET['state']) : '';
$city   = isset($_GET['city']) ? sanitize($_GET['city']) : '';
$course = isset($_GET['course']) ? sanitize($_GET['course']) : '';

$sql = "SELECT DISTINCT c.* FROM colleges c 
        LEFT JOIN college_courses cc ON c.college_id = cc.college_id
        LEFT JOIN courses co ON cc.course_id = co.course_id 
        WHERE 1=1";

$params = [];

if ($query !== '') { $sql .= " AND c.college_name LIKE ?"; $params[] = "%$query%"; }
if ($state !== '') { $sql .= " AND c.state LIKE ?"; $params[] = "%$state%"; }
if ($city !== '') { $sql .= " AND c.city LIKE ?"; $params[] = "%$city%"; }
if ($course !== '') { $sql .= " AND co.course_name LIKE ?"; $params[] = "%$course%"; }

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Search Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container"><a class="navbar-brand" href="index.php">🎓 CollegeFinder India</a></div>
</nav>

<div class="container">
    <h3 class="mb-4">Search Results (<?= count($results) ?> Found)</h3>
    <a href="index.php" class="btn btn-secondary btn-sm mb-4">← Back to Search</a>
    
    <div class="row g-4">
        <?php if (count($results) > 0): foreach ($results as $college): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 college-card shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold"><?= sanitize($college['college_name']) ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?= sanitize($college['city']) ?>, <?= sanitize($college['state']) ?></h6>
                            <p class="card-text text-muted flex-grow-1"><?= substr(sanitize($college['description']), 0, 120) ?>...</p>
                            <a href="college.php?id=<?= $college['college_id'] ?>" class="btn btn-primary w-100 mt-3">View Details</a>
                        </div>
                    </div>
                </div>
        <?php endforeach; else: ?>
            <div class="col-12"><div class="alert alert-warning py-4">No colleges found matching your criteria.</div></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>