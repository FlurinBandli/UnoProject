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

            .rules-container {
                background-color: #545454;
                margin: 30px auto;
                padding: 20px;
                padding-bottom: 50px;
                width: 100%;
                border-radius: 10px;
            }

            li {
                display: grid;
                grid-template-columns: 20% 60% 10% 10%;
                justify-content: center;
                align-items: center;
                gap: 10px 20px;
                margin: 10px;
                margin-bottom: 20px;

            }

            .nameDiv {

                font-size: 1.2rem;
            }

            h1 {
                text-align: center;
            }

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

            input:checked + .slider {
                background-color: #545454;
            }

            input:checked + .slider:before {
                -webkit-transform: translateX(26px);
                -ms-transform: translateX(26px);
                transform: translateX(26px);
            }

        </style>
    </head>
    <body>
        <div class="rules-container">
            <h1>Hausregeln Simulator</h1>
            <ul id="rules-list"></ul>
        </div>

        <script>
            fetch('/api/house-rules')
                .then(response => response.json())
                .then(data => {
                    const rulesList = document.getElementById('rules-list');

                    data.forEach(rule => {
                        const listItem = document.createElement('li');
                        const nameDiv = document.createElement('div');
                        nameDiv.classList.add('nameDiv');
                        //TODO wechseln auf Deutsch
                        nameDiv.innerText = rule.name_de;
                        listItem.appendChild(nameDiv);

                        //TODO description_de hinzufügen
                        const descriptionDiv = document.createElement('div');
                        descriptionDiv.innerText = rule.description_de;
                        listItem.appendChild(descriptionDiv);

                        const switchLabel = document.createElement('label');
                        switchLabel.classList.add('switch');

                        const input = document.createElement('input');
                        input.type = 'checkbox';
                        input.checked = !rule.enabled;

                        const slider = document.createElement('span');
                        slider.classList.add('slider');

                        switchLabel.appendChild(input);
                        switchLabel.appendChild(slider);
                        listItem.appendChild(switchLabel);

                        const text = document.createElement('div');
                        text.classList.add('text');
                        text.innerText = rule.enabled ? 'Ein' : 'Aus';

                        input.addEventListener('change', () => {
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
                            text.innerText = rule.enabled ? 'Ein' : 'Aus';
                            input.checked = !rule.enabled;
                            });
                        });

                        listItem.appendChild(text);
                        rulesList.appendChild(listItem);
                    });
                });
        </script>
    </body>
</html>
