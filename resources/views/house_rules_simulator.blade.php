<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&display=swap" rel="stylesheet">
        <title>Hausregeln Simulator</title>
        <style>

            body {
                font-family: 'Bricolage Grotesque', sans-serif;
                font-weight: 600;
                color: white;
            }

            /* Container für die Regeln */
            .rules-container {
                background-color: #545454;
                margin: 30px 20px;
                padding: 20px;
                padding-bottom: 50px;
                border-radius: 10px;
            }

            li {
                display: grid;
                flex-direction: column;
            }

            /* Layout der einzelnen Regelzeilen*/
            .rule-header {
                display: grid;
                grid-template-columns: 80% 5% 10%;
                text-align: left;
                gap: 15px;
                margin-bottom: 20px;
                font-size: 2rem;
            }

            .description {
                padding-left:10px;
                font-size: 0.9rem;
                margin-top: 10px;
                padding-bottom: 8px;
                width: 60%;
                text-align: center;
            }

            h1 {
                text-align: center;
                padding-bottom: 20px;
            }

            /* Styling für den Switch Button */
            .switch {
                position: relative;
                display: inline-block;
                width: 60px;
                height: 34px;
            }

            .switch input {
                opacity: 0;
                width: 0;
                height: 0;
            }

            /* Styling für den Slider */
            .slider {
                position: absolute;
                cursor: pointer;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: #545454;
                -webkit-transition: .4s;
                transition: .4s;
                border-radius: 34px;
                border: 3px solid #fbe122;
                box-sizing: border-box;
            }

            /* Styling für den Button */
            .slider:before {
                position: absolute;
                content: "";
                height: 20px;
                width: 20px;
                left: 5px;
                bottom: 5px;
                background-color: #fbe122;
                -webkit-transition: 0.4s;
                transition: 0.4s;
                border-radius: 50%;
            }

            /* Postion des Sliders verschieben */
            input:checked + .slider:before {
                transform: translateX(26px);
            }

        </style>
    </head>
    <body>
        <!-- Container für die Hausregeln -->
        <div class="rules-container">
            <h1>Hausregeln Simulator</h1>
            <ul id="rules-list"></ul>
        </div>

        <script>
            // Hausregeln von der API abrufen und anzeigen
            fetch('/api/house-rules')
                .then(response => response.json())
                .then(data => {
                    const rulesList = document.getElementById('rules-list');

                    // Für jede Regel ein Listenelement erstellen
                    data.forEach(rule => {
                        const listItem = document.createElement('li');

                        const headerRow = document.createElement('div');
                        headerRow.classList.add('rule-header');

                        // Name der Regel in Deutsch anzeigen
                        const nameDiv = document.createElement('div');
                        nameDiv.classList.add('nameDiv');
                        nameDiv.innerText = rule.name_de;
                        headerRow.appendChild(nameDiv);

                        // Switch Button für die Regel erstellen
                        const switchLabel = document.createElement('label');
                        switchLabel.classList.add('switch');

                        const input = document.createElement('input');
                        input.type = 'checkbox';
                        input.checked = !rule.enabled;

                        const slider = document.createElement('span');
                        slider.classList.add('slider');

                        switchLabel.appendChild(input);
                        switchLabel.appendChild(slider);
                        headerRow.appendChild(switchLabel);

                        // Text für den Status der Regel (Ein/Aus) erstellen
                        const text = document.createElement('div');
                        text.classList.add('text');
                        text.innerText = rule.enabled ? 'Ein' : 'Aus';
                        headerRow.appendChild(text);

                        listItem.appendChild(headerRow);

                        // Beschreibung der Regel in Deutsch anzeigen
                        const descriptionDiv = document.createElement('div');
                        descriptionDiv.innerText = rule.description_de;
                        descriptionDiv.classList.add('description');
                        listItem.appendChild(descriptionDiv);

                        // Für jede Regel einen Event Listener hinzufügen, der den Status von enabled toggelt
                        input.addEventListener('change', () => {
                            fetch(`/api/house-rules/${rule.id}/toggle`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })

                        // Nach dem Toggle den Status der Regel aktualisieren
                        .then(response => response.json())
                        .then(response => {
                            rule.enabled = response.house_rule.enabled;
                            text.innerText = rule.enabled ? 'Ein' : 'Aus';
                            input.checked = !rule.enabled;
                            });
                        });

                        // Listenelement zur Liste hinzufügen
                        rulesList.appendChild(listItem);
                    });
                });
        </script>
    </body>
</html>
