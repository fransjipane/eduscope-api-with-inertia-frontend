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
{{--    <link rel="stylesheet" href="{{ base_path('public/css/newsitem.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ base_path('public/css/featured.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('css/app.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('css/base.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('css/newsitem.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('css/featured.css') }}">--}}
    <title>Nieuwsbrief</title>
</head>
<body>
<main class="container">
    <h1>Ontdek wat er nieuw is bij Eduscope</h1>
    @include('emails.partials.featured', ['featured_newsitem' => $featured_newsitem])
    @foreach($categories as $category)
        @if($category->newsitems->isNotEmpty())
            <h2>{{$category->title}}</h2>
            <ul>
                @foreach($category->newsitems->take(1) as $newsitem)
                    @include('emails.partials.newsitem', ['newsitem' => $newsitem])
                @endforeach
            </ul>
        @endif
    @endforeach
    <section class="newsletter-section ict-opleiding">
        <h2>Bachelor Elektronica-ICT aan de Technologiecampus Gent</h2>

        <p>Ben jij gebeten door internet, computers, smartphones en de technologie erachter? Dan is de bachelor <strong>Elektronica-ICT</strong> bij <strong>Odisee</strong> de gedroomde opleiding voor jou!</p>

        <p>Stel zelf je lessenpakket samen en word expert in één van deze domeinen:</p>
        <ul class="domains-list">
            <li>Internet of Things</li>
            <li>Software & AI</li>
            <li>Telecom</li>
            <li>Network & Security</li>
            <li>Web & Mobile Development</li>
        </ul>

        <div class="highlight-box">
            <p>De opleiding is modulair opgebouwd: je volgt intensieve lesblokken van zeven weken en specialiseert je vanaf het eerste jaar in <strong>Elektronica</strong> of <strong>ICT</strong>. Binnen die afstudeerrichting kies je één van vijf specialisaties:</p>
        </div>

        <ul class="specializations-list">
            <li>Telecommunications Engineer (Elektronica)</li>
            <li>Internet of Things Developer (Elektronica)</li>
            <li>Network & Security Engineer (ICT)</li>
            <li>Software & AI Developer (ICT)</li>
            <li>Web Developer (ICT)</li>
        </ul>

        <p>Bij Odisee kies je voor kwaliteitsvol onderwijs met <strong>permanente evaluatie</strong>, <strong>persoonlijke begeleiding</strong> en <strong>een flexibel, modulair traject</strong>.</p>

        <div class="btn-group">
            <a href="https://www.odisee.be/opleidingen/bachelor-elektronica-ictt" class="btn btn-primary">Meer info over de opleiding</a>
            <a href="https://brochures.odisee.be" class="btn btn-secondary">Download of bestel de brochure</a>
        </div>
    </section>

    <footer>
        <a  href="{{url('/uitschrijven/' . $token)}}">Uitschrijven</a>
    </footer>
</main>
</body>
</html>
