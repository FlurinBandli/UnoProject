<!DOCTYPE html>
<html>
<head>
    <title>UNO Spiel Simulator</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">UNO Spiel Simulator (AJAX)</h1>

    <div class="space-x-2 mb-4">
        <button id="startGameBtn" class="bg-blue-600 text-white px-4 py-2 rounded">Spiel starten</button>
        <button id="drawCardBtn" class="bg-green-600 text-white px-4 py-2 rounded">Karte ziehen</button>
    </div>

    <div id="message" class="text-sm text-red-600 mb-2"></div>

    <div id="gameState" class="text-gray-800 space-y-2">
        <p><strong>Aktueller Spieler:</strong> <span id="currentPlayer">---</span></p>
        <p><strong>Richtung:</strong> <span id="direction">---</span></p>
        <p><strong>Oberste Karte:</strong> <span id="topCard">---</span></p>

        <h2 class="mt-4 font-semibold">Spieler:</h2>
        <ul id="players" class="list-disc ml-6"></ul>
        <h2 class="mt-6 font-semibold">Handkarten des aktuellen Spielers:</h2>
        <ul id="playerHand" class="list-disc ml-6 mb-4"></ul>

    </div>
</div>

<script>
   function updateGameState() {
    $.get('/api/game/state', function (data) {
        $('#currentPlayer')
            .text(data.currentPlayer?.name || '---')
            .data('id', data.currentPlayer?.id || null);

        $('#direction').text(data.direction ? 'Uhrzeigersinn' : 'Gegenuhrzeigersinn');
        $('#topCard').text(`${data.topCard?.id || '---'} (${data.topCard?.color_id})`);

        let playersList = '';
        data.players.forEach(player => {
            playersList += `<li>${player.name} (ID: ${player.id})</li>`;
        });
        $('#players').html(playersList);

        let handList = '';
        data.hand.forEach(card => {
            handList += `<li>
                Karte #${card.id} - Farbe ${card.color_id}, Aktion: ${card.actions.join(', ')}
                <button onclick="playCard(${card.id})" class="ml-2 bg-red-500 text-white px-2 py-1 rounded text-sm">Spielen</button>
            </li>`;
        });
        $('#playerHand').html(handList);
    });
}

    $('#startGameBtn').on('click', function () {
        $.get('/api/game/start-game', {_token: $('meta[name="csrf-token"]').attr('content')}, function (data) {
            $('#message').text('Spiel gestartet');
            updateGameState();
        });
    });

    $('#drawCardBtn').on('click', function () {
        $.post('/api/game/draw-card', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            player_id: $('#currentPlayer').data('id')
        }, function (res) {
            $('#message').text('Karte gezogen');
            updateGameState();
        }).fail(function (xhr) {
            $('#message').text(xhr.responseJSON?.error || 'Fehler beim Ziehen der Karte');
        });
    });

    function playCard(cardId, actionId) {
        switch(actionId) {
            case 'plusTwo':
                playPlusTwo(cardId, actionId);
                break;
            case 'plusFour':
                playPlusFour(cardId, actionId);
                break;
            case 'wild':
                playWild(cardId, actionId);
                break;
            case 'numberedCard':
                playNumberedCard(cardId, actionId);
                break;
            case 'reverse':
                playReverse(cardId, actionId);
                break;
            case 'skip':
                playSkip(cardId, actionId);
                break;
            default:
                $('#message').text('Unbekannte Aktion: ' + actionId);
        }
    const playerId = $('#currentPlayer').data('id');

    $.get('/api/game/play-card', {
        _token: $('meta[name="csrf-token"]').attr('content'),
        player_id: playerId,
        card_id: cardId
    }, function (res) {
        $('#message').text('Karte gespielt: #' + res.playedCard.id);
        updateGameState();
    }).fail(function (xhr) {
        $('#message').text(xhr.responseJSON?.error || 'Fehler beim Ausspielen');
    });
}

    function playAction(cardId, actionId) {
        fetch('/api/action/${actionId}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                player_id: document.getElementById('currentPlayer').dataset.id,
                card_id: cardId,
                action_id: actionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('message').textContent = `${actionId} Aktion erfolgreich ausgeführt`;
                updateGameState();
            } else {
                document.getElementById('message').textContent = data.error || `Fehler bei der ${actionId} Aktion`;
            }
        })
    }

    function playPlusTwo(cardId, actionId) {
        playAction(cardId, actionId);
    }

    function playPlusFour(cardId, actionId) {
        fetch('/api/action/plusFour', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                player_id: document.getElementById('currentPlayer').dataset.id,
                card_id: cardId,
                action_id: actionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('message').textContent = 'Plus Vier Aktion erfolgreich ausgeführt';
                updateGameState();
            } else {
                document.getElementById('message').textContent = data.error || 'Fehler bei der Plus Vier Aktion';
            }
        })
    }

    function playWild(cardId, actionId) {
        fetch('/api/action/wild', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                player_id: document.getElementById('currentPlayer').dataset.id,
                card_id: cardId,
                action_id: actionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('message').textContent = 'Wild Aktion erfolgreich ausgeführt';
                updateGameState();
            } else {
                document.getElementById('message').textContent = data.error || 'Fehler bei der Wild Aktion';
            }
        })
    }

    function playnumberedCard(cardId, actionId) {
        fetch('/api/action/numberedCard', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                player_id: document.getElementById('currentPlayer').dataset.id,
                card_id: cardId,
                action_id: actionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('message').textContent = 'Numbered Card Aktion erfolgreich ausgeführt';
                updateGameState();
            } else {
                document.getElementById('message').textContent = data.error || 'Fehler bei der Numbered Card Aktion';
            }
        })
    }

    function playReverse(cardId, actionId) {
        fetch('/api/action/reverse', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                player_id: document.getElementById('currentPlayer').dataset.id,
                card_id: cardId,
                action_id: actionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('message').textContent = 'Reverse Aktion erfolgreich ausgeführt';
                updateGameState();
            } else {
                document.getElementById('message').textContent = data.error || 'Fehler bei der Reverse Aktion';
            }
        })
    }

    function playSkip(cardId, actionId) {
        fetch('/api/action/skip', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                player_id: document.getElementById('currentPlayer').dataset.id,
                card_id: cardId,
                action_id: actionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('message').textContent = 'Skip Aktion erfolgreich ausgeführt';
                updateGameState();
            } else {
                document.getElementById('message').textContent = data.error || 'Fehler bei der Skip Aktion';
            }
        })
    }

    // Initialer Ladeversuch
    updateGameState();
</script>
</body>
</html>
