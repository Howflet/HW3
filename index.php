<?php require "./order_functions.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homework 03 | Bistro Order</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="site-shell">
        <header class="hero">
            <div>
                <p class="eyebrow">Homework 03</p>
                <h1>Bistro Order Studio</h1>
                <p class="hero-copy">Build a dessert-and-drink order, submit it through PHP, and return later to see how session variables keep the form state intact.</p>
            </div>
            <nav class="top-nav" aria-label="Primary">
                <a href="index.php" aria-current="page">Order Form</a>
                <a href="process_order.php">Latest Receipt</a>
                <a href="about.php">How It Works</a>
            </nav>
        </header>
        <main class="content-grid">
            <section class="panel panel-emphasis">
                <h2>Create your order</h2>
                <p>This page is the front end of the assignment. The form posts to PHP, and the submitted values are stored in session variables so the selection can be restored later.</p>
                <div class="insight-card">
                    <h3>Live guidance</h3>
                    <p>
                        <?= htmlspecialchars(completionMessage()); ?>
                    </p>
                    <p class="insight-note">
                        <?= htmlspecialchars(pairingSuggestion()); ?>
                    </p>
                </div>
                <div class="insight-card pricing-grid">
                    <div>
                        <h3>Estimated total</h3>
                        <p class="price-figure">
                            <?= htmlspecialchars(formattedTotal()); ?>
                        </p>
                    </div>
                    <div>
                        <h3>Order profile</h3>
                        <p>
                            <?= htmlspecialchars(orderProfile()); ?>
                        </p>
                    </div>
                    <p class="insight-note full-width-note">
                        <?= htmlspecialchars(pricingNote()); ?>
                    </p>
                </div>
                <form method="post" action="process_order.php" class="order-form">
                    <div class="field-group">
                        <label for="dessert">Dessert</label>
                        <select id="dessert" name="dessert">
                            <option value="none">Select one...</option>
                            <option value="Cheesecake" <?= dessertSelected("Cheesecake"); ?>>Cheesecake</option>
                            <option value="Chocolate Cake" <?= dessertSelected("Chocolate Cake"); ?>>Chocolate Cake</option>
                            <option value="Carrot Cake" <?= dessertSelected("Carrot Cake"); ?>>Carrot Cake</option>
                            <option value="Tiramisu" <?= dessertSelected("Tiramisu"); ?>>Tiramisu</option>
                        </select>
                    </div>
                    <div class="field-group">
                        <label for="drink">Drink</label>
                        <select id="drink" name="drink">
                            <option value="none">Select one...</option>
                            <option value="Coffee" <?= drinkSelected("Coffee"); ?>>Coffee</option>
                            <option value="Hot Chocolate" <?= drinkSelected("Hot Chocolate"); ?>>Hot Chocolate</option>
                            <option value="Root Beer" <?= drinkSelected("Root Beer"); ?>>Root Beer</option>
                            <option value="Tea" <?= drinkSelected("Tea"); ?>>Tea</option>
                            <option value="Milk" <?= drinkSelected("Milk"); ?>>Milk</option>
                        </select>
                    </div>
                    <fieldset class="field-group">
                        <legend>Drink size</legend>
                        <div class="radio-grid">
                            <label class="choice-card" for="size-small">
                                <input type="radio" id="size-small" name="drinkSize" value="Small" <?= drinkSizeSelected("Small"); ?>>
                                <span>Small</span>
                            </label>
                            <label class="choice-card" for="size-medium">
                                <input type="radio" id="size-medium" name="drinkSize" value="Medium" <?= drinkSizeSelected("Medium"); ?>>
                                <span>Medium</span>
                            </label>
                            <label class="choice-card" for="size-large">
                                <input type="radio" id="size-large" name="drinkSize" value="Large" <?= drinkSizeSelected("Large"); ?>>
                                <span>Large</span>
                            </label>
                        </div>
                    </fieldset>
                    <div class="action-row">
                        <button class="button" type="submit">Submit Order</button>
                        <a class="button button-ghost" href="forget_order.php">Forget Saved Order</a>
                    </div>
                </form>
            </section>
            <aside class="panel panel-accent">
                <h2>Assignment checklist</h2>
                <ul>
                    <li>Submit the form through PHP.</li>
                    <li>Store dessert, drink, and drink size in session variables.</li>
                    <li>Restore previous selections when the user orders again.</li>
                    <li>Clear the session with the Forget Order page.</li>
                </ul>
                <div class="status-card">
                    <h3>Saved session snapshot</h3>
                    <p><strong>Dessert:</strong> <?= htmlspecialchars(sessionValue('dessert')); ?></p>
                    <p><strong>Drink:</strong> <?= htmlspecialchars(sessionValue('drink')); ?></p>
                    <p><strong>Size:</strong> <?= htmlspecialchars(sessionValue('drinkSize')); ?></p>
                </div>
                <div class="status-card progress-card">
                    <h3>Order progress</h3>
                    <p><strong>Completed:</strong> <?= completedChoiceCount(); ?> of 3 choices</p>
                    <p><?= htmlspecialchars(completionMessage()); ?></p>
                </div>
                <div class="status-card progress-card">
                    <h3>Price summary</h3>
                    <p><strong>Dessert estimate:</strong> $<?= number_format(dessertPrice(), 2); ?></p>
                    <p><strong>Drink estimate:</strong> $<?= number_format(drinkPrice(), 2); ?></p>
                    <p><strong>Total estimate:</strong> <?= htmlspecialchars(formattedTotal()); ?></p>
                </div>
            </aside>
        </main>
    </div>
</body>
</html>