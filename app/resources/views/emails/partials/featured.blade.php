<section class="featured-section">
    <h2 class="featured-title">In de kijker</h2>
    <article class="featured-item">
        <figure><img class="newsitem-image"
                src="{{ asset('storage/' . $featured_newsitem->image_url) }}"
                alt="{{$featured_newsitem->image_alt}}"></figure>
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
