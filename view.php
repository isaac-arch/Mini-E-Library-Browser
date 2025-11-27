<?php
$file = $_GET['file'];
$title = $_GET['title'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Read: <?php echo $title; ?></title>
</head>

<body style="font-family:Arial; background:black; color:white;">

<div style="background:blue; padding:15px; color:white;">
    <h2><?php echo $title; ?></h2>
    <a href="index.php" style="color:gold;">← Back to Library</a>
</div>

<embed src="<?php echo $file; ?>" 
       type="application/pdf" 
       width="100%" 
       height="600px"
       style="border:5px solid gold; margin-top:10px;">
</body>
</html>