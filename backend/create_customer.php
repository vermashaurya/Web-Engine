<?php

declare(strict_types=1);

require __DIR__ . '/database.php';

function normalize_customer_payload(array $source): array
{
    $fields = [
        'customer_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'phone',
        'address',
    ];

    $payload = [];

    foreach ($fields as $field) {
        $payload[$field] = trim((string) ($source[$field] ?? ''));
    }

    return $payload;
}

function validate_customer_payload(array $payload): array
{
    $errors = [];

    foreach (['customer_id', 'first_name', 'last_name', 'gender', 'email', 'phone', 'address'] as $field) {
        if ($payload[$field] === '') {
            $errors[] = sprintf('%s is required.', str_replace('_', ' ', ucfirst($field)));
        }
    }

    if ($payload['email'] !== '' && !filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email must be valid.';
    }

    if ($payload['phone'] !== '' && strlen(preg_replace('/\D+/', '', $payload['phone'])) < 7) {
        $errors[] = 'Phone number must contain at least 7 digits.';
    }

    return $errors;
}

$message = '';
$errors = [];
$payload = normalize_customer_payload($_POST);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validate_customer_payload($payload);

    if ($errors === []) {
        try {
            $connection = flowledger_connection();
            $statement = $connection->prepare(
                'INSERT INTO customers
                (customer_id, first_name, last_name, gender, email, phone, address)
                VALUES (?, ?, ?, ?, ?, ?, ?)'
            );

            if (!$statement) {
                throw new RuntimeException('Statement preparation failed: ' . $connection->error);
            }

            $statement->bind_param(
                'sssssss',
                $payload['customer_id'],
                $payload['first_name'],
                $payload['last_name'],
                $payload['gender'],
                $payload['email'],
                $payload['phone'],
                $payload['address']
            );

            $statement->execute();
            $statement->close();
            $connection->close();

            $message = 'Customer record created successfully.';
            $payload = normalize_customer_payload([]);
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Customer | FlowLedger Backend Demo</title>
    <style>
        body {
            margin: 0;
            background: #f5f1e8;
            color: #111;
            font-family: "Segoe UI", sans-serif;
        }

        main {
            width: min(860px, calc(100% - 32px));
            margin: 36px auto;
        }

        .panel {
            padding: 24px;
            background: #fff;
            border: 1px solid rgba(17, 17, 17, 0.18);
        }

        .back {
            display: inline-block;
            margin-bottom: 16px;
            color: #111;
        }

        form {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        label {
            display: grid;
            gap: 8px;
            font-size: 0.95rem;
        }

        input,
        select,
        textarea,
        button {
            font: inherit;
            padding: 12px;
            border: 1px solid rgba(17, 17, 17, 0.22);
        }

        textarea,
        .full {
            grid-column: 1 / -1;
        }

        .notice {
            padding: 12px 14px;
            margin-bottom: 16px;
        }

        .success {
            background: #e6ffd3;
        }

        .error {
            background: #ffe0d9;
        }
    </style>
</head>
<body>
    <main>
        <a class="back" href="index.php">Back to backend overview</a>
        <section class="panel">
            <h1>Create Customer</h1>
            <p>This is the cleaned local PHP form path. The public GitHub Pages site documents this workflow but does not execute it.</p>

            <?php if ($message !== ''): ?>
                <div class="notice success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($errors !== []): ?>
                <div class="notice error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="create_customer.php">
                <label>
                    Customer ID
                    <input type="text" name="customer_id" value="<?php echo htmlspecialchars($payload['customer_id'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </label>
                <label>
                    Gender
                    <select name="gender" required>
                        <option value="">Select</option>
                        <option value="Male"<?php echo $payload['gender'] === 'Male' ? ' selected' : ''; ?>>Male</option>
                        <option value="Female"<?php echo $payload['gender'] === 'Female' ? ' selected' : ''; ?>>Female</option>
                        <option value="Other"<?php echo $payload['gender'] === 'Other' ? ' selected' : ''; ?>>Other</option>
                    </select>
                </label>
                <label>
                    First Name
                    <input type="text" name="first_name" value="<?php echo htmlspecialchars($payload['first_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </label>
                <label>
                    Last Name
                    <input type="text" name="last_name" value="<?php echo htmlspecialchars($payload['last_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" value="<?php echo htmlspecialchars($payload['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </label>
                <label>
                    Phone
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($payload['phone'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </label>
                <label class="full">
                    Address
                    <textarea name="address" rows="5" required><?php echo htmlspecialchars($payload['address'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </label>
                <button class="full" type="submit">Create customer</button>
            </form>
        </section>
    </main>
</body>
</html>
