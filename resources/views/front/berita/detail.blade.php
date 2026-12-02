@extends('layouts.front')

@section('title', strip_tags($post->post_title))

@section('content')
    @php
        $heroImg = $post->post_image ? Storage::url($post->post_image) : null;
    @endphp

    <section class="page-hero {{ $heroImg ? 'page-hero-with-bg' : '' }}" @if($heroImg) style="background-image: url('{{ $heroImg }}');" @endif>
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <a href="{{ route('front.berita') }}">Berita</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Detail Artikel</span>
            </div>

            <div class="mx-auto" style="max-width: 860px;">
                <h1 class="mb-3">{!! $post->post_title !!}</h1>
                <div class="d-flex flex-wrap justify-content-center align-items-center small" style="gap: 18px; color: rgba(255,255,255,0.88);">
                    <span><i class="fas fa-user-circle mr-1 text-warning"></i> {{ $post->user->name ?? 'Administrator' }}</span>
                    <span><i class="far fa-calendar-alt mr-1 text-warning"></i> {{ $post->created_at->translatedFormat('d F Y') }}</span>
                    <span><i class="far fa-clock mr-1 text-warning"></i> {{ $post->created_at->format('H:i') }} WIB</span>
                </div>
            </div>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <article class="editorial-card mb-5">
                    <div class="p-4 p-md-5">
                        {{-- Category Badges --}}
                        @if ($post->categories->isNotEmpty())
                            <div class="d-flex flex-wrap align-items-center mb-4" style="gap: 8px;">
                                @foreach ($post->categories as $cat)
                                    <span class="section-eyebrow mb-0">{{ $cat->category_name }}</span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Featured Image --}}
                        @if ($post->post_image)
                            <div class="mb-4 overflow-hidden" style="border-radius: 18px; border: 1px solid var(--border-color);">
                                <img src="{{ Storage::url($post->post_image) }}"
                                     alt="{{ strip_tags($post->post_title) }}"
                                     class="w-100"
                                     style="max-height: 480px; object-fit: cover; display: block;">
                            </div>
                        @endif

                        {{-- Article Body --}}
                        <div class="editorial-prose">
                            {!! $post->post_content !!}
                        </div>

                        {{-- Share & Back Bar --}}
                        <div class="mt-5 pt-4 border-top d-flex flex-wrap align-items-center justify-content-between" style="gap: 14px;">
                            <div class="d-flex align-items-center" style="gap: 10px;">
                                <span class="font-weight-bold small text-muted mr-1">Bagikan artikel:</span>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                   target="_blank" rel="noopener"
                                   class="btn btn-sm btn-outline-primary rounded-circle"
                                   style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"
                                   aria-label="Bagikan ke Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://api.whatsapp.com/send?text={{ urlencode(strip_tags($post->post_title) . ' - ' . url()->current()) }}"
                                   target="_blank" rel="noopener"
                                   class="btn btn-sm btn-outline-success rounded-circle"
                                   style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"
                                   aria-label="Bagikan ke WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>

                            <a href="{{ route('front.berita') }}" class="btn-brand-outline" style="padding: 8px 20px; font-size: 0.85rem;">
                                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Berita
                            </a>
                        </div>

                        {{-- Comments Section --}}
                        <div class="mt-5 pt-5 border-top">
                            <h4 class="font-weight-bold mb-1">
                                <i class="far fa-comments mr-2" style="color: var(--brand-primary);"></i>Diskusi & Komentar
                            </h4>
                            <p class="text-muted small mb-4">Sampaikan tanggapan atau pertanyaan Anda terkait berita ini secara santun.</p>

                            @if (session('success'))
                                <div class="alert alert-success border-0 rounded-lg mb-4">
                                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ route('post.comment', $post->id) }}" method="POST" class="mb-5 p-4 rounded-lg" style="background: var(--surface-page); border: 1px solid var(--border-color);">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="comment" class="small font-weight-bold text-dark">Tulis Komentar</label>
                                    <textarea id="comment" name="comment" class="form-control form-control-modern" rows="3" placeholder="Tulis komentar Anda di sini..." required></textarea>
                                </div>
                                <div class="text-right">
                                    <button type="submit" class="btn-brand" style="padding: 9px 22px; font-size: 0.88rem;">
                                        <i class="fas fa-paper-plane"></i> Kirim Komentar
                                    </button>
                                </div>
                            </form>

                            <div id="comment-list">
                                @forelse ($post->comments->sortByDesc('created_at')->take(15) as $comment)
                                    <div class="d-flex mb-3 pb-3 border-bottom" style="gap: 14px;">
                                        <div class="author-avatar" style="width: 42px; height: 42px; font-size: 0.95rem;">
                                            {{ strtoupper(substr($comment->user->name ?? 'P', 0, 1)) }}
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                                                <span class="font-weight-bold text-dark small">{{ $comment->user->name ?? 'Pengunjung' }}</span>
                                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                            </div>
                                            <p class="mb-0 text-secondary" style="font-size: 0.94rem;">{{ $comment->comment }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4 text-muted small">
                                        <i class="far fa-comment-dots fa-2x mb-2 d-block opacity-50"></i>
                                        Belum ada komentar. Jadilah yang pertama memberikan tanggapan.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </article>

                {{-- Related Posts --}}
                @if (($related ?? collect())->isNotEmpty())
                    <div>
                        <h4 class="font-weight-bold mb-4">Berita Terkait Lainnya</h4>
                        <div class="row">
                            @foreach ($related->take(3) as $rel)
                                <div class="col-md-4 mb-4">
                                    <article class="news-card">
                                        <a href="{{ route('front.post_show', $rel->post_slug) }}" class="news-card-media d-block" style="height: 165px;">
                                            <img src="{{ $rel->post_image ? Storage::url($rel->post_image) : asset('images/no-image.png') }}" alt="{{ $rel->post_title }}">
                                        </a>
                                        <div class="news-card-body p-3">
                                            <small class="text-muted d-block mb-1">
                                                <i class="far fa-calendar-alt mr-1"></i> {{ $rel->created_at->format('d M Y') }}
                                            </small>
                                            <h6 class="news-card-title mb-0" style="font-size: 0.94rem;">
                                                <a href="{{ route('front.post_show', $rel->post_slug) }}">
                                                    {{ Str::limit(strip_tags($rel->post_title), 58) }}
                                                </a>
                                            </h6>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
