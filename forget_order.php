<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homework 03 | Session Cleared</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="site-shell">
        <header class="hero hero-small">
            <div>
                <p class="eyebrow">Homework 03</p>
                <h1>Saved order cleared</h1>
                <p class="hero-copy">The PHP session has been destroyed, so the form will open with a fresh state the next time you visit it.</p>
            </div>
            <nav class="top-nav" aria-label="Primary">
                <a href="index.php">Order Form</a>
                <a href="process_order.php">Latest Receipt</a>
                <a href="about.php">How It Works</a>
            </nav>
        </header>
        <main class="content-grid single-panel">
            <section class="panel panel-accent center-panel">
                <h2>Session reset complete</h2>
                <p>Your previous bistro order has been forgotten. Returning to the form will now show the default options instead of the last saved choices.</p>
                <div class="action-row center-actions">
                    <a class="button" href="index.php">Start a New Order</a>
                    <a class="button button-secondary" href="about.php">Review the PHP Flow</a>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
