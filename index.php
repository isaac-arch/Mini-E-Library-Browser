<?php
$books = [
    ["title"=>"Python for Beginners","file"=>"books/book1.pdf","img"=>"images/book1.jpg","desc"=>"A beginner guide to Python programming.","category"=>"Programming"],
    ["title"=>"HTML & CSS","file"=>"books/book2.pdf","img"=>"images/book2.jpg","desc"=>"Learn website structure and styling.","category"=>"Web Development"],
    ["title"=>"Basic Electronics","file"=>"books/book3.pdf","img"=>"images/book3.jpg","desc"=>"Introduction to circuits and components.","category"=>"Engineering"]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart E-Library Browser</title>
</head>

<body style="font-family:Arial; background:black; color:white; margin:0;">

<div style="background:blue; padding:20px; text-align:center; color:white;">
    <h1>SMART E-LIBRARY BROWSER</h1>
    <p style="color:gold;">Read More, Learn More</p>
</div>

<div style="padding:20px; text-align:center;">
    <a href="categories.php" style="color:gold; margin:10px;">Categories</a>
    <a href="search.php" style="color:gold; margin:10px;">Search</a>
</div>

<h2 style="text-align:center; color:gold;">Available Books</h2>

<div style="display:flex; justify-content:center; flex-wrap:wrap;">

<?php foreach($books as $b): ?>
<div style="background:#111; width:250px; margin:15px; padding:10px; border:1px solid gold; border-radius:10px;">
    <img src="<?php echo $b['img']; ?>" style="width:100%; height:200px; border-radius:10px;">
    <h3 style="color:lightblue;"><?php echo $b['title']; ?></h3>
    <p style="font-size:14px;"><?php echo $b['desc']; ?></p>
    <a href="view.php?file=<?php echo $b['file']; ?>&title=<?php echo $b['title']; ?>" 
       style="background:green; padding:8px 12px; color:white; text-decoration:none; border-radius:5px;">Read</a>
</div>
<?php endforeach; ?>

</div>

</body>
</html>