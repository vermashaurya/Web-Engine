<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowLedger Backend Demo</title>
    <style>
        body {
            margin: 0;
            background: linear-gradient(180deg, #fff7e8, #f2efe7);
            color: #111;
            font-family: "Segoe UI", sans-serif;
        }

        main {
            width: min(960px, calc(100% - 32px));
            margin: 36px auto;
        }

        .hero,
        .slab {
            padding: 24px;
            background: #fff;
            border: 1px solid rgba(17, 17, 17, 0.16);
            margin-bottom: 18px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }

        .actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 16px;
            border: 1px solid #111;
            color: #111;
            text-decoration: none;
        }

        code {
            background: rgba(17, 17, 17, 0.06);
            padding: 2px 6px;
        }
    </style>
</head>
<body>
    <main>
        <section class="hero">
            <h1>FlowLedger Backend Demo</h1>
            <p>This directory holds the cleaned PHP path that sits behind the static GitHub Pages showcase. It is meant for local execution with PHP and MySQL.</p>
            <div class="actions">
                <a href="create_customer.php">Create customer</a>
                <a href="list_customers.php">View customers</a>
            </div>
        </section>

        <section class="slab">
            <h2>Before you run it</h2>
            <p>Import <code>sql/schema.sql</code>, update <code>config.php</code> for your local database, then serve this directory with XAMPP, MAMP, Laragon, or <code>php -S localhost:8000</code>.</p>
        </section>
    </main>
</body>
</html>
