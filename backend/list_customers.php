<?php

declare(strict_types=1);

require __DIR__ . '/database.php';

$customers = [];
$error = '';

try {
    $connection = flowledger_connection();
    $result = $connection->query(
        'SELECT customer_id, first_name, last_name, gender, email, phone, address, created_at
         FROM customers
         ORDER BY created_at DESC'
    );

    if ($result instanceof mysqli_result) {
        $customers = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
    }

    $connection->close();
} catch (Throwable $exception) {
    $error = $exception->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Listing | FlowLedger Backend Demo</title>
    <style>
        body {
            margin: 0;
            background: #f5f1e8;
            color: #111;
            font-family: "Segoe UI", sans-serif;
        }

        main {
            width: min(1120px, calc(100% - 32px));
            margin: 36px auto;
        }

        .panel {
            padding: 24px;
            background: #fff;
            border: 1px solid rgba(17, 17, 17, 0.18);
        }

        a {
            color: inherit;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            font-size: 0.94rem;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid rgba(17, 17, 17, 0.14);
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f2efe7;
        }

        .error {
            padding: 12px 14px;
            background: #ffe0d9;
        }
    </style>
</head>
<body>
    <main>
        <a href="index.php">Back to backend overview</a>
        <section class="panel">
            <h1>Customer Listing</h1>
            <p>This page shows the future `GET /customers` read shape using the local PHP/MySQL demo path.</p>

            <?php if ($error !== ''): ?>
                <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php elseif ($customers === []): ?>
                <p>No customer records found yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($customer['customer_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($customer['gender'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($customer['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($customer['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($customer['address'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string) $customer['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
