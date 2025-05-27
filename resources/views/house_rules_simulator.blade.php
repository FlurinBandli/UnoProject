<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title> House Rules Simulator</title>
        <style>
          li {
                display: grid;
                grid-template-columns: 20% 10%;
                align-items: left;
                gap: 10px;
                margin: 10px 0;
          }
          h1 {
                margin-left: 35px;
          }
          button { cursor: pointer; }
          .enabled { background-color: green; }
          .disabled { background-color: red; }
        </style>
    </head>
    <body>
        <h1>Hausregeln Simulator</h1>
        <ul id="rules-list"></ul>

        <script>
            fetch('/api/house-rules')
                .then(response => response.json())
                .then(data => {
                    const rulesList = document.getElementById('rules-list');

                    data.forEach(rule => {
                        const listItem = document.createElement('li');
                        listItem.innerText = rule.name;

                        const button = document.createElement('button');
                        button.classList.add(rule.enabled ? 'enabled' : 'disabled');
                        button.innerText = rule.enabled ? 'Aktiv' : 'Inaktiv';
                        rulesList.appendChild(listItem);

                        button.addEventListener('click', () => {
                           fetch(`/api/house-rules/${rule.id}/toggle`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                           })
                        .then(response => response.json())
                        .then(response => {
                            rule.enabled = response.house_rule.enabled;
                            button.classList.remove('enabled', 'disabled');
                            button.classList.add(rule.enabled ? 'enabled' : 'disabled');
                            button.innerText = rule.enabled ? 'Aktiv' : 'Inaktiv';
                        })
                        })
                        listItem.appendChild(button);
                    });
                });
        </script>
    </body>
</html>
