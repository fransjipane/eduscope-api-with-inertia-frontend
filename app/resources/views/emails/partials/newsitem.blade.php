<li>
    <div class="newsitem-content">
        <h3 class="newsitem-title">{{ $newsitem->title }}</h3>
        <div class="posted">
            <time datetime="{{ $newsitem->updated_at }}">
                {{ \Carbon\Carbon::parse($newsitem->updated_at)->locale('nl')->isoFormat('D MMMM YYYY') }}
            </time>
        </div>
        @foreach($newsitem->sections as $section)
            <p>
                {{ $section->text }}
            </p>
        @endforeach
    </div>
    <figure>
        <img class="newsitem-image" src="{{ asset('storage/' . $featured_newsitem->image_url) }}"
             alt="{{ $newsitem->image_alt }}">
    </figure>
</li>
