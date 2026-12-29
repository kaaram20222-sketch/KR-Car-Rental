/* ===== نظام تأجير السيارات - JavaScript ===== */

// معاينة الصورة قبل رفعها (اللوغو مثلاً)
function previewImage(input, imgId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById(imgId).src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}

// حساب سعر الحجز مباشرة أثناء تعبئة النموذج
(function () {
    const form = document.getElementById('rental-form');
    const box = document.getElementById('quote');
    if (!form || !box) return;

    const fmt = n => Number(n).toLocaleString('en-US', { maximumFractionDigits: 0 });

    async function update() {
        const fd = new FormData(form);
        const params = new URLSearchParams();
        ['car_id', 'start_date', 'end_date', 'discount'].forEach(k => params.append(k, fd.get(k) || ''));
        fd.getAll('extras[]').forEach(x => params.append('extras[]', x));
        if (!fd.get('car_id')) return;

        try {
            const res = await fetch(form.dataset.quoteUrl + '&' + params.toString());
            const q = await res.json();
            if (!q.ok) { box.innerHTML = '<h3>💵 ملخص السعر</h3><p class="text-danger">تحقّقي من التواريخ.</p>'; return; }
            const c = q.currency;
            let html = '<h3>💵 ملخص السعر</h3><table class="kv">';
            html += `<tr><th>عدد الأيام</th><td>${q.days}</td></tr>`;
            html += `<tr><th>الإيجار الأساسي</th><td>${fmt(q.base)} ${c}</td></tr>`;
            q.items.forEach(i => html += `<tr><th>+ ${i.name}</th><td>${fmt(i.total)} ${c}</td></tr>`);
            if (q.discount > 0) html += `<tr><th>− خصم</th><td>${fmt(q.discount)} ${c}</td></tr>`;
            html += '</table>';
            html += `<p class="total-line">${fmt(q.total)} ${c}</p>`;
            html += q.available
                ? '<div class="alert alert-success">✅ السيارة متاحة في هذه الفترة</div>'
                : '<div class="alert alert-danger">⛔ السيارة غير متاحة في هذه الفترة</div>';
            box.innerHTML = html;
        } catch (e) { console.error(e); }
    }

    form.addEventListener('change', update);
    form.addEventListener('input', e => { if (e.target.name === 'discount') update(); });
    update();
})();
