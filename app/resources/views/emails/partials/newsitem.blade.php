<li>
    <div class="content">
        <h3>{{ $newsitem->title }}</h3>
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
        <img src="{{ $newsitem->img_url }}"
             alt="{{ $newsitem->img_alt }}">
    </figure>
</li>
