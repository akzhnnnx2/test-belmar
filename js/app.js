// отправка формы на бэкенд
document.getElementById('leadForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const msg = document.getElementById('msg');

    const data = {
        firstName: form.firstName.value,
        lastName: form.lastName.value,
        phone: form.phone.value,
        email: form.email.value,
        landingUrl: window.location.origin,
    };

    try {
        const r = await fetch('api/addlead.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data),
        });
        const res = await r.json();
        msg.textContent = res.status ? 'Лид отправлен, id: ' + res.id : 'Ошибка: ' + res.error;
        if (res.status) form.reset();
    } catch (err) {
        msg.textContent = 'Ошибка отправки';
    }
});
