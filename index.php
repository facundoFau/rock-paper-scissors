<?php
require 'game.php';
$game = new Game();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['move'])) {
        $game->play($_POST['move']);
    } elseif (isset($_POST['action']) && $_POST['action'] === 'reload') {
        $game->reload();
    }
}

$playerMove = $_SESSION['player_move'] ?? '';
$computerMove = $_SESSION['computer_move'] ?? '';

$playerBackground = $playerMove ? "url('images/{$playerMove}.png')" : "none";
$computerBackground = $computerMove ? "url('images/{$computerMove}.png')" : "none";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Rock Paper Scissor</title>
</head>
<body>
    <section class="game">
        <div class="title">Rock Paper Scissor</div>
        <div class="score">  
            <div class="playerScore" style="background-image: <?php echo $playerBackground; ?>">
                <h2>Player</h2>
                <p class="p-count count"><?php echo $_SESSION['player_score'] ?? 0; ?></p>
            </div>       
            <div class="computerScore" style="background-image: <?php echo $computerBackground; ?>">
                <h2>Computer</h2>
                <p class="c-count count"><?php echo $_SESSION['computer_score'] ?? 0; ?></p>
            </div>
        </div>
        <div class="move">Choose your move</div>
        <div class="movesleft">Moves Left: <?php echo $_SESSION['moves_left'] ?? 10; ?></div>
        <form method="post" action="index.php">
            <div class="options">
                <button class="move" name="move" value="rock">Rock</button>
                <button class="move" name="move" value="paper">Paper</button>
                <button class="move" name="move" value="scissors">Scissors</button>    
            </div>
        </form>
        <div class="result"><?php echo $_SESSION['result'] ?? '';?></div>
        <form method="post" action="index.php">
            <button class="reload" name="action" value="reload">Reload</button>
        </form>
    </section>
</body>
</html>