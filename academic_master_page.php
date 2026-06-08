<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Academic Master Dashboard</title>
<link rel="stylesheet" href="academic_master.css">
</head>
<body>
<div class="Animation_Welcome">
        <h2>WELCOME ACADEMIC MASTER!!!!!!</h2>
    </div>
<div class="container">
    
    <div class="top-bar">
        <button class="menu-btn" onclick="toggleMenu()">☰ Dashboard</button>
    </div>

    <div class="sidebar" id="sidebar">
        <a href="register_class.php">📚 Usajili wa Madarasa</a>
        <a href="attendance_progress.php">📊 Maendeleo ya Uhudhuriaji</a>
    </div>

    <div class="content">
        <h1>Academic Master Dashboard</h1>
        <p>Karibu kwenye mfumo wa usimamizi wa matokeo na mahudhurio.</p>
    </div>

</div>

<script>
function toggleMenu(){
    document.getElementById("sidebar").classList.toggle("show");
}
</script>

</body>
</html>