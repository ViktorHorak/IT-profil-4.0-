<?php
$message = "";
$messageType = "";

// Load and decode data
$jsonData = file_get_contents('profile.json');
$profile = json_decode($jsonData, true);

// Fallback in case decoding fails
if (!$profile) {
    die("Error: Could not load profile data.");
}

// Handle form submission
if (isset($_POST["new_interest"])) {
    $newInterest = trim($_POST["new_interest"]);
    
    if (empty($newInterest)) {
        $message = "Pole nesmí být prázdné.";
        $messageType = "error";
    } else {
        // Initialize interests if not present
        if (!isset($profile['interests'])) {
            $profile['interests'] = [];
        }

        // Case-insensitive check
        $exists = false;
        foreach ($profile['interests'] as $interest) {
            if (strtolower(trim($interest)) === strtolower($newInterest)) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $message = "Tento zájem už existuje.";
            $messageType = "error";
        } else {
            // Add new interest and save
            $profile['interests'][] = $newInterest;
            file_put_contents('profile.json', json_encode($profile, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = "Zájem byl úspěšně přidán.";
            $messageType = "success";
        }
    }
}

$name = $profile['name'];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($name); ?> | IT Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo htmlspecialchars($name); ?></h1>
        </header>

        <section class="skills">
            <h2>Dovednosti</h2>
            <ul class="skills-list">
                <?php foreach ($profile['skills'] as $skill): ?>
                    <li><?php echo htmlspecialchars($skill); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="interests">
            <h2>Zájmy</h2>
            
            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="interest-form">
                <div class="form-group">
                    <input type="text" name="new_interest" placeholder="Nový zájem..." required class="input-text">
                    <button type="submit" class="btn btn-primary">Přidat zájem</button>
                </div>
            </form>

            <ul class="interests-list">
                <?php if (isset($profile['interests'])): ?>
                    <?php foreach ($profile['interests'] as $interest): ?>
                        <li class="interest-tag"><?php echo htmlspecialchars($interest); ?></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </section>
    </div>
</body>
</html>
