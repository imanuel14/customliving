@extends('layouts.app')

@section('content')
  @include('partials.announcement')
  @include('partials.header')

  <main class="product-detail">
    <div class="container">
      <a class="product-detail__back" href="{{ route('collection') }}">← Back to collection</a>

      <div class="product-detail__grid">
        <div class="product-detail__image">
          <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama }}" width="1000" height="750">
        </div>

        <section class="product-detail__content" aria-labelledby="product-title">
          <p class="eyebrow">{{ $produk->kategori->nama }}</p>
          <span class="badge badge--{{ $produk->status }} product-detail__status">
            {{ $produk->status_label }}
          </span>
          <h1 class="product-detail__title" id="product-title">{{ $produk->nama }}</h1>
          <p class="mono small product-detail__id">PRODUCT ID #{{ $produk->id }}</p>

          <dl class="product-detail__facts">
            <div class="product-detail__fact">
              <dt class="eyebrow">Materials &amp; finish</dt>
              <dd>{{ $produk->bahan }}</dd>
            </div>
            <div class="product-detail__fact">
              <dt class="eyebrow">Dimensions</dt>
              <dd>{{ $produk->dimensi }}</dd>
            </div>
            @if ($produk->material->isNotEmpty())
              <div class="product-detail__fact">
                <dt class="eyebrow">Material collection</dt>
                <dd>{{ $produk->material->pluck('nama')->join(', ') }}</dd>
              </div>
            @endif
          </dl>

          <div class="product-detail__actions">
            <a class="btn" href="{{ $produk->wa_link }}" target="_blank" rel="noopener noreferrer">
              Ask about this piece on WhatsApp
            </a>
          </div>
        </section>
      </div>
    </div>
  </main>

  @include('partials.footer')
@endsection
