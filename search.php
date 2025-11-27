<?php
$keyword = isset($_GET['q']) ? $_GET['q'] : "";
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Books</title>
</head>

<body style="font-family:Arial; background:black; color:white;">

<div style="background:blue; padding:20px;">
    <h2>Search Books</h2>
</div>

<form method="GET" style="padding:20px;">
    <input type="text" name="q" placeholder="Enter keyword..." 
           style="padding:10px; width:60%; border-radius:5px;">
    <button style="padding:10px; background:green; color:white;">Search</button>
</form>

<?php if($keyword != ""): ?>
<p style="color:gold; margin-left:20px;">Searching for: <b><?php echo $keyword; ?></b></p>
<p style="color:red; margin-left:20px;">(Static demo — connect to DB to activate)</p>
<?php endif; ?>

<a href="index.php" style="color:lightblue; margin-left:20px;">← Back</a>

</body>
</html>