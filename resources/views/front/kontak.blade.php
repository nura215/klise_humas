@extends('layouts.public')

@section('title', 'Kontak - KLISE')
@section('body_class', 'contact-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/contact.css') }}?v={{ filemtime(public_path('css/front/contact.css')) }}">
@endpush

@section('content')
    <section class="section-block contact-page-section">
        <div class="public-container contact-page-shell">
            <header class="contact-hero-card">
                <div class="contact-hero-card__copy">
                    <span class="contact-section-tag">Kontak & Informasi</span>
                    <h1>Tentang Kami dan Lokasi KLISE</h1>
                    <p>
                        KLlSE merupakan portal informasi yang menghimpun laporan dan tautan berita dari wartawan terkait kegiatan dan kinerja
                        Pemerintah Kota Pagar Alam. Informasi yang dikumpulkan kemudian diakurasi dan dipublikasikan kembali agar masyarakat dapat
                        dengan mudah mengakses, memahami, serta memantau perkembangan dan transparansi kinerja pemerintah.
                    </p>

                </div>

                <div class="contact-hero-card__meta">
                    <article class="contact-stat-card">
                        <span class="contact-stat-card__icon"><i class="bi bi-buildings"></i></span>
                        <strong>Diskominfo Pagar Alam</strong>
                        <p>Pengelola utama portal publik KLISE.</p>
                    </article>

                    <article class="contact-stat-card">
                        <span class="contact-stat-card__icon"><i class="bi bi-envelope-paper"></i></span>
                        <strong>humaspagaralam@gmail.com</strong>
                        <p>Kanal komunikasi untuk informasi dan koordinasi.</p>
                    </article>

                    <article class="contact-stat-card">
                        <span class="contact-stat-card__icon"><i class="bi bi-geo-alt"></i></span>
                        <strong>Pagar Alam, Sumatera Selatan</strong>
                        <p>Lokasi kantor pelayanan dan pengelolaan informasi.</p>
                    </article>
                </div>
            </header>

            <section class="contact-map-panel">
                <div class="contact-map-panel__copy">
                    <span class="contact-section-tag">Lokasi</span>
                    <h2>Temukan kantor kami dengan mudah</h2>

                </div>

                <div class="contact-map-panel__frame">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.90040264566!2d103.2012339749755!3d-4.040743895933001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e376b758ec109a3%3A0x1a65f7b6fce0ae5f!2sKOMINFO%20PAGAR%20ALAM!5e0!3m2!1sid!2sid!4v1775740881167!5m2!1sid!2sid"
                        style="border:0;"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Lokasi Kominfo Pagar Alam"></iframe>
                </div>
            </section>
        </div>
    </section>
@endsection
