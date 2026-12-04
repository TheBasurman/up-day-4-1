<section class="form-card form-card-wide">
    <span class="eyebrow">Новая заявка</span>
    <h1>Оформление заявки на обучение</h1>
    @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
    <form method="POST" action="{{ route('application.store') }}">
        @csrf
        <div class="field"><label>Курс *</label><select name="course_id" required><option value="">Выберите курс</option>@foreach($courses as $course)<option value="{{ $course->id }}" @selected(old('course_id', request('course')) == $course->id)>{{ $course->title }}</option>@endforeach</select></div>
        <div class="field"><label>Желаемая дата начала *</label><input type="date" name="start_date" value="{{ old('start_date') }}" min="{{ now()->format('Y-m-d') }}" required></div>
        <div class="field"><label>Способ оплаты *</label><select name="payment_method" required><option value="">Выберите способ оплаты</option><option @selected(old('payment_method')==='Банковская карта')>Банковская карта</option><option @selected(old('payment_method')==='Оплата по реквизитам')>Оплата по реквизитам</option><option @selected(old('payment_method')==='Безналичный расчет')>Безналичный расчет</option></select></div>
        <button class="btn btn-primary w-100">Отправить заявку</button>
    </form>
</section>
