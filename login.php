<?php
session_start();
require_once 'database.php';

// If user is already logged in, redirect to the main page
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = get_db_connection();
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare('SELECT * FROM users WHERE username = :user');
    $stmt->bindValue(':user', $username, SQLITE3_TEXT);
    $result = $stmt->execute();
    $user = $result->fetchArray(SQLITE3_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error_message = 'Invalid username or password';
    }
}

// The rest of the file is the HTML form
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Turnamen Predictor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-slate-900 text-slate-300">

  <div class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md">
      <form id="login-form" action="login.php" method="POST" class="bg-slate-800 shadow-lg rounded-lg px-8 pt-6 pb-8 mb-4">
        <h1 class="text-3xl font-bold text-center text-indigo-400 mb-8">🧩 Predictor Login</h1>
        
        <?php if (!empty($error_message)):
        ?>
            <p class="bg-red-500/20 text-red-400 text-sm p-3 rounded-md mb-4"><?php
            echo htmlspecialchars($error_message);
            ?></p>
        <?php
        endif;
        ?>

        <div class="mb-4">
          <label class="block text-slate-300 text-sm font-bold mb-2" for="username">
            Username
          </label>
          <input class="shadow appearance-none border rounded w-full py-2 px-3 bg-slate-700 border-slate-600 text-slate-300 leading-tight focus:outline-none focus:shadow-outline" id="username" name="username" type="text" placeholder="Username" required>
        </div>
        <div class="mb-6">
          <label class="block text-slate-300 text-sm font-bold mb-2" for="password">
            Password
          </label>
          <input class="shadow appearance-none border rounded w-full py-2 px-3 bg-slate-700 border-slate-600 text-slate-300 mb-3 leading-tight focus:outline-none focus:shadow-outline" id="password" name="password" type="password" placeholder="******************" required>
        </div>
        <div class="flex items-center justify-between">
          <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full" type="submit">
            Sign In
          </button>
        </div>
        <p class="text-center text-slate-500 text-xs mt-4">
          Hint: admin / password
        </p>
      </form>
    </div>
  </div>

</body>
</html>