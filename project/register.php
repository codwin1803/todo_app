<?php
// --- DATABASE CONNECTION ---
$host_name = 'localhost';
$db_name  = 'todo_app';
$username = 'root';
$password = "";

$conn = mysqli_connect($host_name, $username, $password, $db_name);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// --- Initialize inputs and errors ---
$input = ['name' => '', 'email' => '', 'phone' => '', 'password' => ''];
$errors = ['name' => '', 'email' => '', 'phone' => '', 'password' => ''];
$successMessage = '';

// --- If form is submitted ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $input['name']     = sanitize($_POST['name'] ?? '');
    $input['email']    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $input['phone']    = sanitize($_POST['phone'] ?? '');
    $plainPassword     = sanitize($_POST['password'] ?? '');
    $input['password'] = password_hash($plainPassword, PASSWORD_DEFAULT);

    // Validate inputs
    $errors['name']     = validateName($input['name']);
    $errors['email']    = validateEmail($input['email']);
    $errors['phone']    = validatePhone($input['phone']);
    $errors['password'] = validatePassword($plainPassword); // Use plain password for length validation

    // 🔍 Check for duplicates (email or phone)
    if ($errors['email'] === '' || $errors['phone'] === '') {
        $dupQuery = "SELECT * FROM users WHERE email = ? OR phone = ?";
        $stmt = mysqli_prepare($conn, $dupQuery);
        mysqli_stmt_bind_param($stmt, "ss", $input['email'], $input['phone']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                if ($row['email'] === $input['email']) {
                    $errors['email'] = "Email already exists.";
                }
                if ($row['phone'] === $input['phone']) {
                    $errors['phone'] = "Phone number already exists.";
                }
            }
        }
        mysqli_stmt_close($stmt);
    }

    // ✅ Insert only if no errors
    if (
        $errors['name'] === '' &&
        $errors['email'] === '' &&
        $errors['phone'] === '' &&
        $errors['password'] === ''
    ) {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssss", $input['name'], $input['email'], $input['phone'], $input['password']);
            if (mysqli_stmt_execute($stmt)) {
                $successMessage = "Registration successful!";
                $input = ['name' => '', 'email' => '', 'phone' => '', 'password' => '']; // Clear form
            } else {
                echo "Error: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "Prepare failed: " . mysqli_error($conn);
        }
    }
}

// --- Helper functions ---
function sanitize(string $value): string {
    return htmlspecialchars(trim($value));
}

function validateName(string $name): string {
    if ($name === '') return "Name is required";
    if (strspn($name, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ ') !== strlen($name)) {
        return "Name must only contain letters and spaces";
    }
    return '';
}

function validateEmail(string $email): string {
    if ($email === '') return "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return "Invalid email format";
    return '';
}

function validatePhone(string $phone): string {
    if ($phone === '') return "Phone is required";
    if (!ctype_digit($phone)) return "Phone must contain only numbers";
    if (strlen($phone) < 10 || strlen($phone) > 15) return "Phone must be 10 to 15 digits";
    return '';
}

function validatePassword(string $password): string {
    if ($password === '') return "Password is required";
    if (strlen($password) < 6) return "Password must be at least 6 characters long";
    return '';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f8;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
            color: #575555ff;
        }

        form {
            width: 400px;
            margin: 30px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 50px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 1);
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: rgba(0, 0, 0, 1);
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 12px;
            margin-bottom: 10px;
            font-size: 14px;
            box-sizing: border-box;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #66afe9;
            outline: none;
            box-shadow: 0 0 4px rgba(102, 175, 233, 0.6);
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: -8px;
            margin-bottom: 10px;
            display: block;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px auto;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        input[type="submit"] {
            background-color: #4a13a8ff;
            color: white;
            border: none;
            padding: 10px 16px;
            font-size: 16px;
            border-radius: 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 0 4px rgba(219, 223, 226, 0.6);
        }

        input[type="submit"]:hover {
            background-color: #05b814d7;
        }

        .show-password {
            display: flex;
            align-items: center;
            font-size: 14px;
            margin-top: -8px;
            margin-bottom: 10px;
        }

        .show-password input {
            margin-right: 6px;
        }

        @media (max-width: 500px) {
            form {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<h2>Registration Form</h2>

<form method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?= $input['name'] ?>">
    <span class="error"><?= $errors['name'] ?></span>

    <label for="email">Email:</label>
    <input type="text" id="email" name="email" value="<?= $input['email'] ?>">
    <span class="error"><?= $errors['email'] ?></span>

    <label for="phone">Phone Number:</label>
    <input type="text" id="phone" name="phone" value="<?= $input['phone'] ?>">
    <span class="error"><?= $errors['phone'] ?></span>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password">
    <span class="error"><?= $errors['password'] ?></span>

    <div class="show-password">
        <input type="checkbox" id="showPassword" onclick="togglePassword()">
        <label for="showPassword">Show Password</label>
    </div>

    <input type="submit" value="Submit">
</form>

<!-- ✅ SUCCESS MESSAGE BELOW THE FORM -->
<?php if ($successMessage): ?>
    <div class="success-message"><?= $successMessage ?></div>
<?php endif; ?>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        passwordInput.type = passwordInput.type === "password" ? "text" : "password";
    }
</script>

</body>
</html>
