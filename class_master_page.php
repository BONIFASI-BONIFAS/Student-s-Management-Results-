<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Class Master Dashboard</title>
<link rel="stylesheet" href="class_master.css">
</head>
<body>
<div class="Animation_Welcome">
        <h2>WELCOME CLASS MASTER!!!!!!</h2>
    </div>
<div class="container">
    
    <div class="top-bar">
        <button class="menu-btn" onclick="toggleMenu()">☰ Dashboard</button>
    </div>

    <div class="sidebar" id="sidebar">
        <a href="evaluating_class.php">📚 Evaluating Results</a>
        <a href="attendance_progress.php">📊 Students Progress</a>
    </div>

    <div class="content">
        <h1>Class Master Dashboard</h1>
        <p>Welcome to the system of evaluating student's result's and students progress.</p>
    </div>

</div>

<script>
function toggleMenu(){
    document.getElementById("sidebar").classList.toggle("show");
}
</script>

</body>
</html>