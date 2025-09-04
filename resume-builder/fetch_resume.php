<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: auth/login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM resumes WHERE user_id = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  $resume = $result->fetch_assoc();
} else {
  echo "No resume found. <a href='resume_form.html'>Create one now</a>";
  exit();
}
?>

<?php include 'navbar.html'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>My Resume</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2><?= htmlspecialchars($resume['name']) ?></h2>
  <h4><?= htmlspecialchars($resume['title']) ?></h4>

  <p><strong>Objective:</strong> <?= nl2br(htmlspecialchars($resume['objective'])) ?></p>
  <p><strong>Skills:</strong> <?= nl2br(htmlspecialchars($resume['skills'])) ?></p>
  <p><strong>Experience:</strong> <?= nl2br(htmlspecialchars($resume['experience'])) ?></p>
  <p><strong>Education:</strong> <?= nl2br(htmlspecialchars($resume['education'])) ?></p>

  <br>
  <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
