@php
    $faqs = $faqs ?? \App\Models\Faq::active()->ordered()->get();
@endphp

<section class="ps-faq" aria-labelledby="ps-faq-title">
    <div class="ps-container">

        <div class="ps-section-header ps-reveal">
            <span class="ps-section-eyebrow">Bantuan</span>
            <h2 class="ps-section-title" id="ps-faq-title">Pertanyaan yang Sering Diajukan</h2>
            <div class="ps-section-underline"></div>
        </div>

        <div class="ps-faq-grid">

            {{-- Accordion --}}
            <div class="ps-faq-list" id="ps-faq-list">
                @forelse ($faqs as $index => $faq)
                    <div class="ps-faq-item ps-reveal" data-delay="{{ $index * 60 }}">
                        <button class="ps-faq-trigger" aria-expanded="false">
                            <span class="ps-faq-question">{{ $faq->question }}</span>
                            <svg class="ps-faq-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="ps-faq-body" role="region">
                            <p class="ps-faq-answer">
                                {!! nl2br(e($faq->answer)) !!}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="ps-faq-item ps-reveal" data-delay="0">
                        <div class="ps-faq-body" style="display: block;">
                            <p class="ps-faq-answer">
                                Belum ada pertanyaan yang tersedia saat ini.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Illustration --}}
            <div class="ps-faq-illustration ps-reveal" data-delay="200" aria-hidden="true">
                <div class="ps-faq-illustration-inner">
                    <div class="ps-faq-illustration-glow"></div>
                    <img class="ps-faq-illustration-img" src="{{ asset('assets/92876.png') }}" alt="">
                </div>
            </div>

        </div>
    </div>
</section>
