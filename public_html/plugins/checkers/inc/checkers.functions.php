<?php

/** 
 *  File: checkers.functions.php
 *  Path: plugins/checkers/inc/checkers.functions.php
 *  
 *  Русские шашки 8×8: логика, ходы, дамки, обязательное взятие
 *
 *  Web Application (Plugin) for CMF Cotonti v.1.0 compatible with PHP 8.5+, MySQL 8.4+
 *  Description=checkers: vs computer and PvP with clocks, sounds
 *  Version=1.0.1
 *  Date=2026-Nov-17
 *  Author=webitproff
 *  Copyright=webitproff https://github.com/webitproff/checkers-cotonti
 *  License: BSD
 */

defined('COT_CODE') or die('Wrong URL.');

/** Начальная расстановка: белые снизу (1/2), чёрные сверху (-1/-2) */
function checkers_initial_board(): array
{
	$b = array_fill(0, 8, array_fill(0, 8, 0));
	for ($r = 0; $r < 8; $r++) {
		for ($c = 0; $c < 8; $c++) {
			if (($r + $c) % 2 === 1) {
				if ($r < 3) {
					$b[$r][$c] = -1; // black man
				} elseif ($r > 4) {
					$b[$r][$c] = 1; // white man
				}
			}
		}
	}
	return $b;
}

function checkers_is_dark(int $r, int $c): bool
{
	return ($r + $c) % 2 === 1;
}

function checkers_side_of(int $piece): int
{
	if ($piece > 0) {
		return 1;
	}
	if ($piece < 0) {
		return -1;
	}
	return 0;
}

function checkers_is_king(int $piece): bool
{
	return abs($piece) === 2;
}

function checkers_in_bounds(int $r, int $c): bool
{
	return $r >= 0 && $r <= 7 && $c >= 0 && $c <= 7;
}

/**
 * Все простые ходы (без взятия) для стороны $side (1 white / -1 black)
 */
function checkers_simple_moves(array $board, int $side): array
{
	$moves = [];
	$dirsMan = $side === 1
		? [[-1, -1], [-1, 1]]
		: [[1, -1], [1, 1]];
	$dirsKing = [[-1, -1], [-1, 1], [1, -1], [1, 1]];

	for ($r = 0; $r < 8; $r++) {
		for ($c = 0; $c < 8; $c++) {
			$p = (int) ($board[$r][$c] ?? 0);
			if (checkers_side_of($p) !== $side) {
				continue;
			}
			$isKing = checkers_is_king($p);
			if ($isKing) {
				foreach ($dirsKing as [$dr, $dc]) {
					$nr = $r + $dr;
					$nc = $c + $dc;
					while (checkers_in_bounds($nr, $nc) && checkers_is_dark($nr, $nc)) {
						if ((int) $board[$nr][$nc] !== 0) {
							break;
						}
						$moves[] = ['fr' => $r, 'fc' => $c, 'tr' => $nr, 'tc' => $nc, 'captures' => []];
						$nr += $dr;
						$nc += $dc;
					}
				}
			} else {
				foreach ($dirsMan as [$dr, $dc]) {
					$nr = $r + $dr;
					$nc = $c + $dc;
					if (checkers_in_bounds($nr, $nc) && checkers_is_dark($nr, $nc) && (int) $board[$nr][$nc] === 0) {
						$moves[] = ['fr' => $r, 'fc' => $c, 'tr' => $nr, 'tc' => $nc, 'captures' => []];
					}
				}
			}
		}
	}
	return $moves;
}

/**
 * Все взятия с данной клетки (включая цепочки). Возвращает список завершённых путей.
 */
