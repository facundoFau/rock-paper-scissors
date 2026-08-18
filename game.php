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


}