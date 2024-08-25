<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $company->name ?? 'Free Food' }}</title>
    <link rel='shortcut icon' type='image/x-icon' href='{{ asset($company->logo ?? '/images/floor.jpg') }}' />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="/fontawesome/css/all.css">
    


    <style>
        .container {
            margin: auto;
            width: 86%;
        }

        :root {
            --primary: #009900;
        }

        .text-main {
            color: white;
            font-family: sans-serif;
        }

        .bg-primary {
            background-color: var(--primary);
        }
    </style>
</head>

<body>
    @include('sweetalert::alert')
    <header>
        <x-frontend-navbar />
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer>

    </footer>
</body>

</html>
