<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Tracker · Лабораторні 9–11</title>
    <style>
        :root { color-scheme: dark; --bg:#10141d; --panel:#191f2c; --line:#2b3445; --text:#eff3fa; --muted:#9eabc0; --blue:#76a9ff; --green:#65d6a2; --red:#ff737b; }
        * { box-sizing:border-box; }
        body { margin:0; background:radial-gradient(circle at 10% 0%,#1c2c49 0,transparent 34rem),var(--bg); color:var(--text); font:15px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif; }
        main { width:min(1120px,calc(100% - 32px)); margin:44px auto 80px; }
        header { display:flex; justify-content:space-between; align-items:flex-start; gap:24px; margin-bottom:28px; }
        h1,h2,h3,p { margin-top:0; } h1 { font-size:clamp(28px,4vw,40px); margin-bottom:8px; letter-spacing:-.04em; }
        h2 { font-size:20px; margin-bottom:5px; } h3 { font-size:15px; margin-bottom:6px; }
        .muted,.hint { color:var(--muted); } .pill { display:inline-flex; border:1px solid #34425a; color:#c9dcff; border-radius:999px; padding:6px 11px; font-size:12px; white-space:nowrap; }
        .grid { display:grid; grid-template-columns:minmax(0,1.3fr) minmax(280px,.7fr); gap:18px; align-items:start; }
        .panel { background:color-mix(in srgb,var(--panel) 94%,transparent); border:1px solid var(--line); border-radius:16px; padding:22px; box-shadow:0 18px 45px #0002; }
        .panel + .panel { margin-top:18px; } .panel-head { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px; }
        .task-form { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:20px; }
        label { display:grid; gap:6px; color:var(--muted); font-size:13px; } label.wide { grid-column:1/-1; }
        input,textarea,select { width:100%; border:1px solid #39455a; background:#111722; color:var(--text); border-radius:9px; padding:10px 11px; font:inherit; }
        textarea { min-height:76px; resize:vertical; } button { border:0; border-radius:9px; background:var(--blue); color:#0c1422; padding:10px 14px; font:600 14px system-ui,sans-serif; cursor:pointer; }
        button.secondary { background:#293449; color:var(--text); } button.danger { background:#3a222b; color:#ffabb0; } button:disabled { opacity:.5; cursor:wait; }
        .task-list { display:grid; gap:10px; } .task { border:1px solid var(--line); border-radius:12px; padding:14px; display:grid; gap:9px; }
        .task-top { display:flex; justify-content:space-between; align-items:center; gap:14px; } .task-title { font-weight:650; overflow-wrap:anywhere; }
        .task-meta { color:var(--muted); font-size:12px; display:flex; flex-wrap:wrap; gap:12px; } .task-actions { display:flex; gap:8px; align-items:center; }
        .task-actions select { width:auto; padding:7px 9px; font-size:12px; } .task-actions button { padding:7px 10px; font-size:12px; }
        .empty { text-align:center; border:1px dashed #39455a; border-radius:12px; padding:26px; color:var(--muted); }
        .external-list { display:grid; gap:8px; max-height:420px; overflow:auto; } .external-item { padding:10px 0; border-bottom:1px solid var(--line); }
        .external-item:last-child { border-bottom:0; } .external-title { font-size:13px; } .status { color:var(--green); font-size:12px; }
        code { color:#bdd4ff; background:#111722; border:1px solid var(--line); border-radius:6px; padding:2px 6px; }
        .cmd { display:block; padding:8px 10px; margin:7px 0; overflow-wrap:anywhere; }
        #notice { min-height:22px; color:var(--green); margin:0 0 10px; font-size:13px; } #notice.error { color:var(--red); }
        @media(max-width:800px) { .grid { grid-template-columns:1fr; } header { display:block; } .pill { margin-top:10px; } }
        @media(max-width:520px) { main { width:min(100% - 20px,1120px); margin-top:24px; } .panel { padding:16px; } .task-form { grid-template-columns:1fr; } label.wide { grid-column:auto; } .task-top { align-items:flex-start; flex-direction:column; } .task-actions { width:100%; } .task-actions select { flex:1; } }
    </style>
</head>
<body>
<main>
    <header>
        <div>
            <h1>Task Tracker</h1>
            <p class="muted">Демонстраційна сторінка лабораторних робіт 9–11: задачі, Artisan та зовнішнє API.</p>
        </div>
        <span class="pill">Laravel 12 · API + Artisan</span>
    </header>

    <div class="grid">
        <section class="panel">
            <div class="panel-head">
                <div><h2>Мої задачі</h2><p class="muted" style="margin:0">Створення, зміна статусу й видалення через API Task Tracker.</p></div>
                <button class="secondary" id="refreshTasks" type="button">Оновити</button>
            </div>
            <p id="notice" role="status"></p>
            <form class="task-form" id="taskForm">
                <label class="wide">Назва задачі<input name="title" maxlength="255" required placeholder="Наприклад, перевірити Observer"></label>
                <label class="wide">Опис<textarea name="description" placeholder="Короткий опис (необов’язково)"></textarea></label>
                <label>Статус<select name="status"><option value="new">Нова</option><option value="in_progress">У роботі</option><option value="done">Виконана</option></select></label>
                <label>Дедлайн<input name="deadline" type="date"></label>
                <div class="wide"><button type="submit">Додати задачу</button></div>
            </form>
            <div class="task-list" id="taskList"><div class="empty">Завантажую задачі…</div></div>
        </section>

        <aside>
            <section class="panel">
                <div class="panel-head"><div><h2>Зовнішній API</h2><p class="muted" style="margin:0">Тестові задачі з JSONPlaceholder.</p></div><button id="loadExternal" type="button">Завантажити</button></div>
                <div class="external-list" id="externalList"><div class="empty">Натисни «Завантажити», щоб отримати задачі.</div></div>
            </section>
            <section class="panel">
                <h2>Команди лабораторної 10</h2>
                <p class="muted">Виконуй у PowerShell із папки проєкту <code>Web26</code>.</p>
                <code class="cmd">docker compose exec php php artisan tasks:report</code>
                <code class="cmd">docker compose exec php php artisan tasks:report --project_id=1</code>
                <code class="cmd">docker compose exec -it php php artisan tasks:create-interactive</code>
            </section>
            <section class="panel">
                <h2>Маршрути API</h2>
                <p><code>GET /api/tasks</code> · список задач</p>
                <p><code>POST /api/tasks</code> · створити задачу</p>
                <p><code>PATCH /api/tasks/{id}</code> · змінити задачу</p>
                <p style="margin-bottom:0"><code>DELETE /api/tasks/{id}</code> · видалити задачу</p>
            </section>
        </aside>
    </div>
</main>

<script>
    const list = document.querySelector('#taskList');
    const notice = document.querySelector('#notice');
    const statuses = [['new', 'Нова'], ['in_progress', 'У роботі'], ['done', 'Виконана']];
    let currentTasks = [];

    function say(message, error = false) {
        notice.textContent = message;
        notice.classList.toggle('error', error);
    }

    async function request(url, options = {}) {
        const response = await fetch(url, { headers: { Accept: 'application/json', 'Content-Type': 'application/json' }, ...options });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(data.message || `HTTP ${response.status}`);
        return data;
    }

    function renderTasks(tasks) {
        currentTasks = tasks;
        list.replaceChildren();
        if (!tasks.length) {
            const empty = document.createElement('div');
            empty.className = 'empty';
            empty.textContent = 'Поки що задач немає. Створи першу у формі вище.';
            list.append(empty);
            return;
        }

        for (const task of tasks) {
            const card = document.createElement('article');
            card.className = 'task';
            const top = document.createElement('div');
            top.className = 'task-top';
            const title = document.createElement('div');
            title.className = 'task-title';
            title.textContent = `#${task.id} · ${task.title}`;
            const actions = document.createElement('div');
            actions.className = 'task-actions';
            const select = document.createElement('select');
            select.setAttribute('aria-label', `Статус задачі ${task.id}`);
            for (const [value, label] of statuses) {
                const option = document.createElement('option'); option.value = value; option.textContent = label;
                option.selected = task.status === value; select.append(option);
            }
            select.addEventListener('change', async () => {
                try {
                    const updated = await request(`/api/tasks/${task.id}`, { method: 'PATCH', body: JSON.stringify({ status: select.value }) });
                    renderTasks(currentTasks.map(item => item.id === updated.id ? updated : item));
                    say(`Статус задачі #${task.id} оновлено.`);
                }
                catch (error) { say(error.message, true); }
            });
            const remove = document.createElement('button'); remove.className = 'danger'; remove.type = 'button'; remove.textContent = 'Видалити';
            remove.addEventListener('click', async () => {
                try {
                    await request(`/api/tasks/${task.id}`, { method: 'DELETE' });
                    renderTasks(currentTasks.filter(item => item.id !== task.id));
                    say(`Задачу #${task.id} видалено.`);
                }
                catch (error) { say(error.message, true); }
            });
            actions.append(select, remove); top.append(title, actions); card.append(top);
            if (task.description) { const description = document.createElement('div'); description.className = 'muted'; description.textContent = task.description; card.append(description); }
            const meta = document.createElement('div'); meta.className = 'task-meta';
            const statusText = statuses.find(([value]) => value === task.status)?.[1] || task.status;
            meta.textContent = `Статус: ${statusText}${task.deadline ? ` · Дедлайн: ${String(task.deadline).slice(0, 10)}` : ''}${task.assigned_to ? ` · Виконавець: ${task.assigned_to}` : ''}`;
            card.append(meta); list.append(card);
        }
    }

    async function loadTasks() {
        try { renderTasks(await request('/api/tasks')); }
        catch (error) { list.textContent = `Не вдалося завантажити задачі: ${error.message}`; }
    }

    document.querySelector('#taskForm').addEventListener('submit', async event => {
        event.preventDefault();
        const formElement = event.currentTarget;
        const form = new FormData(formElement);
        const body = { title: form.get('title'), description: form.get('description') || null, status: form.get('status'), deadline: form.get('deadline') || null };
        try {
            const task = await request('/api/tasks', { method: 'POST', body: JSON.stringify(body) });
            formElement.reset();
            renderTasks([task, ...currentTasks]);
            say(`Задачу #${task.id} створено.`);
        } catch (error) { say(error.message, true); }
    });

    document.querySelector('#refreshTasks').addEventListener('click', loadTasks);
    document.querySelector('#loadExternal').addEventListener('click', async () => {
        const external = document.querySelector('#externalList'); external.replaceChildren();
        try {
            const result = await request('/api/external/tasks');
            const tasks = result.data || [];
            for (const item of tasks.slice(0, 12)) {
                const row = document.createElement('div'); row.className = 'external-item';
                const title = document.createElement('div'); title.className = 'external-title'; title.textContent = `#${item.id} · ${item.title}`;
                const status = document.createElement('div'); status.className = 'status'; status.textContent = item.completed ? 'Виконана' : 'Активна';
                row.append(title, status); external.append(row);
            }
            if (!tasks.length) external.textContent = result.error || 'Зовнішніх задач немає.';
            say(`Отримано ${tasks.length} задач із JSONPlaceholder.`);
        } catch (error) { external.textContent = error.message; say(error.message, true); }
    });

    loadTasks();
</script>
</body>
</html>
