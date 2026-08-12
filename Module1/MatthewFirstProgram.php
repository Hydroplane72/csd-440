<?php
	// Author: Matthew Rozendaal
    // Date: 2026-08-11
    // Assignment: Module 1 - CSD-440
	// Purpose: Introductory PHP program demonstrating variables and loops with HTML output.

	$pageTitle = "Matthew's First PHP Program";
	$studentName = "Matthew";
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $pageTitle; ?></title>
</head>
<body>

	<h1>Welcome, <?php echo $studentName; ?>!</h1>
	<p>This is my first PHP program for CSD-440.</p>

	<?php
		// Display a numbered list of favorite subjects
		$subjects = ["Web Development", "API's", "Database Design"];
	?>

	<h2>Favorite Subjects</h2>
	<ul>
		<?php foreach ($subjects as $subject): ?>
			<li><?php echo $subject; ?></li>
		<?php endforeach; ?>
	</ul>

</body>
</html>
