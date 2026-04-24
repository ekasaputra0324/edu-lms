<div id="result-count" class="result-count" style="display:none;">
    Menampilkan <strong>{{ $courses->total() }}</strong> kursus
    @if($search) untuk "<strong>{{ $search }}</strong>"@endif
</div>

@if($courses->count())
<div class="course-grid">
    @foreach($courses as $course)
    @php
        $rating = round($course->reviews_avg_rating ?? 0, 1);
        $fullStars = floor($rating);
        $starsHtml = str_repeat('&#9733;', $fullStars) . str_repeat('&#9734;', 5 - $fullStars);
    @endphp
    <div class="course-card fade-up visible">
        <a href="{{ route('courses.detail', $course) }}" class="cc-thumb">
            @if($course->thumbnail)
                <img src="{{ $course->thumbnail }}" alt="{{ $course->title }}" loading="lazy">
            @else
                <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="35" cy="45" r="20" fill="#ddd"/><circle cx="65" cy="45" r="20" fill="#e5e5e5"/><path d="M25 70 Q50 45 75 70" stroke="#ccc" fill="none" stroke-width="3"/></svg>
            @endif
        </a>
        <div class="cc-body">
            <div class="cc-meta">
                @if($course->typeCourse)
                    <span class="cc-badge">{{ $course->typeCourse->name }}</span>
                @endif
                @if($course->level)
                    <span class="cc-level">{{ $course->level }}</span>
                @endif
            </div>
            <div class="cc-title">{{ $course->title }}</div>
            <div class="cc-rating">
                <span class="stars">{!! $starsHtml !!}</span>
                <span class="score">{{ $rating > 0 ? $rating : '-' }}</span>
                <span class="reviews">({{ $course->reviews_count }} ulasan)</span>
            </div>
            <div class="cc-desc">{{ $course->desc }}</div>
            @if($course->instructors->count())
            <div class="cc-author">
                <strong>{{ $course->instructors->pluck('name')->join(', ') }}</strong>
            </div>
            @endif
            <div class="cc-footer">
                <div class="cc-price">
                    @if($course->price > 0)
                        @if($course->discount_price && $course->discount_price < $course->price)
                            <span class="cc-price-current">Rp {{ number_format($course->discount_price, 0, ',', '.') }}</span>
                            <span class="cc-price-original">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                        @else
                            <span class="cc-price-current">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                        @endif
                    @else
                        <span class="cc-price-free">Gratis</span>
                    @endif
                </div>
                <a href="{{ route('courses.detail', $course) }}" class="cc-link">Lihat Kursus</a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div id="scroll-meta"
     data-page="{{ $courses->currentPage() }}"
     data-last-page="{{ $courses->lastPage() }}"
     data-total="{{ $courses->total() }}">
</div>
@else
<div class="empty-state fade-up visible">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" fill="none">
        <circle cx="100" cy="85" r="55" stroke="#e5e7eb" stroke-width="6"/>
        <line x1="140" y1="125" x2="170" y2="155" stroke="#e5e7eb" stroke-width="6" stroke-linecap="round"/>
        <circle cx="85" cy="78" r="6" fill="#d1d5db"/>
        <circle cx="115" cy="78" r="6" fill="#d1d5db"/>
        <path d="M82 100 Q100 90 118 100" stroke="#d1d5db" stroke-width="4" fill="none" stroke-linecap="round"/>
        <circle cx="55" cy="40" r="4" fill="#00BECF" opacity="0.3"/>
        <circle cx="150" cy="50" r="3" fill="#f59e0b" opacity="0.3"/>
        <circle cx="45" cy="120" r="3" fill="#f59e0b" opacity="0.2"/>
        <path d="M30 70 L35 65 L40 70" stroke="#00BECF" stroke-width="2" opacity="0.3" fill="none"/>
        <path d="M155 90 L160 85 L165 90" stroke="#00BECF" stroke-width="2" opacity="0.3" fill="none"/>
    </svg>
    <h3>Kursus tidak ditemukan</h3>
    <p>Hmm, sepertinya belum ada kursus yang cocok. Coba ubah filter atau kata kunci pencarianmu ya!</p>
    <a href="/courses" onclick="event.preventDefault(); resetFilters();">Reset Filter</a>
</div>
@endif
