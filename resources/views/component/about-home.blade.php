<article class="about active" data-page="tentang">
    <header>
        <h2 class="h2 article-title">Tentang Saya</h2>
    </header>

    <section class="about-text">
        {!! \App\Support\HtmlSanitizer::clean($user->about) !!}
    </section>

    <section class="service">
        <h3 class="h3 service-title">Keahlian</h3>

        <ul class="service-list">
            @foreach ( $services as $service )
            <li class="service-item">
                <div class="service-icon-box">
                    <img src="{{ asset('storage/services/'.$service->icon) }}" alt="design icon" width="40" />
                </div>

                <div class="service-content-box">
                    <h4 class="h4 service-item-title">{{ $service->title }}</h4>

                    <p class="service-item-text">
                        {{ $service->description }}
                    </p>
                </div>
            </li>
            @endforeach

        </ul>
    </section>

    <!--
          - clients
        -->

    <section class="clients">
        <h3 class="h3 clients-title">Teknologi Yang Digunakan</h3>

        <ul class="clients-list has-scrollbar">
            @foreach ( $technologies as $technology )
            <li class="clients-item">
                <a href="{{ $technology->url }}" target="_blank" rel="noopener">
                    <img src="{{ asset('storage/technologies/'.$technology->image) }}" alt="Logo teknologi" loading="lazy" />
                </a>
            </li>
            @endforeach


        </ul>
    </section>
</article>
