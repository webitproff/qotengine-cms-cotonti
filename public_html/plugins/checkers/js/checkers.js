
/** 
 *  checkers.js
 *  plugins/checkers/js/checkers.js
 *  
 *  Web Application (Plugin) for CMF Cotonti v.1.0 compatible with PHP 8.5+, MySQL 8.4+
 *
 *  Description=checkers: vs computer and PvP with clocks, sounds
 *  Version=1.0.1
 *  Date=2026-Nov-17
 *  Author=webitproff
 *  Copyright=webitproff https://github.com/webitproff/checkers-cotonti
 *  License: BSD
 */
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    var root = document.getElementById('checkers-game');
    if (!root) return;

    var boardEl = document.getElementById('checkers-board');
    var statusEl = document.getElementById('checkers-status');
    var waitEl = document.getElementById('checkers-waiting');
    var statsEl = document.getElementById('checkers-stats');
    var toastEl = document.getElementById('checkers-toast');
    var msgEl = document.getElementById('msg-board');
    var surBtn = document.getElementById('btn-surrender');

    var AJAX = root.dataset.ajaxUrl;
    var XK = root.dataset.xk;
    var POLL = parseInt(root.dataset.pollInterval, 10) || 2200;

    var gid = parseInt(root.dataset.gameId || '0', 10) || null;
    var mode = null, mySide = 1, myTurnNum = 1, turn = 1;
    var board = [], legal = [], selected = null, poll = null, busy = false, gameOver = false;

    function api(action, data) {
      var f = new FormData();
      f.append('action', action);
      f.append('x', XK);
      data = data || {};
      Object.keys(data).forEach(function (k) { f.append(k, data[k]); });
      return fetch(AJAX, { method: 'POST', body: f, credentials: 'same-origin' })
        .then(function (r) { return r.json(); });
    }

    function setStatus(msg, type) {
      if (!statusEl) return;
      statusEl.textContent = msg;
      statusEl.className = 'alert alert-' + (type || 'info');
    }

    function toast(msg, type) {
      if (!toastEl || !msg) return;
      toastEl.textContent = msg;
      toastEl.className = 'checkers-toast show ' + (type || '');
      clearTimeout(toast._t);
      toast._t = setTimeout(function () { toastEl.classList.remove('show'); }, 2500);
    }

    function boardMsg(msg) {
      if (!msgEl || !msg) return;
      msgEl.innerHTML = '<span>' + msg + '</span>';
      msgEl.classList.add('show');
      clearTimeout(boardMsg._t);
      boardMsg._t = setTimeout(function () { msgEl.classList.remove('show'); }, 2200);
    }

    // sounds
    var soundOn = true;
    try { soundOn = localStorage.getItem('ck_sound') !== '0'; } catch (e) {}
    var audioCtx = null;
    function ensureAudio() {
      if (!audioCtx) {
        var AC = window.AudioContext || window.webkitAudioContext;
        if (AC) audioCtx = new AC();
      }
      if (audioCtx && audioCtx.state === 'suspended') audioCtx.resume().catch(function () {});
      return audioCtx;
    }
    function beep(freq, dur, type, vol, when) {
      if (!soundOn) return;
      var ctx = ensureAudio();
      if (!ctx) return;
      var t0 = ctx.currentTime + (when || 0);
      var o = ctx.createOscillator();
      var g = ctx.createGain();
      o.type = type || 'square';
      o.frequency.setValueAtTime(freq, t0);
      g.gain.setValueAtTime(0.0001, t0);
      g.gain.exponentialRampToValueAtTime(vol || 0.1, t0 + 0.01);
      g.gain.exponentialRampToValueAtTime(0.0001, t0 + dur);
      o.connect(g); g.connect(ctx.destination);
      o.start(t0); o.stop(t0 + dur + 0.02);
    }
    function playSound(k) {
      if (k === 'move') beep(400, 0.06, 'sine', 0.06);
      else if (k === 'capture') { beep(300, 0.08, 'square', 0.1); beep(200, 0.1, 'square', 0.08, 0.08); }
      else if (k === 'win') { beep(523, 0.1, 'square', 0.1); beep(659, 0.1, 'square', 0.1, 0.1); beep(784, 0.2, 'square', 0.1, 0.2); }
      else if (k === 'lose') { beep(250, 0.15, 'triangle', 0.1); beep(150, 0.25, 'triangle', 0.1, 0.15); }
    }
    var btnSound = document.getElementById('btn-sound');
    if (btnSound) {
      function syncSound() {
        btnSound.textContent = soundOn ? (btnSound.dataset.on || 'Звук вкл') : (btnSound.dataset.off || 'Звук выкл');
      }
      syncSound();
      btnSound.addEventListener('click', function () {
        soundOn = !soundOn;
        try { localStorage.setItem('ck_sound', soundOn ? '1' : '0'); } catch (e) {}
        syncSound();
      });
    }

    function pieceClass(v) {
      if (!v) return '';
      var cls = 'ck-piece ' + (v > 0 ? 'white' : 'black');
      if (Math.abs(v) === 2) cls += ' king';
      return cls;
    }

    function movesFrom(r, c) {
      return legal.filter(function (m) { return m.fr === r && m.fc === c; });
    }

    function render() {
      if (!boardEl) return;
      boardEl.innerHTML = '';
      var hints = {};
      if (selected) {
        movesFrom(selected.r, selected.c).forEach(function (m) {
          hints[m.tr + '_' + m.tc] = true;
        });
      }
      for (var r = 0; r < 8; r++) {
        for (var c = 0; c < 8; c++) {
          (function (r, c) {
            var cell = document.createElement('button');
            cell.type = 'button';
            cell.className = 'ck-cell ' + (((r + c) % 2 === 1) ? 'dark' : 'light');
            cell.dataset.r = r;
            cell.dataset.c = c;
            var v = (board[r] && board[r][c]) ? board[r][c] : 0;
            if (v) {
              var p = document.createElement('div');
              p.className = pieceClass(v);
              cell.appendChild(p);
            }
            if (selected && selected.r === r && selected.c === c) cell.classList.add('selected');
            if (hints[r + '_' + c]) cell.classList.add('hint');
            if ((r + c) % 2 === 1) {
              cell.addEventListener('click', function () { onCell(r, c); });
            }
            boardEl.appendChild(cell);
          })(r, c);
        }
      }
    }

    function onCell(r, c) {
      if (busy || !gid || gameOver) return;
      if (turn !== myTurnNum) {
        setStatus('Сейчас не ваш ход', 'warning');
        return;
      }
      var v = (board[r] && board[r][c]) ? board[r][c] : 0;
      var side = v > 0 ? 1 : (v < 0 ? -1 : 0);

      if (selected) {
        var m = legal.find(function (x) {
          return x.fr === selected.r && x.fc === selected.c && x.tr === r && x.tc === c;
        });
        if (m) {
          doMove(selected.r, selected.c, r, c);
          selected = null;
          return;
        }
      }
      if (side === mySide && movesFrom(r, c).length) {
        selected = { r: r, c: c };
        render();
      } else {
        selected = null;
        render();
      }
    }

    function doMove(fr, fc, tr, tc) {
      busy = true;
      api('move', { game_id: gid, fr: fr, fc: fc, tr: tr, tc: tc }).then(function (r) {
        busy = false;
        if (!r.success) {
          setStatus(r.message || 'Ошибка', 'danger');
          toast(r.message || 'Ошибка', 'danger');
          refreshState();
          return;
        }
        board = r.board || board;
        turn = r.turn;
        if (r.captured) playSound('capture');
        else playSound('move');
        boardMsg(r.captured ? 'Взятие!' : 'Ход');

        if (r.finished) {
          endGame(!!r.you_won);
          return;
        }
        if (r.must_continue) {
          setStatus('Бейте дальше этой шашкой', 'warning');
          refreshState();
          return;
        }
        if (mode === 'ai') {
          setStatus('Ход компьютера...', 'info');
          legal = [];
          render();
          runAiTurn();
        } else {
          setStatus('Ход соперника...', 'info');
          startPoll();
          refreshState();
        }
      }).catch(function () { busy = false; refreshState(); });
    }

    function endGame(won) {
      gameOver = true;
      stopPoll();
      legal = [];
      selected = null;
      if (won) {
        setStatus('Победа!', 'success');
        playSound('win');
        toast('Победа!', 'success');
        boardMsg('Победа!');
      } else {
        setStatus('Поражение', 'danger');
        playSound('lose');
        toast('Поражение', 'danger');
        boardMsg('Поражение');
      }
      render();
    }

    /** AI ходит, пока ход компьютера или цепочка взятий; потом refresh */
    function runAiTurn() {
      if (gameOver || !gid) return;
      busy = true;
      api('aimove', { game_id: gid }).then(function (a) {
        busy = false;
        if (!a.success) {
          // возможно партия уже закончена на сервере
          refreshState();
          return;
        }
        board = a.board || board;
        turn = a.turn;
        if (a.captured) playSound('capture');
        else playSound('move');
        if (a.finished) {
          endGame(!!a.you_won);
          return;
        }
        if (a.must_continue || turn === 2) {
          render();
          setTimeout(runAiTurn, 380);
          return;
        }
        // ход снова наш
        refreshState();
      }).catch(function () {
        busy = false;
        refreshState();
      });
    }

    function refreshState() {
      if (!gid) return;
      api('state', { game_id: gid }).then(function (s) {
        if (!s.success) return;
        board = s.board || [];
        legal = s.legal || [];
        turn = s.turn;
        mySide = s.my_side;
        myTurnNum = s.my_turn_num;
        mode = s.mode || mode;
        selected = null;
        if (s.status === 'finished') {
          endGame(!!s.you_won);
          return;
        }
        if (s.status === 'waiting') {
          setStatus('Ожидание соперника...', 'warning');
          startPoll();
        } else if (turn === myTurnNum) {
          stopPoll();
          setStatus(s.must_continue ? 'Бейте дальше' : 'Ваш ход', s.must_continue ? 'warning' : 'success');
        } else {
          setStatus(mode === 'ai' ? 'Ход компьютера...' : 'Ход соперника...', 'info');
          startPoll();
          // если AI «завис» — подталкиваем ход
          if (mode === 'ai' && !busy && !gameOver) {
            setTimeout(function () { if (!gameOver && turn === 2) runAiTurn(); }, 500);
          }
        }
        render();
      });
    }

    function startPoll() {
      stopPoll();
      poll = setInterval(function () {
        if (!gid || busy) return;
        refreshState();
      }, POLL);
    }
    function stopPoll() {
      if (poll) { clearInterval(poll); poll = null; }
    }

    function goPlay(id) {
      var u = new URL(window.location.href);
      u.searchParams.set('e', u.searchParams.get('e') || 'checkers');
      u.searchParams.set('m', 'play');
      u.searchParams.set('id', id);
      window.location.href = u.toString();
    }

    function startGame(m) {
      busy = true;
      api('create', { mode: m }).then(function (r) {
        busy = false;
        if (!r.success) {
          setStatus(r.message || 'Ошибка', 'danger');
          toast(r.message || 'Ошибка', 'danger');
          return;
        }
        goPlay(r.game_id);
      }).catch(function () { busy = false; });
    }

    function listWaiting() {
      api('list').then(function (r) {
        if (!waitEl || !r.success) return;
        if (!r.games || !r.games.length) {
          waitEl.innerHTML = '<p class="text-body-secondary mb-0">Нет открытых партий</p>';
          return;
        }
        var html = '<div class="list-group list-group-flush">';
        r.games.forEach(function (g) {
          html += '<button type="button" class="list-group-item list-group-item-action d-flex justify-content-between" data-gid="' + g.game_id + '">' +
            '<span>#' + g.game_id + '</span><small class="text-body-secondary">' + g.created_at + '</small></button>';
        });
        html += '</div>';
        waitEl.innerHTML = html;
        waitEl.querySelectorAll('[data-gid]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            api('join', { game_id: btn.dataset.gid }).then(function (j) {
              if (!j.success) { toast(j.message || 'Ошибка', 'danger'); return; }
              goPlay(j.game_id);
            });
          });
        });
      });
    }

    function showStats() {
      api('stats').then(function (r) {
        if (!statsEl || !r.success) return;
        var s = r.stats;
        statsEl.innerHTML = '<div class="d-flex gap-4 justify-content-center text-center">' +
          '<div><div class="fs-4 fw-bold text-success">' + s.wins + '</div><div class="small">Побед</div></div>' +
          '<div><div class="fs-4 fw-bold text-danger">' + s.losses + '</div><div class="small">Поражений</div></div>' +
          '<div><div class="fs-4 fw-bold">' + (s.draws || 0) + '</div><div class="small">Ничьих</div></div>' +
          '<div><div class="fs-4 fw-bold text-primary">' + s.rating + '</div><div class="small">Рейтинг</div></div></div>';
      });
    }

    var bAi = document.getElementById('btn-mode-ai');
    var bPvp = document.getElementById('btn-mode-pvp');
    var bList = document.getElementById('btn-list');
    var bStats = document.getElementById('btn-stats');
    if (bAi) bAi.addEventListener('click', function () { startGame('ai'); });
    if (bPvp) bPvp.addEventListener('click', function () { startGame('pvp'); });
    if (bList) bList.addEventListener('click', listWaiting);
    if (bStats) bStats.addEventListener('click', showStats);
    if (surBtn) surBtn.addEventListener('click', function () {
      if (!gid || !confirm('Сдаться?')) return;
      api('surrender', { game_id: gid }).then(function (r) {
        if (r.success) {
          stopPoll();
          setStatus('Поражение', 'danger');
          playSound('lose');
        }
      });
    });

    // empty board preview on home
    board = [];
    for (var i = 0; i < 8; i++) {
      board[i] = [];
      for (var j = 0; j < 8; j++) board[i][j] = 0;
    }
    render();

    if (gid) {
      refreshState();
    }
  });
})();
