<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>UNO Spiel Simulator</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Scripts -->
    @viteReactRefresh
    @vite(['resources/js/action-simulator-app.jsx'])
</head>
<!-- <body class="bg-gray-100 p-6">
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow mb-8">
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
</div> -->
<!-- React Action Simulator -->
<div id="actionSimulator"></div>
<!-- <script>
    const actionRouteMap = {
        skip: '/api/action/skip',
        reverse: '/api/action/reverse',
        '+4': '/api/action/plusFour',
        '+2': '/api/action/plusTwo',
        wild: '/api/action/wild',
        '0': '/api/action/numberedCard',
        '1': '/api/action/numberedCard',
        '2': '/api/action/numberedCard',
        '3': '/api/action/numberedCard',
        '4': '/api/action/numberedCard',
        '5': '/api/action/numberedCard',
        '6': '/api/action/numberedCard',
        '7': '/api/action/numberedCard',
        '8': '/api/action/numberedCard',
        '9': '/api/action/numberedCard',
    }

   function updateGameState() {
        $.get('/api/game/state', function (data) {
            $('#currentPlayer')
                .text(data.currentPlayer?.name || '---')
                .attr('id', data.currentPlayer?.id || null);

            $('#direction').text(data.direction ? 'Uhrzeigersinn' : 'Gegenuhrzeigersinn');
            $('#topCard').text(`${data.topCard?.id || '---'} (${data.topCard?.color_id})`);

            let playersList = '';
            data.players.forEach(player => {
                playersList += `<li>${player.name} (ID: ${player.id})</li>`;
            });
            $('#players').html(playersList);

            let handList = '';
            data.hand.forEach(card => {
                    card.actions.forEach(actionName => {
                      handList += `<li>
                    Karte #${card.id} - Farbe ${card.color_id}, Aktion: ${actionName}
                    <button onclick="playCard(${card.id}, '${actionName}', null)" class="ml-2 bg-red-500 text-white px-2 py-1 rounded text-sm">Spielen</button>
                </li>`;
                    });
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
            player_id: $('#currentPlayer').attr('id')
        }, function (res) {
            $('#message').text('Karte gezogen');
            updateGameState();
        }).fail(function (xhr) {
            $('#message').text(xhr.responseJSON?.error || 'Fehler beim Ziehen der Karte');
        });
    });

    function playCard(cardId, actionName, colorId) {
        const playerId = $('#currentPlayer').attr('id');
        const url = actionRouteMap[actionName];

        $.post(url, {
            _token: $('meta[name="csrf-token"]').attr('content'),
            player_id: playerId,
            card_id: cardId,
            action_name: actionName,
            color_id: colorId
        }, function (res) {
            $('#message').text(`${actionName} Aktion erfolgreich ausgeführt`);
            updateGameState();
        }).fail(function (xhr) {
            $('#message').text(xhr.responseJSON?.error || `Fehler bei der ${actionName} Aktion`);
        });
    }
    // Initialer Ladeversuch
    updateGameState();
</script> <-->
</body>
</html>