function checkers_captures_from(array $board, int $r, int $c, array $captured = []): array
{
	$p = (int) $board[$r][$c];
	$side = checkers_side_of($p);
	if ($side === 0) {
		return [];
	}
	$isKing = checkers_is_king($p);
	$dirs = [[-1, -1], [-1, 1], [1, -1], [1, 1]];
	$results = [];

	foreach ($dirs as [$dr, $dc]) {
		if ($isKing) {
			$nr = $r + $dr;
			$nc = $c + $dc;
			$enemyR = $enemyC = null;
			while (checkers_in_bounds($nr, $nc) && checkers_is_dark($nr, $nc)) {
				$cell = (int) $board[$nr][$nc];
				if ($cell === 0) {
					if ($enemyR !== null) {
						// land after enemy
						$key = $enemyR . '_' . $enemyC;
						if (!isset($captured[$key])) {
							$nb = $board;
							$nb[$r][$c] = 0;
							$nb[$enemyR][$enemyC] = 0;
							$nb[$nr][$nc] = $p;
							$cap = $captured;
							$cap[$key] = true;
							$cont = checkers_captures_from($nb, $nr, $nc, $cap);
							$pathCap = array_merge(array_map(static function ($k) {
								[$a, $b] = explode('_', $k);
								return [(int) $a, (int) $b];
							}, array_keys($cap)), []);
							if ($cont) {
								foreach ($cont as $m) {
									$results[] = $m;
								}
							} else {
								$results[] = [
									'fr' => $r, 'fc' => $c, 'tr' => $nr, 'tc' => $nc,
									'captures' => array_map(static function ($k) {
										[$a, $b] = explode('_', $k);
										return [(int) $a, (int) $b];
									}, array_keys($cap)),
									'board' => $nb,
								];
							}
						}
						// can continue further along ray after landing? handled by recursion
					}
					$nr += $dr;
					$nc += $dc;
					continue;
				}
				if (checkers_side_of($cell) === $side) {
					break;
				}
				// enemy
				if ($enemyR !== null) {
					break; // second piece on ray
				}
				$enemyR = $nr;
				$enemyC = $nc;
				$nr += $dr;
				$nc += $dc;
			}
		} else {
			// man: jump over adjacent enemy onto empty dark square
			$er = $r + $dr;
			$ec = $c + $dc;
			$lr = $r + 2 * $dr;
			$lc = $c + 2 * $dc;
			if (!checkers_in_bounds($lr, $lc) || !checkers_is_dark($lr, $lc)) {
				continue;
			}
			$enemy = (int) ($board[$er][$ec] ?? 0);
			$land = (int) ($board[$lr][$lc] ?? 0);
			$key = $er . '_' . $ec;
			if (checkers_side_of($enemy) === -$side && $land === 0 && !isset($captured[$key])) {
				$nb = $board;
				$nb[$r][$c] = 0;
				$nb[$er][$ec] = 0;
				$nb[$lr][$lc] = $p;
				$cap = $captured;
				$cap[$key] = true;
				$cont = checkers_captures_from($nb, $lr, $lc, $cap);
				if ($cont) {
					foreach ($cont as $m) {
						// fix origin to original start of chain
						$m['fr'] = $r;
						$m['fc'] = $c;
						// merge - actually recursion returns from intermediate; rebuild captures
						$results[] = $m;
					}
				} else {
					$results[] = [
						'fr' => $r, 'fc' => $c, 'tr' => $lr, 'tc' => $lc,
						'captures' => array_map(static function ($k) {
							[$a, $b] = explode('_', $k);
							return [(int) $a, (int) $b];
						}, array_keys($cap)),
						'board' => $nb,
					];
				}
			}
		}
	}

	// For multi-jump recursion, moves have wrong fr/fc on nested - normalize in checkers_all_captures
	return $results;
}

/**
 * Все обязательные взятия для стороны (максимальные цепочки как отдельные варианты хода)
 */
function checkers_all_captures(array $board, int $side): array
{
	$all = [];
	for ($r = 0; $r < 8; $r++) {
		for ($c = 0; $c < 8; $c++) {
			if (checkers_side_of((int) $board[$r][$c]) !== $side) {
				continue;
			}
			$from = checkers_captures_from($board, $r, $c, []);
			foreach ($from as $m) {
				$m['fr'] = $r;
				$m['fc'] = $c;
				$all[] = $m;
			}
		}
	}
	return $all;
}

/**
 * Легальные ходы: если есть взятия — только они
 */
function checkers_legal_moves(array $board, int $side, ?array $mustFrom = null): array
{
	$caps = checkers_all_captures($board, $side);
	if ($mustFrom !== null) {
		[$mr, $mc] = $mustFrom;
		$caps = array_values(array_filter($caps, static function ($m) use ($mr, $mc) {
			return (int) $m['fr'] === $mr && (int) $m['fc'] === $mc;
		}));
		return $caps;
	}
	if ($caps) {
		return $caps;
	}
	return checkers_simple_moves($board, $side);
}

