<?php

require_once __DIR__ . "/../../config/redis.php";


class Game {
    private $redis;

    public function __construct() {
        $this->redis = getRedis();
    }

    private function key($gameId) {
        return "tictactoe:game:" . $gameId;
    }

    public function createGame($gameId) {
        $state = [
            "board" => array_fill(0, 9, null),
            "xTurn" => true,
            "gameOver" => false,
            "winner" => null,
            "players" => ["X" => null, "O" => null]
        ];
        $this->redis->set($this->key($gameId), json_encode($state));
        return $state;
    }

    public function joinGame($gameId, $playerId) {
        $state = $this->getState($gameId);
        if ($state['players']['X'] === null) {
            $state['players']['X'] = $playerId;
        } elseif ($state['players']['O'] === null) {
            $state['players']['O'] = $playerId;
        }
        $this->saveState($gameId, $state);
        return $state;
    }
    public function reset($gameId) {
        $state = [
            "board" => array_fill(0, 9, null),
            "xTurn" => true,
            "gameOver" => false,
            "winner" => null,
            "players" => ["X" => $this->getState($gameId)['players']['X'] ?? null,
                        "O" => $this->getState($gameId)['players']['O'] ?? null]
        ];
        $this->saveState($gameId, $state);
        return $state;
    }

    public function getState($gameId) {
        return json_decode($this->redis->get($this->key($gameId)), true);
    }

    public function saveState($gameId, $state) {
        $this->redis->set($this->key($gameId), json_encode($state));
    }

    public function move($gameId, $playerId, $idx) {
        $state = $this->getState($gameId);
        $current = $state['xTurn'] ? 'X' : 'O';

        if (!$state['gameOver'] && $state['board'][$idx] === null &&
            $state['players'][$current] === $playerId) {

            $state['board'][$idx] = $current;
            $state['xTurn'] = !$state['xTurn'];

            // Проверка победы
            $winner = $this->checkWinner($state['board']);
            if ($winner) {
                $state['gameOver'] = true;
                $state['winner'] = $winner;
            } elseif (!in_array(null, $state['board'], true)) {
                // Ничья
                $state['gameOver'] = true;
                $state['winner'] = "Draw";
            }
        }

        $this->saveState($gameId, $state);
        return $state;
    }

    private function checkWinner($board) {
        $winningCombos = [
            [0,1,2], [3,4,5], [6,7,8], // строки
            [0,3,6], [1,4,7], [2,5,8], // столбцы
            [0,4,8], [2,4,6]           // диагонали
        ];

        foreach ($winningCombos as $combo) {
            [$a, $b, $c] = $combo;
            if ($board[$a] !== null &&
                $board[$a] === $board[$b] &&
                $board[$a] === $board[$c]) {
                return $board[$a]; // "X" или "O"
            }
        }
        return null;
    }
}

?>