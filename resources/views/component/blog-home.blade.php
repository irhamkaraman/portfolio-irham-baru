<article class="blog" data-page="blog">
    <header>
        <h2 class="h2 article-title">Blog</h2>
    </header>

    <section class="blog-posts">
        <ul class="blog-posts-list">
            @foreach ($blogs as $blog)
            <li class="blog-post-item">
                <a href="#" class="blog-link" data-modal-id="blogModal{{ $blog->id }}">
                    <figure class="blog-banner-box">
                        <img src="{{ asset('storage/blogs/' . $blog->image) }}" alt="{{ $blog->title }}" loading="lazy" />
                    </figure>

                    <div class="blog-content">
                        <div class="blog-meta">
                            <p class="blog-category">Admin</p>

                            <span class="dot"></span>

                            <time datetime="{{ $blog->published_at }}">{{ date('l, F Y', strtotime($blog->published_at)) }}</time>
                        </div>

                        <h3 class="h3 blog-item-title">
                            {{ $blog->title }}
                        </h3>

                        <p class="blog-text">
                            {{ Str::words($blog->description, 10, ' ...') }}
                        </p>
                    </div>
                </a>

                <!-- Modal -->
                <div id="blogModal{{ $blog->id }}" class="modal" role="dialog" aria-modal="true" aria-labelledby="blogModalTitle{{ $blog->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-header">
                            <h2 class="modal-title" id="blogModalTitle{{ $blog->id }}">{{ $blog->title }}</h2>
                            <button type="button" class="btn-close" data-modal-id="blogModal{{ $blog->id }}" aria-label="Tutup modal">&times;</button>
                        </div>

                        <div class="modal-body">
                            <p class="blog-modal-desc">{{ $blog->description }}</p>
                            {!! \App\Support\HtmlSanitizer::clean($blog->content) !!}
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-modal-id="blogModal{{ $blog->id }}">Tutup</button>
                        </div>
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
    </section>
</article>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const links = document.querySelectorAll('.blog-link');
        const closeButtons = document.querySelectorAll('.btn-close, .btn-secondary');

        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const modalId = link.getAttribute('data-modal-id');
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.style.display = 'block';
                    modal.setAttribute('aria-hidden', 'false');
                }
            });
        });

        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modalId = button.getAttribute('data-modal-id');
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.style.display = 'none';
                    modal.setAttribute('aria-hidden', 'true');
                }
            });
        });

        window.addEventListener('click', function(e) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (e.target == modal) {
                    modal.style.display = 'none';
                    modal.setAttribute('aria-hidden', 'true');
                }
            });
        });
    });
</script>