function checkers_apply_move(array $board, array $move): array
{
	$fr = (int) $move['fr'];
	$fc = (int) $move['fc'];
	$tr = (int) $move['tr'];
	$tc = (int) $move['tc'];
	$p = (int) $board[$fr][$fc];
	$board[$fr][$fc] = 0;
	foreach ($move['captures'] ?? [] as $cap) {
		$board[(int) $cap[0]][(int) $cap[1]] = 0;
	}
	// promotion
	if ($p === 1 && $tr === 0) {
		$p = 2;
	}
	if ($p === -1 && $tr === 7) {
		$p = -2;
	}
	$board[$tr][$tc] = $p;
	return $board;
}


/**
 * Проверка окончания: нет шашек или нет ходов у стороны
 */
function checkers_side_lost(array $board, int $side): bool
{
    if (checkers_count_pieces($board, $side) === 0) {
        return true;
    }
    return !checkers_has_any_move($board, $side);
}

function checkers_has_any_move(array $board, int $side): bool
{
	return count(checkers_legal_moves($board, $side)) > 0;
}

function checkers_count_pieces(array $board, int $side): int
{
	$n = 0;
	for ($r = 0; $r < 8; $r++) {
		for ($c = 0; $c < 8; $c++) {
			if (checkers_side_of((int) $board[$r][$c]) === $side) {
				$n++;
			}
		}
	}
	return $n;
}

function checkers_update_stats(int $winnerId, int $loserId, bool $draw = false): void
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	if ($draw) {
		foreach ([$winnerId, $loserId] as $uid) {
			if ($uid > 0) {
				$db->query(
					"INSERT INTO {$db_x}checkers_stats (user_id, wins, losses, draws, rating)
					 VALUES (?, 0, 0, 1, 1000)
					 ON DUPLICATE KEY UPDATE draws = draws + 1",
					[$uid]
				);
			}
		}
		return;
	}
	if ($winnerId > 0) {
		$db->query(
			"INSERT INTO {$db_x}checkers_stats (user_id, wins, losses, draws, rating)
			 VALUES (?, 1, 0, 0, 1016)
			 ON DUPLICATE KEY UPDATE wins = wins + 1, rating = rating + 16",
			[$winnerId]
		);
	}
	if ($loserId > 0) {
		$db->query(
			"INSERT INTO {$db_x}checkers_stats (user_id, wins, losses, draws, rating)
			 VALUES (?, 0, 1, 0, 984)
			 ON DUPLICATE KEY UPDATE losses = losses + 1, rating = GREATEST(0, rating - 16)",
			[$loserId]
		);
	}
}

function checkers_count_active(int $userId): int
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	return (int) $db->query(
		"SELECT COUNT(*) FROM {$db_x}checkers_games
		 WHERE (player1_id = ? OR player2_id = ?) AND status IN ('waiting', 'active')",
		[$userId, $userId]
	)->fetchColumn();
}

function checkers_create_game(int $userId, string $mode): array
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	$L = Cot::$L;

	if ($mode !== 'ai' && $mode !== 'pvp') {
		return ['success' => false, 'message' => $L['checkers_err_unknown'] ?? 'Error'];
	}

	$max = (int) (Cot::$cfg['plugin']['checkers']['max_active_games'] ?? 3);
	if ($max < 1) {
		$max = 3;
	}
	if (checkers_count_active($userId) >= $max) {
		return ['success' => false, 'message' => $L['checkers_err_limit_hint'] ?? $L['checkers_err_limit']];
	}

	$now = date('Y-m-d H:i:s');
	$board = checkers_initial_board();

	if ($mode === 'ai') {
		// AI = player1 (black, id 0), human = player2 (white) — human moves first as white? 
		// Standard: white first. Human is white = player1.
		$db->insert($db_x . 'checkers_games', [
			'player1_id'    => $userId,
			'player2_id'    => 0,
			'board'         => json_encode($board),
			'status'        => 'active',
			'turn'          => 1,
			'must_continue' => null,
			'created_at'    => $now,
			'updated_at'    => $now,
		]);
		return ['success' => true, 'game_id' => (int) $db->lastInsertId(), 'mode' => 'ai'];
	}

	$db->insert($db_x . 'checkers_games', [
		'player1_id'    => $userId,
		'player2_id'    => null,
		'board'         => json_encode($board),
		'status'        => 'waiting',
		'turn'          => 1,
		'must_continue' => null,
		'created_at'    => $now,
		'updated_at'    => $now,
	]);
	return ['success' => true, 'game_id' => (int) $db->lastInsertId(), 'mode' => 'pvp'];
}

