<!DOCTYPE html>
<html lang="de" class="bg-[#161618] scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta property="og:title" content="pr0p0ll">
    <meta property="og:site_name" content="pr0p0ll">
    <meta property="og:url" content="https://pr0p0ll.com">
    <meta property="og:description" content="Die Umfrage-Plattform fürs pr0gramm: Umfragen erstellen, mitmachen und Ergebnisse ansehen.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://pr0p0ll.com/pr0p0ll.png">
    <meta name="theme-color" content="#161618">
    <!-- Privacy-friendly analytics by Plausible -->
    <script async src="https://plausible.marcelwagner.dev/js/pa-eIA6jUT039euoPH8fCU6u.js"></script>
    <script>
        window.plausible=window.plausible||function(){(plausible.q=plausible.q||[]).push(arguments)},plausible.init=plausible.init||function(i){plausible.o=i||{}};
        plausible.init()
    </script>

    @routes
    @vite('resources/js/app.js')
    @inertiaHead
</head>
<body class="font-sans antialiased">
@inertia
<script>
    console.log("Wenn du schon hier bist, schau doch mal auf Github vorbei: https://github.com/Tschucki/pr0p0ll");
</script>
</body>
</html>
