<?php require "./order_functions.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homework 03 | How It Works</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="site-shell">
        <header class="hero hero-small">
            <div>
                <p class="eyebrow">Homework 03</p>
                <h1>How the bistro order flow works</h1>
                <p class="hero-copy">This page explains how the front end, PHP processing, and session memory work together across the assignment.</p>
            </div>
            <nav class="top-nav" aria-label="Primary">
                <a href="index.php">Order Form</a>
                <a href="process_order.php">Latest Receipt</a>
                <a href="about.php" aria-current="page">How It Works</a>
            </nav>
        </header>
        <main class="content-grid two-column-grid">
            <section class="panel panel-emphasis">
                <h2>Page responsibilities</h2>
                <div class="explain-list">
                    <article>
                        <h3>index.php</h3>
                        <p>Displays the form, restores the user&rsquo;s previous choices from session variables, and keeps the ordering experience clear and organized.</p>
                    </article>
                    <article>
                        <h3>process_order.php</h3>
                        <p>Reads the submitted form data, stores it in the session, and presents the formatted order summary back to the user.</p>
                    </article>
                    <article>
                        <h3>forget_order.php</h3>
                        <p>Destroys the session so the saved dessert, drink, and drink size are cleared before the next visit.</p>
                    </article>
                </div>
            </section>
            <section class="panel">
                <h2>PHP session logic</h2>
                <p>The assignment asked for the selected values to be stored in <strong>$_SESSION</strong>. That means the server remembers the last completed order even after the user leaves the form page and returns through the Order Again link.</p>
                <div class="code-note">
                    <p>Stored session keys:</p>
                    <ul>
                        <li>$_SESSION['dessert']</li>
                        <li>$_SESSION['drink']</li>
                        <li>$_SESSION['drinkSize']</li>
                    </ul>
                </div>
                <p>If a field is not chosen, the code saves <strong>(not selected)</strong>, which matches the assignment prompt and keeps the order summary readable.</p>
            </section>
            <section class="panel">
                <h2>Why the form remembers choices</h2>
                <p>The helper functions compare each option against the session values and return the correct HTML attribute:</p>
                <ul>
                    <li><strong>selected</strong> for dessert and drink menu options</li>
                    <li><strong>checked</strong> for the drink size radio buttons</li>
                </ul>
                <p>That small PHP output is what repopulates the form when the user comes back to the main page.</p>
            </section>
            <section class="panel panel-accent">
                <h2>Current saved order</h2>
                <p class="saved-order"><?= htmlspecialchars(sessionValue('dessert')); ?>, <?= htmlspecialchars(sessionValue('drink')); ?>, <?= htmlspecialchars(sessionValue('drinkSize')); ?></p>
                <div class="action-row">
                    <a class="button button-secondary" href="index.php">Return to Form</a>
                    <a class="button button-ghost" href="forget_order.php">Clear Saved Order</a>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
