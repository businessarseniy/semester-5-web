<?php

require_once __DIR__ . "/../model/Game.php";


class GameController {
    private $game;

    public function __construct() {
        $this->game = new Game();
    }

    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $input = json_decode(file_get_contents("php://input"), true) ?? [];

        if ($method === 'POST') {
            if (isset($input['create'])) {
                $state = $this->game->createGame($input['gameId']);
            } elseif (isset($input['join'])) {
                $state = $this->game->joinGame($input['gameId'], $input['playerId']);
            } elseif (isset($input['move'])) {
                $state = $this->game->move($input['gameId'], $input['playerId'], $input['move']);
            } elseif (isset($input['reset'])) {
                $state = $this->game->reset($input['gameId']);
            } else {
                $state = $this->game->getState($input['gameId']);
            }
        } else {
            $state = $this->game->getState($input['gameId'] ?? null);
        }

        echo json_encode($state);
    }
}

?>