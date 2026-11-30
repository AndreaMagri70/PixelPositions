<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixel Positions</title>
    <link
    href="https://font.googleapis.com/css2?family=Hanken+Grotesk:wght@100;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black text-white font-hanken-grotesk max-w-[80%] mx-auto">

    <div class="px-10">
        <nav class="flex justify-between items-center py-4 border-b border-white/20">
            <div>
                <a href="/" class="flex items-center gap-2">
                    <img src="{{ Vite::asset('resources/images/WTA-logo.png') }}" alt="Logo" class="h-12 w-auto">
                    <span>PIXEL-POSITIONS</span>
                </a>

            </div>

            <div class="space-x-6 font-bold">
                <a href="#">Jobs</a>
                <a href="#">Careers</a>
                <a href="#">Salaries</a>
                <a href="#">Companies</a>
            </div>

            <div>
                <a href="#">Post a job</a>
            </div>

        </nav>
    </div>

    <main class="mt-10 p-4">
        {{ $slot }}
    </main>

</body>

</html>