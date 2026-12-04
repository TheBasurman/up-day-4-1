<section class="dashboard container">
    <div class="dashboard-heading">
        <div><span class="eyebrow">Администратор</span><h1>Поступившие заявки</h1></div>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-outline-primary">Выйти</button></form>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Пользователь</th><th>Курс</th><th>Дата</th><th>Оплата</th><th>Статус</th></tr></thead>
            <tbody>
            @forelse($applications as $application)
                <tr>
                    <td>#{{ $application->id }}</td>
                    <td><strong>{{ $application->user->full_name }}</strong><small>{{ $application->user->email }}</small></td>
                    <td>{{ $application->course->title }}</td><td>{{ $application->start_date->format('d.m.Y') }}</td><td>{{ $application->payment_method }}</td>
                    <td><form method="POST" action="{{ route('admin.application.status', $application) }}">@csrf @method('PATCH')<select name="status" onchange="this.form.submit()"><option @selected($application->status==='Новая')>Новая</option><option @selected($application->status==='Идет обучение')>Идет обучение</option><option @selected($application->status==='Обучение завершено')>Обучение завершено</option></select></form></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-state">Заявок пока нет.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
