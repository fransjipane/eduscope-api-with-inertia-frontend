<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ base_path('public/css/app.css') }}">
    <link rel="stylesheet" href="{{ base_path('public/css/base.css') }}">
    <link rel="stylesheet" href="{{ base_path('public/css/fonts.css') }}">
    <title>Uitnodiging</title>
</head>
<body>
<section class="container">
            <h1>Uitnodiging als redacteur bij Eduscope</h1>
            <p>Beste,</p>
            <p>
                Wij nodigen je graag uit om als redacteur een bijdrage te leveren aan onze educatieve projecten bij <strong>Eduscope</strong>.
                Jouw expertise en inzicht zouden van grote waarde zijn voor onze contentontwikkeling.
            </p>
            <p>
                Wil je meer weten of direct aan de slag? Klik dan op onderstaande knop:
            </p>
             <div class="button-container">
                 <a class="button" href="{{url('/registreer/' . $token)}}">Aanmelden als redacteur</a>
             </div>
            <p>
                Met vriendelijke groet,<br>
                Het Eduscope-team
            </p>
</section>
</body>
</html>
