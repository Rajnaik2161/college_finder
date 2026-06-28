<?php
// 1. Establish the Database Connection
$conn = mysqli_connect("localhost", "root", "", "college_finder");

if (!$conn) {
    die("Database Connection failed: " . mysqli_connect_error());
}

// 2. Capture only the filters that exist in your database
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : "";
$selected_state = isset($_GET['state']) ? mysqli_real_escape_string($conn, trim($_GET['state'])) : "";

// 3. Dynamically build the SQL query (Removed 'type')
$query = "SELECT * FROM colleges WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (college_name LIKE '%$search%' OR city LIKE '%$search%' OR description LIKE '%$search%')";
}

if (!empty($selected_state)) {
    $query .= " AND state = '$selected_state'";
}

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Database Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Finder India</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🎓 College Finder India</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <form action="index.php" method="GET">
                            <div class="d-flex gap-2 mb-3">
                                <input type="text" name="search" class="form-control form-control-lg" 
                                       placeholder="Type keywords (e.g. Mumbai, IIT, Delhi)..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                                <button type="submit" class="btn btn-primary btn-lg px-4">Search</button>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">Filter by State</label>
                                    <select name="state" class="form-select form-select-lg" onchange="this.form.submit()">
                                        <option value="">All States</option>
                                        <option value="Delhi" <?php if($selected_state == 'Delhi') echo 'selected'; ?>>Delhi</option>
                                        <option value="Maharashtra" <?php if($selected_state == 'Maharashtra') echo 'selected'; ?>>Maharashtra</option>
                                        <option value="Karnataka" <?php if($selected_state == 'Karnataka') echo 'selected'; ?>>Karnataka</option>
                                        <option value="Tamil Nadu" <?php if($selected_state == 'Tamil Nadu') echo 'selected'; ?>>Tamil Nadu</option>
                                        <option value="West Bengal" <?php if($selected_state == 'West Bengal') echo 'selected'; ?>>West Bengal</option>
                                        <option value="Gujarat" <?php if($selected_state == 'Gujarat') echo 'selected'; ?>>Gujarat</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-primary fw-bold mb-2"><?php echo $row['college_name']; ?></h5>
                                <h6 class="card-subtitle mb-3 text-muted">
                                    📍 <?php echo $row['city']; ?>, <?php echo $row['state']; ?>
                                </h6>
                                <p class="card-text text-secondary flex-grow-1">
                                    <?php echo (strlen($row['description']) > 120) ? substr($row['description'], 0, 120) . '...' : $row['description']; ?>
                                </p>
                                <hr class="text-muted opacity-25">
                                <div class="mt-auto">
                                    <div class="small text-muted mb-2">📞 <?php echo $row['phone'] ?? 'N/A'; ?></div>
                                    <a href="<?php echo $row['website']; ?>" target="_blank" class="btn btn-outline-primary btn-sm w-100">Visit Official Website</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center my-5">
                    <div class="alert alert-warning d-inline-block px-5 py-4 shadow-sm" role="alert">
                        <h4 class="alert-heading fw-bold">No Match Found</h4>
                        <p class="mb-0 text-muted">Try clearing your filters or testing a different search term.</p>
                        <a href="index.php" class="btn btn-sm btn-link mt-2">Reset Filter</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>