function checkers_join_game(int $userId, int $gameId): array
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	$L = Cot::$L;

	$game = $db->query(
		"SELECT * FROM {$db_x}checkers_games
		 WHERE game_id = ? AND status = 'waiting' AND player2_id IS NULL AND player1_id <> 0",
		[$gameId]
	)->fetch();
	if (!$game) {
		return ['success' => false, 'message' => $L['checkers_err_no_game']];
	}
	if ((int) $game['player1_id'] === $userId) {
		return ['success' => false, 'message' => $L['checkers_err_own_game']];
	}
	$db->update($db_x . 'checkers_games', [
		'player2_id' => $userId,
		'status'     => 'active',
		'updated_at' => date('Y-m-d H:i:s'),
	], 'game_id = ?', [$gameId]);
	return ['success' => true, 'game_id' => $gameId];
}

function checkers_find_move(array $legal, int $fr, int $fc, int $tr, int $tc): ?array
{
	foreach ($legal as $m) {
		if ((int) $m['fr'] === $fr && (int) $m['fc'] === $fc && (int) $m['tr'] === $tr && (int) $m['tc'] === $tc) {
			return $m;
		}
	}
	return null;
}

function checkers_move(int $userId, int $gameId, int $fr, int $fc, int $tr, int $tc): array
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	$L = Cot::$L;

	$game = $db->query(
		"SELECT * FROM {$db_x}checkers_games WHERE game_id = ? AND status = 'active'",
		[$gameId]
	)->fetch();
	if (!$game) {
		return ['success' => false, 'message' => $L['checkers_err_no_game']];
	}

	$isP1 = ((int) $game['player1_id'] === $userId);
	$isP2 = ((int) $game['player2_id'] === $userId);
	// AI game: human is p1, AI is p2=0
	if ((int) $game['player2_id'] === 0 && $isP1) {
		// ok
	} elseif (!$isP1 && !$isP2) {
		return ['success' => false, 'message' => $L['checkers_err_access']];
	}

	$myTurnNum = $isP1 ? 1 : 2;
	if ((int) $game['player2_id'] === 0) {
		$myTurnNum = 1; // human always turn 1 side white
	}
	if ((int) $game['turn'] !== $myTurnNum) {
		return ['success' => false, 'message' => $L['checkers_status_not_your_turn']];
	}

	$side = $isP1 ? 1 : -1;
	if ((int) $game['player2_id'] === 0) {
		$side = 1; // human white
	}

	$board = json_decode($game['board'], true) ?: checkers_initial_board();
	$must = null;
	if (!empty($game['must_continue'])) {
		$parts = explode('_', $game['must_continue']);
		if (count($parts) === 2) {
			$must = [(int) $parts[0], (int) $parts[1]];
		}
	}

	$legal = checkers_legal_moves($board, $side, $must);
	$move = checkers_find_move($legal, $fr, $fc, $tr, $tc);
	if (!$move) {
		return ['success' => false, 'message' => $L['checkers_err_illegal']];
	}

	$board = checkers_apply_move($board, $move);
	$captured = !empty($move['captures']);

	// Multi-jump continuation from landing square
	$mustContinue = null;
	$nextTurn = $isP1 ? 2 : 1;
	if ((int) $game['player2_id'] === 0) {
		$nextTurn = 2; // AI turn
	}

	if ($captured) {
		$more = checkers_captures_from($board, $tr, $tc, []);
		if ($more) {
			$mustContinue = $tr . '_' . $tc;
			$nextTurn = $myTurnNum; // same player continues
		}
	}

	$data = [
		'board'         => json_encode($board),
		'turn'          => $nextTurn,
		'must_continue' => $mustContinue,
		'updated_at'    => date('Y-m-d H:i:s'),
	];

	$oppSide = -$side;
	$finished = false;
	$winnerId = null;
	if ($mustContinue === null && checkers_side_lost($board, $oppSide)) {
		$finished = true;
		$winnerId = $userId;
		$data['status'] = 'finished';
		$data['winner_id'] = $winnerId;
		$loser = $isP1 ? (int) $game['player2_id'] : (int) $game['player1_id'];
		checkers_update_stats($winnerId, $loser);
	}

	$db->update($db_x . 'checkers_games', $data, 'game_id = ?', [$gameId]);

	return [
		'success'       => true,
		'board'         => $board,
		'turn'          => $nextTurn,
		'must_continue' => $mustContinue,
		'captured'      => $captured,
		'finished'      => $finished,
		'you_won'       => $finished,
	];
}

