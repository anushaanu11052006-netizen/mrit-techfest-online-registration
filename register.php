<?php
// Server-side validation and formatted registration confirmation.
date_default_timezone_set("Asia/Kolkata");

function field($name) {
    return (isset($_POST[$name]) && is_string($_POST[$name]))
        ? trim($_POST[$name])
        : "";
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$branches = ["CSE", "ISE", "ECE", "AIML", "ME", "CV"];
$allEvents = ["Coding contest", "Web design", "Quiz", "Robotics"];
$yearNames = ["1" => "1st", "2" => "2nd", "3" => "3rd", "4" => "4th"];

$name = field("name");
$usn = strtoupper(field("usn"));
$email = field("email");
$phone = field("phone");
$branch = field("branch");
$year = field("year");

$events = [];
if (isset($_POST["events"]) && is_array($_POST["events"])) {
    $events = array_values(array_filter($_POST["events"], "is_string"));
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $errors[] = "Please fill in the registration form first.";
} else {
    if (strlen($name) < 3) $errors[] = "Enter your full name (at least 3 characters).";
    if (!preg_match('/^4MU\d{2}[A-Z]{2}\d{3}$/', $usn)) $errors[] = "Enter a USN like 4MU24CS019.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (!preg_match('/^[6-9]\d{9}$/', $phone)) $errors[] = "Enter a 10-digit mobile number.";
    if (!in_array($branch, $branches, true)) $errors[] = "Choose your branch.";
    if (!isset($yearNames[$year])) $errors[] = "Choose your year of study.";
    if (count($events) === 0) $errors[] = "Choose at least one event.";
    foreach ($events as $event) {
        if (!in_array($event, $allEvents, true)) {
            $errors[] = "Choose events from the list only.";
            break;
        }
    }
    if (field("agree") !== "yes") $errors[] = "Please accept the Techfest rules.";
}

$ok = count($errors) === 0;
$regNo = $ok ? "TF26-" . substr($usn, 5) : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Techfest 2026 - <?php echo $ok ? "Registered" : "Please correct"; ?></title>
  <link rel="stylesheet" href="app.css">
</head>
<body>
  <main class="card">
    <?php if ($ok): ?>
      <h1>Registration successful</h1>
      <p class="success">Thank you, <?php echo h($name); ?>. Your registration number is <strong><?php echo h($regNo); ?></strong>.</p>
      <table class="details">
        <tr><th>Name</th><td><?php echo h($name); ?></td></tr>
        <tr><th>USN</th><td><?php echo h($usn); ?></td></tr>
        <tr><th>Email</th><td><?php echo h($email); ?></td></tr>
        <tr><th>Mobile</th><td><?php echo h($phone); ?></td></tr>
        <tr><th>Branch</th><td><?php echo h($branch); ?></td></tr>
        <tr><th>Year</th><td><?php echo h($yearNames[$year]); ?> year</td></tr>
        <tr><th>Events</th><td><?php echo h(implode(", ", $events)); ?></td></tr>
        <tr><th>Submitted on</th><td><?php echo date("d M Y, h:i A"); ?></td></tr>
      </table>
      <div class="no-print">
        <button type="button" onclick="window.print()">Print this page</button>
        <a href="apply.html">Register someone else</a>
      </div>
    <?php else: ?>
      <h1>Please correct these details</h1>
      <ul class="problems">
        <?php foreach ($errors as $error): ?>
          <li><?php echo h($error); ?></li>
        <?php endforeach; ?>
      </ul>
      <p><a href="apply.html">Back to the form</a></p>
    <?php endif; ?>
  </main>
</body>
</html>
