<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcul de la somme</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg text-center">
        <h1 class="text-2xl font-bold mb-6">Calcul de la somme</h1>

        <p class="text-lg">X = {{ $x }}</p>
        <p class="text-lg">Y = {{ $y }}</p>

        <p class="text-2xl font-bold text-blue-600 mt-4">
            Résultat : {{ $resultat }}
        </p>
    </div>

</body>
</html>