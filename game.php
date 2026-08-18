<?php
session_start();

class Game
{
    public $playerScore;
    public $computerScore;
    public $movesLeft;
    public $playerMove;
    public $computerMove;

    public function __construct()
    {
        $this->playerScore = $_SESSION['player_score'] ?? 0;
        $this->computerScore = $_SESSION['computer_score'] ?? 0;
        $this->movesLeft = $_SESSION['moves_left'] ?? 10;
        $this->playerMove = $_SESSION['player_move'] ?? '';
        $this->computerMove = $_SESSION['computer_move'] ?? '';
        $_SESSION['result'] = $_SESSION['result'] ?? 'Who wins?';
    }

    public function play($playerMove)
    {
        if ($this->movesLeft <= 0) {
        $_SESSION['result'] = "Game Over! Out of 10 moves, you won {$this->playerScore}; Computer won {$this->computerScore}; Tie " . (10 - $this->playerScore - $this->computerScore);
        return;
    }

        $this->playerMove = $playerMove;
        $this->computerMove = $this->generateComputerMove();
        $result = $this->determineWinner($this->playerMove, $this->computerMove);

        $this->updateScores($result);
        $this->movesLeft--;

        $_SESSION['player_score'] = $this->playerScore;
        $_SESSION['computer_score'] = $this->computerScore;
        $_SESSION['moves_left'] = $this->movesLeft;
        $_SESSION['player_move'] = $this->playerMove;
        $_SESSION['computer_move'] = $this->computerMove;
        $_SESSION['result'] = $result;

    }
        private function generateComputerMove()
    {
        $moves = ['rock', 'paper', 'scissors'];
        return $moves[array_rand($moves)];
    }

    private function determineWinner($playerMove, $computerMove)
    {
        if ($playerMove === $computerMove) {
            return "It's a draw!";
        }

        $winningMoves = [
            'rock' => 'scissors',
            'paper' => 'rock',
            'scissors' => 'paper',
        ];

        if ($winningMoves[$playerMove] === $computerMove) {
            return "Player wins!";
        } else {
            return "Computer wins!";
        }
    }

        private function updateScores($result)
    {
        if ($result === "Player wins!") {
            $this->playerScore++;
        } elseif ($result === "Computer wins!") {
            $this->computerScore++;
        }
    }
    public function reload()
    {
        session_destroy();
        header("Location: index.php");
    }
}