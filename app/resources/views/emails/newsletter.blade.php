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
<section class="container">
    <h1>Ontdek wat er nieuw is bij Eduscope</h1>
    @include('emails.partials.featured', ['featured_newsitem' => $featured_newsitem])
    @foreach($categories as $category)
        @if($category->newsitems->isNotEmpty())
            <h2>{{$category->title}}</h2>
            <ul>
                @foreach($category->newsitems as $newsitem)
                    @include('emails.partials.newsitem', ['newsitem' => $newsitem])
                @endforeach
            </ul>
        @endif
    @endforeach

    <footer>
        <a  href="{{url('/uitschrijven/' . $token)}}">Uitschrijven</a>
    </footer>
</section>
</body>
</html>
