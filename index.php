<?php
// Paycheck Calculator - CIT 313 PHP Homework 1
// This page shows the form. When the form is submitted (POST) back to this same page,
// PHP validates the input, calculates the 2-week paycheck, and shows the results.

require_once 'paycheck.php';   // your calculation functions

$errors = [];
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO 1: read name, rate and hours from $_POST (trim them).
    // TODO 2: validate: name required; rate a number greater than 0; hours a number from 0 to 168.
    //         Add a message to $errors for each problem.
    // TODO 3: if there are no errors, $result = calculatePaycheck($rate, $hours);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Paycheck Calculator</title>
  <!-- Replace with your chosen template's CSS (a template you have not used before). -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-4">
    <h1>Paycheck Calculator</h1>

    <!-- TODO 4: if $errors is not empty, list them in a Bootstrap alert. -->

    <!-- TODO 5: a Bootstrap form (method="post", novalidate, class="needs-validation") with
         Employee name, Hourly rate, Hours worked per week. Use form-control, form-label,
         required/min/step attributes and invalid-feedback messages. Keep the user's values
         after submitting: echo each value with htmlspecialchars() inside the input's value attribute. -->

    <!-- TODO 6: if $result is set, show the paystub: name, gross pay for 2 weeks, federal tax,
         state tax, Social Security, Medicare and net pay, formatted like $1,234.56. -->
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Bootstrap's form validation: stop the submit and show messages if a field is invalid.
    document.querySelectorAll('.needs-validation').forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) { event.preventDefault(); event.stopPropagation(); }
        form.classList.add('was-validated');
      });
    });
  </script>
</body>
</html>
