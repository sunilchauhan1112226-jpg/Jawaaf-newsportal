<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Jawaaf News Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 text-gray-900">

    {{-- Your global header component --}}
    <x-header/>

    {{--
       Bypassed the static <main> wrapper.
       This allows individual pages (like welcome.blade.php)
       to define their own custom container or grid structure!
    --}}
     <main class="container mx-auto px-4 py-8">
     {!! $slot !!}
    </main>

   <x-footer/>

    <script>
        setInterval(() => {
            const clockElement = document.getElementById('realtime-clock');
            if (clockElement) {
                const now = new Date();
                // Format the time as HH:MM:SS
                const timeString = now.toTimeString().split(' ')[0];
                clockElement.textContent = timeString;
            }
        }, 1000);
    </script>
</body>

</html>
