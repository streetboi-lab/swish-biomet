<?php
// --- PHP processing part (only runs when form is submitted) ---
$message = '';  // To show success/error message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection details
    $host     = "localhost";
    $username = "root";           // usually "root" for local XAMPP
    $password = "Davossa17.";               // often empty for local XAMPP
    $dbname   = "contact_form_db";

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Get and clean form data
        $first_name        = trim($_POST['first_name'] ?? '');
        $last_name         = trim($_POST['last_name'] ?? '');
        $email             = trim($_POST['email'] ?? '');
        $country           = $_POST['country'] ?? '';
        $state             = $_POST['state'] ?? '';
        $postal_code       = trim($_POST['postal_code'] ?? '');
        $professional_type = $_POST['professional_type'] ?? '';
        $facility_name     = trim($_POST['facility_name'] ?? '');
        $comments          = trim($_POST['comments'] ?? '');

        // Basic validation (you can add more)
        if (empty($first_name) || empty($last_name) || empty($email)) {
            $message = '<p style="color: red;">Please fill in all required fields.</p>';
        } else {
            // Prepare and execute insert
            $sql = "INSERT INTO submissions 
                    (first_name, last_name, email, country, state, postal_code, 
                     professional_type, facility_name, comments) 
                    VALUES 
                    (?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $first_name, $last_name, $email, $country, $state,
                $postal_code, $professional_type, $facility_name, $comments
            ]);

            $message = '<h3 style="color: green;">Thank you! Your information has been submitted successfully.</h3>';
        }
    } catch (PDOException $e) {
        $message = '<p style="color: red;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form - Swish Biomet</title>
    <link rel="stylesheet" href="pros.css">
</head>
<body>
    <div class="container">

        <!-- Show success/error message here after submit -->
        <?php if (!empty($message)): ?>
            <div style="margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="required">First Name:</label>
                <input type="text" name="first_name" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="required">Last Name:</label>
                <input type="text" name="last_name" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="required">Email Address:</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="required">Country:</label>
                <select name="country" required>
                    <option value="">Select country...</option>
                    <option value="United States" <?= ($_POST['country'] ?? '') === 'United States' ? 'selected' : '' ?>>United States</option>
                    <option value="Canada" <?= ($_POST['country'] ?? '') === 'Canada' ? 'selected' : '' ?>>Canada</option>
                    <option value="United Kingdom" <?= ($_POST['country'] ?? '') === 'United Kingdom' ? 'selected' : '' ?>>United Kingdom</option>
                    <!-- add others -->
                </select>
            </div>
            <div class="form-group">
                <label class="required">State:</label>
                <select name="state" required>
                    <option value="">Select state...</option>
                    <option value="Kentucky" <?= ($_POST['state'] ?? '') === 'Kentucky' ? 'selected' : '' ?>>Kentucky</option>
                    <option value="Ohio" <?= ($_POST['state'] ?? '') === 'Ohio' ? 'selected' : '' ?>>Ohio</option>
                    <!-- add others -->
                </select>
            </div>
            <div class="form-group">
                <label>Postal Code:</label>
                <input type="text" name="postal_code" value="<?= htmlspecialchars($_POST['postal_code'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="required">Professional Type:</label>
                <select name="professional_type" required>
                    <option value="">Select type...</option>
                    <option value="Physician Assistant" <?= ($_POST['professional_type'] ?? '') === 'Physician Assistant' ? 'selected' : '' ?>>Physician Assistant</option>
                    <option value="Nurse Practitioner" <?= ($_POST['professional_type'] ?? '') === 'Nurse Practitioner' ? 'selected' : '' ?>>Nurse Practitioner</option>
                    <!-- add others -->
                </select>
            </div>
            <div class="form-group">
                <label class="required">Facility/Practice Name:</label>
                <input type="text" name="facility_name" required value="<?= htmlspecialchars($_POST['facility_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Comments:</label>
                <textarea name="comments"><?= htmlspecialchars($_POST['comments'] ?? '') ?></textarea>
            </div>

            <div class="consent">
                By submitting this form, I acknowledge and consent to...
            </div>

            <button type="submit" class="submit-btn">CONTACT US</button>
        </form>
    </div>
</body>
</html>