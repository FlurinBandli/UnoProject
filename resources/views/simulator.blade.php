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
            $.get('/api/game/state', function(data) {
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

    </div>
</div>

<script>
   function updateGameState() {
        $.get('/api/game/state', function (data) {
            //TODO remove after testing
            console.log('hallo', data);
            $('#currentPlayer')
                .text(data.currentPlayer?.name || '---')
                .attr('data-curPlayer', data.currentPlayer?.id || NULL);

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

        $('#drawCardBtn').on('click', function() {
            $.post('/api/game/draw-card', {
                _token: $('meta[name="csrf-token"]').attr('content'),
                player_id: $('#currentPlayer').data('id')
            }, function(res) {
                $('#message').text('Karte gezogen');
                updateGameState();
            }).fail(function(xhr) {
                $('#message').text(xhr.responseJSON?.error || 'Fehler beim Ziehen der Karte');
            });
        });

    $('#drawCardBtn').on('click', function () {
        $.post('/api/game/draw-card', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            player_id: $('#currentPlayer').attr('data-curPlayer')
        }, function (res) {
            $('#message').text('Karte gezogen');
            updateGameState();
        }).fail(function (xhr) {
            $('#message').text(xhr.responseJSON?.error || 'Fehler beim Ziehen der Karte');
        });
         //TODO remove after testing
        console.log(playerId);
    });

    function playCard(cardId) {
        const playerId = $('#currentPlayer').attr('data-curPlayer');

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

    // Initialer Ladeversuch
    updateGameState();
</script>
</body>

</html>
