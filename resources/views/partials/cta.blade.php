<section id="contact" class="cta" aria-labelledby="cta-judul">
  <div class="container cta__in">
    <div>
      <p class="eyebrow eyebrow--light">{{ pengaturan('cta_eyebrow') }}</p>
      <h2 class="h2 h2--light" id="cta-judul">{!! nl2br(e(pengaturan('cta_judul'))) !!}</h2>
      <p class="muted--light">{{ pengaturan('cta_deskripsi') }}</p>
    </div>

    <a class="btn" href="{{ wa_link(pengaturan('cta_pesan_wa')) }}" target="_blank" rel="noopener noreferrer">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
           stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
      </svg>
      {{ pengaturan('cta_tombol') }}
      <span class="sr-only">(opens in a new tab)</span>
    </a>
  </div>

  <div class="container">
    <form class="contact-form" method="POST" action="{{ route('contact-messages.store') }}">
      @csrf

      <h3 class="contact-form__title">Ask Us Anything Here</h3>

      @if (session('contact_success'))
        <p class="contact-form__success" role="status">{{ session('contact_success') }}</p>
      @endif

      <div class="contact-form__grid">
        <div class="contact-form__fields">
          <div class="contact-form__field">
            <label class="sr-only" for="contact-name">Name</label>
            <input id="contact-name" name="name" type="text" placeholder="Name*" value="{{ old('name') }}"
                   autocomplete="name" maxlength="120" required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
            @error('name')
              <p class="contact-form__error">{{ $message }}</p>
            @enderror
          </div>

          <div class="contact-form__field">
            <label class="sr-only" for="contact-email">Email</label>
            <input id="contact-email" name="email" type="email" placeholder="Email*" value="{{ old('email') }}"
                   autocomplete="email" maxlength="255" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
            @error('email')
              <p class="contact-form__error">{{ $message }}</p>
            @enderror
          </div>

          <div class="contact-form__field">
            <label class="sr-only" for="contact-subject">Subject</label>
            <input id="contact-subject" name="subject" type="text" placeholder="Subject*" value="{{ old('subject') }}"
                   maxlength="180" required aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}">
            @error('subject')
              <p class="contact-form__error">{{ $message }}</p>
            @enderror
          </div>

          <div class="contact-form__field">
            <label class="sr-only" for="contact-phone">Phone</label>
            <input id="contact-phone" name="phone" type="tel" placeholder="Phone*" value="{{ old('phone') }}"
                   autocomplete="tel" maxlength="40" required aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}">
            @error('phone')
              <p class="contact-form__error">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div class="contact-form__field contact-form__message">
          <label class="sr-only" for="contact-message">Message</label>
          <textarea id="contact-message" name="message" placeholder="Message*" rows="8" maxlength="5000" required
                    aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}">{{ old('message') }}</textarea>
          @error('message')
            <p class="contact-form__error">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div class="contact-form__actions">
        <button class="contact-form__submit" type="submit">Send Message</button>
      </div>
    </form>
  </div>
</section>