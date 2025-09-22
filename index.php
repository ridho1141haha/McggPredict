<?php
session_start();
require_once 'predictor_logic.php';

// If user is not logged in, redirect to the login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// The rest of the file is the predictor application
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Turnamen Predictor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-slate-900 text-slate-300">
    <div class="container mx-auto p-4 max-w-4xl">
        <header class="text-center my-8">
            <div class="flex justify-between items-center">
                <span class="text-slate-400">Welcome, <?php
                echo htmlspecialchars($_SESSION['username']);
                ?>!</span>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-md text-sm">Logout</a>
            </div>
            <h1 class="text-4xl font-bold text-indigo-400 mt-4">🧩 Turnamen Predictor</h1>
            <p class="text-slate-400 mt-2 text-lg">Isi nama pemain, pilih lawan di 3 ronde awal, dan biarkan sistem memprediksi sisanya.</p>
        </header>

        <main>
            <?php
            // Main logic router for the predictor page
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
                if ($_POST['action'] === 'generate_rounds') {
                    display_round_selection_form($_POST['players']);
                } elseif ($_POST['action'] === 'solve') {
                    display_prediction_results($_POST['players'], $_POST['rounds']);
                }
            } else {
                display_player_input_form();
            }
            ?>
        </main>
    </div>
</body>
</html>