function checkers_ai_move(int $userId, int $gameId): array
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	$L = Cot::$L;

	$game = $db->query(
		"SELECT * FROM {$db_x}checkers_games
		 WHERE game_id = ? AND status = 'active' AND player2_id = 0 AND player1_id = ?",
		[$gameId, $userId]
	)->fetch();
	if (!$game) {
		return ['success' => false, 'message' => $L['checkers_err_no_game']];
	}
	if ((int) $game['turn'] !== 2) {
		return ['success' => false, 'message' => $L['checkers_err_not_ai_turn']];
	}

	$board = json_decode($game['board'], true) ?: [];
	$must = null;
	if (!empty($game['must_continue'])) {
		$parts = explode('_', $game['must_continue']);
		if (count($parts) === 2) {
			$must = [(int) $parts[0], (int) $parts[1]];
		}
	}

	$legal = checkers_legal_moves($board, -1, $must);
	if (!$legal) {
		$db->update($db_x . 'checkers_games', [
			'status'     => 'finished',
			'winner_id'  => $userId,
			'updated_at' => date('Y-m-d H:i:s'),
		], 'game_id = ?', [$gameId]);
		checkers_update_stats($userId, 0);
		return ['success' => true, 'finished' => true, 'you_won' => true, 'board' => $board];
	}

	// Prefer captures / longer captures
	usort($legal, static function ($a, $b) {
		return count($b['captures'] ?? []) <=> count($a['captures'] ?? []);
	});
	$top = count($legal[0]['captures'] ?? []);
	$candidates = array_values(array_filter($legal, static function ($m) use ($top) {
		return count($m['captures'] ?? []) === $top;
	}));
	$move = $candidates[array_rand($candidates)];
	$board = checkers_apply_move($board, $move);
	$captured = !empty($move['captures']);

	$mustContinue = null;
	$nextTurn = 1;
	if ($captured) {
		$more = checkers_captures_from($board, (int) $move['tr'], (int) $move['tc'], []);
		if ($more) {
			$mustContinue = $move['tr'] . '_' . $move['tc'];
			$nextTurn = 2;
		}
	}

	$data = [
		'board'         => json_encode($board),
		'turn'          => $nextTurn,
		'must_continue' => $mustContinue,
		'updated_at'    => date('Y-m-d H:i:s'),
	];

	$finished = false;
	if ($mustContinue === null && checkers_side_lost($board, 1)) {
		$finished = true;
		$data['status'] = 'finished';
		$data['winner_id'] = 0;
		checkers_update_stats(0, $userId);
	}

	$db->update($db_x . 'checkers_games', $data, 'game_id = ?', [$gameId]);

	return [
		'success'       => true,
		'board'         => $board,
		'move'          => $move,
		'turn'          => $nextTurn,
		'must_continue' => $mustContinue,
		'captured'      => $captured,
		'finished'      => $finished,
		'you_won'       => false,
	];
}

function checkers_get_state(int $userId, int $gameId): array
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	$L = Cot::$L;

	$game = $db->query("SELECT * FROM {$db_x}checkers_games WHERE game_id = ?", [$gameId])->fetch();
	if (!$game) {
		return ['success' => false, 'message' => $L['checkers_err_no_game']];
	}

	$isP1 = ((int) $game['player1_id'] === $userId);
	$isP2 = ((int) $game['player2_id'] === $userId);
	if (!$isP1 && !$isP2 && !((int) $game['player2_id'] === 0 && $isP1)) {
		if (!$isP1 && !$isP2) {
			return ['success' => false, 'message' => $L['checkers_err_access']];
		}
	}

	$side = $isP1 ? 1 : -1;
	$myTurnNum = $isP1 ? 1 : 2;
	$board = json_decode($game['board'], true) ?: [];
	$must = null;
	if (!empty($game['must_continue'])) {
		$parts = explode('_', $game['must_continue']);
		if (count($parts) === 2) {
			$must = [(int) $parts[0], (int) $parts[1]];
		}
	}

	// Авто-завершение «зависших» партий, где ходов уже нет
	if ($game['status'] === 'active') {
		$turnSide = ((int) $game['turn'] === 1) ? 1 : -1;
		// сторона, которая должна ходить, но не может — проиграла
		if (empty($game['must_continue']) && checkers_side_lost($board, $turnSide)) {
			$winnerSide = -$turnSide;
			$winnerIdFix = null;
			if ($winnerSide === 1) {
				$winnerIdFix = (int) $game['player1_id'];
			} else {
				$winnerIdFix = (int) $game['player2_id']; // 0 = AI
			}
			$loserIdFix = ($winnerIdFix === (int) $game['player1_id'])
				? (int) $game['player2_id']
				: (int) $game['player1_id'];
			$db->update($db_x . 'checkers_games', [
				'status'     => 'finished',
				'winner_id'  => $winnerIdFix,
				'updated_at' => date('Y-m-d H:i:s'),
			], "game_id = ? AND status = 'active'", [$gameId]);
			checkers_update_stats((int) $winnerIdFix, (int) $loserIdFix);
			$game['status'] = 'finished';
			$game['winner_id'] = $winnerIdFix;
		}
	}

	$legal = [];
	if ($game['status'] === 'active' && (int) $game['turn'] === $myTurnNum) {
		$legal = checkers_legal_moves($board, $side, $must);
	}

	$winnerId = $game['winner_id'] !== null ? (int) $game['winner_id'] : null;
	$youWon = ($game['status'] === 'finished' && $winnerId === $userId);
	$youLost = ($game['status'] === 'finished' && !$youWon && $winnerId !== null);

	return [
		'success'       => true,
		'status'        => $game['status'],
		'turn'          => (int) $game['turn'],
		'my_side'       => $side,
		'my_turn_num'   => $myTurnNum,
		'board'         => $board,
		'legal'         => $legal,
		'must_continue' => $game['must_continue'],
		'winner_id'     => $winnerId,
		'you_won'       => $youWon,
		'you_lost'      => $youLost,
		'mode'          => ((int) $game['player2_id'] === 0) ? 'ai' : 'pvp',
	];
}

