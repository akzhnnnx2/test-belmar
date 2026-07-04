// загрузка статусов с фильтром по дате
async function loadLeads() {
    const from = document.getElementById('dateFrom').value;
    const to = document.getElementById('dateTo').value;

    const body = {};
    if (from) body.date_from = from + ' 00:00:00';
    if (to) body.date_to = to + ' 23:59:59';

    const r = await fetch('api/getstatuses.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body),
    });
    render(await r.json());
}

// рисуем таблицу
function render(res) {
    const tbody = document.getElementById('leadsBody');
    tbody.innerHTML = '';

    if (!res.status) {
        tbody.innerHTML = '<tr><td colspan="4">Ошибка: ' + res.error + '</td></tr>';
        return;
    }

    const data = typeof res.data === 'string' ? JSON.parse(res.data) : res.data;
    data.forEach((lead) => {
        const tr = document.createElement('tr');
        tr.innerHTML =
            '<td>' + lead.id + '</td>' +
            '<td>' + lead.email + '</td>' +
            '<td>' + lead.status + '</td>' +
            '<td>' + lead.ftd + '</td>';
        tbody.appendChild(tr);
    });
}

document.getElementById('loadBtn').addEventListener('click', loadLeads);
loadLeads();
