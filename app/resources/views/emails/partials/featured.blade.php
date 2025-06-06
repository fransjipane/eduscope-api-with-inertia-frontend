<section class="featured">
    <h2 tabindex="-1">In de kijker</h2>
    <article class="featured-item">
        <figure><img
                src="{{$featured_newsitem->img_ur}}"
                alt="{{$featured_newsitem->img_alt}}"></figure>
        <div class="featured-content">
            <div class="posted">
                <time datetime="{{ $featured_newsitem->updated_at }}">
                    {{ \Carbon\Carbon::parse($featured_newsitem->updated_at)->locale('nl')->isoFormat('D MMMM YYYY') }}
                </time>
            </div>
            <h3 class="featured-title">{{ $featured_newsitem->title }}</h3>
            <div class="sections">
                @foreach($featured_newsitem->sections as $section)
                    <p>
                        {{$section->text}}
                    </p>
                @endforeach
            </div>
        </div>
    </article>
</section>
