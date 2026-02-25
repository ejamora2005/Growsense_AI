<x-app-layout>
    <x-slot name="header">
        <div class="ai-head">
            <div>
                <p class="ai-kicker">Hydroponic AI Intelligence</p>
                <h2 class="ai-title font-head">AI Lab (Gemini)</h2>
            </div>
        </div>
    </x-slot>

    <section class="ai-grid">
        <article class="ai-card ai-composer">
            <p class="ai-chip">Prompt Composer</p>
            <h3 class="ai-section-title font-head">Gemini Playground</h3>
            <p class="ai-text">
                Use this page to test prompt structure and output formatting. Wire it to Gemini API when ready.
            </p>

            <form id="gemini-playground-form" class="ai-form" data-endpoint="{{ route('ai.generate') }}">
                <label class="ai-label" for="gemini-model">Model</label>
                <select id="gemini-model" class="ai-input">
                    <option value="gemini-2.5-flash" selected>gemini-2.5-flash</option>
                    <option value="gemini-1.5-flash">gemini-1.5-flash</option>
                    <option value="gemini-1.5-pro">gemini-1.5-pro</option>
                    <option value="gemini-2.0-flash">gemini-2.0-flash</option>
                </select>

                <label class="ai-label" for="gemini-system-prompt">System Instruction</label>
                <textarea id="gemini-system-prompt" class="ai-textarea ai-textarea-small" placeholder="You are an assistant for hydroponic lettuce growth prediction."></textarea>

                <label class="ai-label" for="gemini-user-prompt">User Prompt</label>
                <textarea id="gemini-user-prompt" class="ai-textarea" placeholder="Example: Analyze EC and pH trends for the last 24 hours and suggest corrective actions."></textarea>

                <button type="submit" class="ai-btn ai-btn-primary">Run Gemini</button>
            </form>
        </article>

        <article class="ai-card ai-output">
            <p class="ai-chip">Response Panel</p>
            <h3 class="ai-section-title font-head">Model Output</h3>
            <pre id="gemini-output" class="ai-output-box">Waiting for prompt...</pre>
        </article>
    </section>

    <section class="ai-grid ai-grid-secondary">
        <article class="ai-card">
            <p class="ai-chip">Lettuce Predictor</p>
            <h3 class="ai-section-title font-head">Growth Day Prediction</h3>
            <p class="ai-text"></p>

            <form id="lettuce-predict-form" class="ai-form" data-endpoint="{{ route('ai.predict.lettuce') }}">
                <label class="ai-label" for="predict-date">Date</label>
                <input id="predict-date" class="ai-input" type="date" required>

                <label class="ai-label" for="predict-temperature">Temperature (°C)</label>
                <input id="predict-temperature" class="ai-input" type="number" step="any" placeholder="Example: 30" required>

                <label class="ai-label" for="predict-humidity">Humidity (%)</label>
                <input id="predict-humidity" class="ai-input" type="number" step="any" placeholder="Example: 60" required>

                <label class="ai-label" for="predict-tds">TDS Value (ppm)</label>
                <input id="predict-tds" class="ai-input" type="number" step="any" placeholder="Example: 500" required>

                <label class="ai-label" for="predict-ph">pH Level</label>
                <input id="predict-ph" class="ai-input" type="number" step="any" placeholder="Example: 6.5" required>

                <button type="submit" class="ai-btn ai-btn-primary">Predict Growth Days</button>
            </form>
        </article>

        <article class="ai-card ai-output">
            <p class="ai-chip">Prediction Result</p>
            <h3 class="ai-section-title font-head">Estimated Growth</h3>
            <pre id="lettuce-predict-output" class="ai-output-box ai-output-box-small">Waiting for inputs...</pre>
        </article>
    </section>

    <script>
        function showAppLoader(message) {
            if (window.GrowSenseLoader && typeof window.GrowSenseLoader.show === 'function') {
                window.GrowSenseLoader.show(message);
            }
        }

        function hideAppLoader() {
            if (window.GrowSenseLoader && typeof window.GrowSenseLoader.hide === 'function') {
                window.GrowSenseLoader.hide();
            }
        }

        function initGeminiLab() {
            var form = document.getElementById('gemini-playground-form');
            var promptInput = document.getElementById('gemini-user-prompt');
            var modelInput = document.getElementById('gemini-model');
            var systemInput = document.getElementById('gemini-system-prompt');
            var output = document.getElementById('gemini-output');
            var submitButton = form ? form.querySelector('button[type="submit"]') : null;
            var csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            var csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

            if (!form || !promptInput || !modelInput || !systemInput || !output || !submitButton) {
                return;
            }

            if (form.dataset.bound === '1') {
                return;
            }

            form.dataset.bound = '1';

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                var prompt = promptInput.value.trim();
                var model = modelInput.value;
                var system = systemInput.value.trim();
                var endpoint = form.getAttribute('data-endpoint');
                var originalLabel = submitButton.textContent;

                if (!prompt) {
                    output.textContent = 'Enter a user prompt first.';
                    return;
                }

                if (!endpoint) {
                    output.textContent = 'AI endpoint is missing.';
                    return;
                }

                submitButton.disabled = true;
                submitButton.textContent = 'Generating...';
                output.textContent = 'Generating response...';
                showAppLoader('Generating AI response...');

                try {
                    var response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            model: model,
                            system_prompt: system,
                            prompt: prompt
                        })
                    });

                    var payload = {};

                    try {
                        payload = await response.json();
                    } catch (jsonError) {
                        payload = {};
                    }

                    if (!response.ok) {
                        var validationErrors = payload.errors
                            ? Object.values(payload.errors).flat().join('\n')
                            : '';

                        output.textContent = [
                            'Request failed.',
                            validationErrors || payload.message || 'Unknown error.'
                        ].join('\n\n');
                        return;
                    }

                    output.textContent = payload.text || 'No text output returned.';
                } catch (error) {
                    output.textContent = [
                        'Network/API error.',
                        error && error.message ? error.message : 'Unexpected request error.'
                    ].join('\n\n');
                } finally {
                    submitButton.disabled = false;
                    submitButton.textContent = originalLabel;
                    hideAppLoader();
                }
            });
        }

        function initLettucePredictor() {
            var form = document.getElementById('lettuce-predict-form');
            var output = document.getElementById('lettuce-predict-output');
            var dateInput = document.getElementById('predict-date');
            var tempInput = document.getElementById('predict-temperature');
            var humidityInput = document.getElementById('predict-humidity');
            var tdsInput = document.getElementById('predict-tds');
            var phInput = document.getElementById('predict-ph');
            var submitButton = form ? form.querySelector('button[type="submit"]') : null;
            var csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            var csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

            if (!form || !output || !dateInput || !tempInput || !humidityInput || !tdsInput || !phInput || !submitButton) {
                return;
            }

            if (form.dataset.bound === '1') {
                return;
            }

            form.dataset.bound = '1';

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                var endpoint = form.getAttribute('data-endpoint');
                var originalLabel = submitButton.textContent;

                if (!endpoint) {
                    output.textContent = 'Prediction endpoint is missing.';
                    return;
                }

                submitButton.disabled = true;
                submitButton.textContent = 'Predicting...';
                output.textContent = 'Running prediction...';
                showAppLoader('Computing growth prediction...');

                try {
                    var response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            date: dateInput.value,
                            temperature_c: tempInput.value,
                            humidity_percent: humidityInput.value,
                            tds_ppm: tdsInput.value,
                            ph_level: phInput.value
                        })
                    });

                    var payload = {};

                    try {
                        payload = await response.json();
                    } catch (jsonError) {
                        payload = {};
                    }

                    if (!response.ok) {
                        var validationErrors = payload.errors
                            ? Object.values(payload.errors).flat().join('\n')
                            : '';
                        var details = validationErrors || payload.error || payload.message || 'Unknown error.';
                        var message = payload.message && payload.message !== details ? payload.message : 'Prediction request failed.';
                        var exitCode = payload.exit_code !== undefined ? '\nExit Code: ' + payload.exit_code : '';

                        output.textContent = [
                            message,
                            details + exitCode
                        ].join('\n\n');
                        return;
                    }

                    var predictedValue = Number(payload.prediction_growth_days);
                    var formattedPrediction = Number.isFinite(predictedValue)
                        ? predictedValue.toFixed(2)
                        : String(payload.prediction_growth_days);

                    output.textContent = [
                        'Prediction complete.',
                        '',
                        'Estimated Growth Days: ' + formattedPrediction,
                        'Input Date: ' + payload.input.date,
                        'Month/Day Used: ' + payload.input.month + '/' + payload.input.day
                    ].join('\n');
                } catch (error) {
                    output.textContent = [
                        'Network/API error.',
                        error && error.message ? error.message : 'Unexpected request error.'
                    ].join('\n\n');
                } finally {
                    submitButton.disabled = false;
                    submitButton.textContent = originalLabel;
                    hideAppLoader();
                }
            });
        }

        function initAiPage() {
            initGeminiLab();
            initLettucePredictor();
        }

        document.addEventListener('DOMContentLoaded', initAiPage);
        document.addEventListener('livewire:navigated', initAiPage);
    </script>

    <style>
        .ai-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .ai-kicker {
            margin: 0;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #3f7057;
        }

        .ai-title {
            margin: 0.18rem 0 0;
            color: #123322;
            font-size: 1.35rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .ai-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 0.95rem;
        }

        .ai-grid > * {
            min-width: 0;
        }

        .ai-grid-secondary {
            margin-top: 0.95rem;
        }

        .ai-card {
            border: 1px solid rgba(15, 42, 28, 0.12);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 22px 44px -34px rgba(13, 30, 19, 0.45);
            padding: 1rem;
            min-width: 0;
        }

        .ai-chip {
            display: inline-flex;
            border-radius: 999px;
            padding: 0.3rem 0.7rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #0f5132;
            background: rgba(21, 128, 61, 0.12);
            border: 1px solid rgba(21, 128, 61, 0.24);
            margin: 0;
        }

        .ai-section-title {
            margin: 0.8rem 0 0;
            color: #14532d;
            font-size: 1.1rem;
            font-weight: 800;
        }

        .ai-text {
            margin: 0.55rem 0 0;
            color: #476956;
            font-size: 0.92rem;
            line-height: 1.58;
        }

        .ai-form {
            margin-top: 0.9rem;
            display: grid;
            gap: 0.55rem;
            min-width: 0;
        }

        .ai-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #2c6047;
        }

        .ai-input,
        .ai-textarea {
            width: 100%;
            max-width: 100%;
            border: 1px solid rgba(15, 42, 28, 0.18);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.92);
            color: #0f2a1c;
            font-size: 0.9rem;
            font-family: inherit;
            line-height: 1.5;
            padding: 0.62rem 0.72rem;
        }

        .ai-input:focus,
        .ai-textarea:focus {
            outline: 0;
            border-color: rgba(22, 163, 74, 0.64);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.14);
        }

        .ai-textarea {
            min-height: 132px;
            resize: vertical;
        }

        .ai-textarea-small {
            min-height: 94px;
        }

        .ai-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            padding: 0.62rem 1rem;
            font-size: 0.84rem;
            line-height: 1;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            border: 1px solid transparent;
            width: fit-content;
        }

        .ai-btn-primary {
            color: #fff;
            border-color: rgba(21, 128, 61, 0.84);
            background: linear-gradient(100deg, #15803d, #16a34a);
            box-shadow: 0 14px 28px -16px rgba(21, 128, 61, 0.75);
        }

        .ai-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 30px -16px rgba(21, 128, 61, 0.84);
        }

        .ai-btn-secondary {
            color: #153825;
            border: 1px solid rgba(15, 42, 28, 0.2);
            background: #fff;
        }

        .ai-btn-secondary:hover {
            border-color: #16a34a;
            transform: translateY(-1px);
        }

        .ai-output-box {
            margin: 0.85rem 0 0;
            padding: 0.78rem;
            border-radius: 12px;
            border: 1px solid rgba(15, 42, 28, 0.12);
            background: rgba(248, 252, 249, 0.95);
            color: #365b49;
            font-size: 0.82rem;
            line-height: 1.55;
            white-space: pre-wrap;
            min-height: 356px;
            overflow: auto;
            font-family: "Consolas", "Courier New", monospace;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .ai-output-box-small {
            min-height: 220px;
        }

        .ai-card-bottom {
            margin-top: 0.95rem;
        }

        .ai-list {
            margin: 0.72rem 0 0;
            padding-left: 1.15rem;
            color: #4f745f;
            font-size: 0.9rem;
            line-height: 1.65;
        }

        .ai-text code,
        .ai-list code {
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        @media (max-width: 980px) {
            .ai-grid {
                grid-template-columns: 1fr;
            }

            .ai-output-box {
                min-height: 260px;
            }
        }

        @media (max-width: 680px) {
            .ai-title {
                font-size: 1.18rem;
            }

            .ai-head {
                align-items: flex-start;
            }

            .ai-head .ai-btn-secondary {
                width: 100%;
            }

            .ai-card {
                border-radius: 16px;
                padding: 0.85rem;
            }

            .ai-btn {
                width: 100%;
            }

            .ai-list {
                padding-left: 1rem;
                font-size: 0.84rem;
                line-height: 1.55;
            }

            .ai-output-box {
                min-height: 210px;
                font-size: 0.78rem;
            }

            .ai-output-box-small {
                min-height: 180px;
            }
        }
    </style>
</x-app-layout>
