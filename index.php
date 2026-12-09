<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List Full Stack</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body { background: #f1f5f9; color: #0f172a; padding: 16px; }
        .container { max-width: 600px; margin: 0 auto; }
        .card { background: #ffffff; border-radius: 14px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); margin-bottom: 16px; }
        h1 { font-size: 1.4rem; margin-bottom: 4px; }
        .stats { font-size: 0.85rem; color: #64748b; margin-bottom: 16px; }
        .add-form { display: flex; gap: 8px; }
        input[type="text"] { flex: 1; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; }
        input[type="text"]:focus { outline: none; border-color: #2563eb; }
        .btn-add { padding: 11px 18px; background: #2563eb; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .btn-add:hover { background: #1d4ed8; }
        .filters { display: flex; gap: 6px; margin-bottom: 12px; }
        .filter-btn { padding: 6px 12px; border: 1px solid #cbd5e1; background: #fff; border-radius: 999px; font-size: 0.8rem; cursor: pointer; color: #475569; }
        .filter-btn.active { background: #0f172a; color: #fff; border-color: #0f172a; }
        .task-item { display: flex; align-items: center; justify-content: space-between; background: #fff; padding: 14px 16px; border-radius: 10px; margin-bottom: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.04); gap: 10px; }
        .task-left { display: flex; align-items: flex-start; gap: 12px; flex: 1; min-width: 0; }
        .checkbox { width: 20px; height: 20px; margin-top: 2px; accent-color: #16a34a; cursor: pointer; flex-shrink: 0; }
        .task-info { flex: 1; word-break: break-word; }
        .task-title { font-size: 0.98rem; font-weight: 500; color: #1e293b; transition: 0.2s; }
        .task-item.done .task-title { text-decoration: line-through; color: #94a3b8; }
        .task-time { font-size: 0.75rem; color: #94a3b8; margin-top: 4px; }
        .actions { display: flex; gap: 6px; flex-shrink: 0; }
        .btn-sm { padding: 6px 10px; border: none; border-radius: 6px; font-size: 0.78rem; font-weight: 600; cursor: pointer; }
        .btn-edit { background: #fef3c7; color: #b45309; }
        .btn-del { background: #fee2e2; color: #b91c1c; }
        .empty { text-align: center; padding: 28px; background: #fff; border-radius: 10px; color: #64748b; font-size: 0.9rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Daftar Tugas (To-Do)</h1>
        <p class="stats" id="statsText">Memuat data...</p>
        <form class="add-form" id="addForm">
            <input type="text" id="taskInput" placeholder="Tulis tugas baru..." required>
            <button type="submit" class="btn-add">Tambah</button>
        </form>
    </div>

    <div class="filters">
        <button class="filter-btn active" onclick="setFilter('all', this)">Semua</button>
        <button class="filter-btn" onclick="setFilter('pending', this)">Belum Selesai</button>
        <button class="filter-btn" onclick="setFilter('done', this)">Selesai</button>
    </div>

    <div id="taskList"></div>
</div>

<script>
    let allTasks = [];
    let currentFilter = 'all';

    // Ambil data dari api.php
    async function loadTasks() {
        const res = await fetch('api.php');
        const json = await res.json();
        if (json.status === 'ok') {
            allTasks = json.data;
            renderTasks();
        }
    }

    // Tampilkan daftar tugas ke layar
    function renderTasks() {
        const listEl = document.getElementById('taskList');
        const statsEl = document.getElementById('statsText');

        const doneCount = allTasks.filter(t => Number(t.is_done) === 1).length;
        statsEl.textContent = `${doneCount} dari ${allTasks.length} tugas selesai`;

        const filtered = allTasks.filter(t => {
            if (currentFilter === 'pending') return Number(t.is_done) === 0;
            if (currentFilter === 'done') return Number(t.is_done) === 1;
            return true;
        });

        if (filtered.length === 0) {
            listEl.innerHTML = `<div class="empty">Tidak ada tugas pada kategori ini.</div>`;
            return;
        }

        listEl.innerHTML = filtered.map(task => {
            const isDone = Number(task.is_done) === 1;
            return `
                <div class="task-item ${isDone ? 'done' : ''}">
                    <div class="task-left">
                        <input type="checkbox" class="checkbox" ${isDone ? 'checked' : ''} 
                               onchange="toggleDone(${task.id}, this.checked)">
                        <div class="task-info">
                            <div class="task-title">${escapeHtml(task.title)}</div>
                            <div class="task-time">${escapeHtml(task.created_at)}</div>
                        </div>
                    </div>
                    <div class="actions">
                        <button class="btn-sm btn-edit" onclick="editTask(${task.id}, '${escapeJs(task.title)}')">Edit</button>
                        <button class="btn-sm btn-del" onclick="deleteTask(${task.id})">Hapus</button>
                    </div>
                </div>
            `;
        }).join('');
    }

    // Tambah tugas
    document.getElementById('addForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const input = document.getElementById('taskInput');
        const title = input.value.trim();
        if (!title) return;

        await fetch('api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ title })
        });

        input.value = '';
        loadTasks();
    });

    // Ubah status selesai / belum
    async function toggleDone(id, checked) {
        await fetch('api.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, is_done: checked ? 1 : 0 })
        });
        loadTasks();
    }

    // Edit judul tugas
    async function editTask(id, oldTitle) {
        const newTitle = prompt('Edit tugas:', oldTitle);
        if (newTitle === null || newTitle.trim() === '' || newTitle.trim() === oldTitle) return;

        await fetch('api.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, title: newTitle.trim() })
        });
        loadTasks();
    }

    // Hapus tugas
    async function deleteTask(id) {
        if (!confirm('Hapus tugas ini?')) return;
        await fetch('api.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        loadTasks();
    }

    function setFilter(filter, btn) {
        currentFilter = filter;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        renderTasks();
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }

    function escapeJs(str) {
        return String(str).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
    }

    loadTasks();
</script>
</body>
</html>