function checkers_list_waiting(int $userId): array
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	$rows = $db->query(
		"SELECT game_id, player1_id, created_at FROM {$db_x}checkers_games
		 WHERE status = 'waiting' AND player2_id IS NULL AND player1_id <> 0 AND player1_id <> ?
		 ORDER BY created_at DESC LIMIT 20",
		[$userId]
	)->fetchAll();
	return ['success' => true, 'games' => $rows ?: []];
}

function checkers_list_my_games(int $userId, int $limit = 30): array
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	$rows = $db->query(
		"SELECT game_id, player1_id, player2_id, status, turn, winner_id, created_at, updated_at
		 FROM {$db_x}checkers_games
		 WHERE player1_id = ? OR player2_id = ?
		 ORDER BY updated_at DESC LIMIT " . (int) $limit,
		[$userId, $userId]
	)->fetchAll();
	return ['success' => true, 'games' => $rows ?: []];
}

function checkers_abandon_game(int $userId, int $gameId): array
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	$L = Cot::$L;

	$game = $db->query(
		"SELECT * FROM {$db_x}checkers_games WHERE game_id = ? AND status IN ('waiting', 'active')",
		[$gameId]
	)->fetch();
	if (!$game) {
		return ['success' => false, 'message' => $L['checkers_err_no_game']];
	}
	$isP1 = ((int) $game['player1_id'] === $userId);
	$isP2 = ((int) $game['player2_id'] === $userId);
	if (!$isP1 && !$isP2) {
		return ['success' => false, 'message' => $L['checkers_err_access']];
	}

	if ($game['status'] === 'waiting') {
		$db->update($db_x . 'checkers_games', [
			'status'     => 'finished',
			'winner_id'  => null,
			'updated_at' => date('Y-m-d H:i:s'),
		], 'game_id = ?', [$gameId]);
		return ['success' => true, 'message' => $L['checkers_abandoned'] ?? 'OK'];
	}

	$winner = $isP1 ? (int) $game['player2_id'] : (int) $game['player1_id'];
	$db->update($db_x . 'checkers_games', [
		'status'     => 'finished',
		'winner_id'  => $winner,
		'updated_at' => date('Y-m-d H:i:s'),
	], 'game_id = ?', [$gameId]);
	checkers_update_stats($winner, $userId);
	return ['success' => true, 'message' => $L['checkers_status_lose'] ?? 'Lose'];
}

function checkers_surrender(int $userId, int $gameId): array
{
	return checkers_abandon_game($userId, $gameId);
}

function checkers_user_stats(int $userId): array
{
	$db = Cot::$db;
	$db_x = Cot::$db_x;
	$row = $db->query(
		"SELECT wins, losses, draws, rating FROM {$db_x}checkers_stats WHERE user_id = ?",
		[$userId]
	)->fetch();
	return [
		'success' => true,
		'stats'   => $row ?: ['wins' => 0, 'losses' => 0, 'draws' => 0, 'rating' => 1000],
	];
}
