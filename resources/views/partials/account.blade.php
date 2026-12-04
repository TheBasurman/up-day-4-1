<section class="dashboard container">
    <div class="dashboard-heading">
        <div><span class="eyebrow">Личный кабинет</span><h1>Здравствуйте, {{ auth()->user()->full_name }}</h1></div>
        <a class="btn btn-primary" href="{{ route('application.create') }}">Подать заявку</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="dashboard-grid">
        <div>
            <h2>История заявок</h2>
            <div class="application-list">
                @forelse($applications as $application)
                    <article class="application-row">
                        <div><strong>{{ $application->course->title }}</strong><small>Дата начала: {{ $application->start_date->format('d.m.Y') }}</small></div>
                        <span class="status status-{{ $application->status }}">{{ $application->status }}</span>
                    </article>
                @empty
                    <div class="empty-state">У вас пока нет заявок.</div>
                @endforelse
            </div>
        </div>
        <aside class="review-card">
            <h2>Оставить отзыв</h2>
            <form method="POST" action="{{ route('review.store') }}">
                @csrf
                <div class="field"><label>Курс</label><select name="course_id" required><option value="">Выберите курс</option>@foreach($courses as $course)<option value="{{ $course->id }}">{{ $course->title }}</option>@endforeach</select></div>
                <div class="field"><label>Оценка</label><select name="rating" required><option value="5">5 — отлично</option><option value="4">4</option><option value="3">3</option><option value="2">2</option><option value="1">1</option></select></div>
                <div class="field"><label>Комментарий</label><textarea name="text" required minlength="10" maxlength="2000" rows="4"></textarea></div>
                <button class="btn btn-primary w-100">Отправить отзыв</button>
            </form>
            @foreach($reviews as $review)
                <div class="saved-review"><strong>{{ $review->course->title }}</strong><span>★ {{ $review->rating }}</span><p>{{ $review->text }}</p></div>
            @endforeach
        </aside>
    </div>
</section>
