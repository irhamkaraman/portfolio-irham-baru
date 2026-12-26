<article class="contact" data-page="contact">
    <header>
        <h2 class="h2 article-title">Kontak</h2>
    </header>

    <section class="mapbox" data-mapbox>
        <figure>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4267.531801332063!2d113.91809934246139!3d-7.041056870408517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd9e35b4d3f421d%3A0xa7c4fe3d83ae8334!2sJl.%20Raya%20Kalianget%2C%20Kabupaten%20Sumenep%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1718518560239!5m2!1sid!2sid" width="600" height="300" style="border: 0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi Kalianget, Sumenep"></iframe>
        </figure>
    </section>

    <section class="contact-form">
        <h3 class="h3 form-title">Contact Form</h3>

        {{-- Pesan status (success / error / rate-limit) --}}
        @if (session('success'))
            <div class="form-alert form-alert--success" role="status" aria-live="polite">
                <ion-icon name="checkmark-circle-outline" aria-hidden="true"></ion-icon>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="form-alert form-alert--error" role="alert" aria-live="assertive">
                <ion-icon name="alert-circle-outline" aria-hidden="true"></ion-icon>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="form-alert form-alert--error" role="alert" aria-live="assertive">
                <ion-icon name="alert-circle-outline" aria-hidden="true"></ion-icon>
                <ul class="form-alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('contact.store') }}" class="form" data-form method="post" novalidate>
            @csrf

            <div class="input-wrapper">
                <div class="form-field">
                    <label class="form-label" for="contact-name">Nama Lengkap</label>
                    <input type="text" name="name" id="contact-name" class="form-input" placeholder="Nama lengkap" required maxlength="50" value="{{ old('name') }}" data-form-input />
                </div>

                <div class="form-field">
                    <label class="form-label" for="contact-email">Alamat Email</label>
                    <input type="email" name="email" id="contact-email" class="form-input" placeholder="nama@email.com" required value="{{ old('email') }}" data-form-input />
                </div>
            </div>

            <div class="form-field">
                <label class="form-label" for="contact-message">Pesan</label>
                <textarea name="message" id="contact-message" class="form-input" placeholder="Tulis pesan Anda di sini..." required maxlength="200" data-form-input>{{ old('message') }}</textarea>
            </div>

            <button class="form-btn" type="submit" disabled data-form-btn>
                <ion-icon name="paper-plane" aria-hidden="true"></ion-icon>
                <span>Kirim Pesan</span>
            </button>
        </form>
    </section>
</article>
