<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHL Paketpreisrechner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">DHL Paketpreisrechner</h1>
        <p class="text-gray-600 mb-8">Berechne Versandkosten für Pakete innerhalb Deutschlands</p>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form id="rate-form" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">Gewicht (kg)</label>
                    <input type="number" id="weight" name="weight" step="0.01" min="0.01" max="31.5" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
                        placeholder="z.B. 1.5">
                </div>
                <div>
                    <label for="length" class="block text-sm font-medium text-gray-700 mb-1">Länge (cm)</label>
                    <input type="number" id="length" name="length" step="0.1" min="1" max="120" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
                        placeholder="z.B. 40">
                </div>
                <div>
                    <label for="width" class="block text-sm font-medium text-gray-700 mb-1">Breite (cm)</label>
                    <input type="number" id="width" name="width" step="0.1" min="1" max="60" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
                        placeholder="z.B. 25">
                </div>
                <div>
                    <label for="height" class="block text-sm font-medium text-gray-700 mb-1">Höhe (cm)</label>
                    <input type="number" id="height" name="height" step="0.1" min="1" max="60" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-500"
                        placeholder="z.B. 15">
                </div>
                <div class="md:col-span-2 lg:col-span-4">
                    <button type="submit" id="submit-btn"
                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-3 px-6 rounded-md transition duration-200">
                        Preise berechnen
                    </button>
                </div>
            </form>
        </div>

        <div id="error-container" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-8"></div>

        <div id="results-container" class="hidden">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Verfügbare Versandoptionen</h2>
            <div id="results" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
        </div>

        <div id="no-results" class="hidden bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
            Keine passenden Versandoptionen gefunden. Bitte überprüfe die Maße und das Gewicht.
        </div>
    </div>

    <script src="/js/calculator.js"></script>
</body>
</html>
