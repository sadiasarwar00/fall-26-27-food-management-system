// ajax.js - live search, quick actions without reloading, and form validation

function postJSON(url, data) {
    const formData = new URLSearchParams();
    for (const key in data) formData.append(key, data[key]);

    return fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: formData
    }).then(res => res.json());
}

function getJSON(url) {
    return fetch(url).then(res => res.json());
}

// small message at the bottom of the screen
function showToast(message) {
    const t = document.createElement('div');
    t.className = 'toast';
    t.textContent = message;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 2200);
}

// checks one input against its data-rule words and shows a red message under it
function checkField(input) {
    const rules = (input.dataset.rule || '').split(' ');
    const v = input.value.trim();
    let msg = '';

    // transaction ID is needed only for card and mobile banking
    if (rules.includes('txn')) {
        if (input.form.elements.namedItem('method').value !== 'cash' && v.length < 4) msg = 'Enter a transaction ID (4+ characters).';
    }
    else if (rules.includes('required') && v === '') msg = 'This field is required.';
    else if (v !== '') {
        if (rules.includes('email') && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) msg = 'Enter a valid email.';
        else if (rules.includes('phone') && !/^01\d{9}$/.test(v)) msg = 'Phone must be 11 digits and start with 01.';
        else if (rules.includes('password') && (v.length < 6 || !/[A-Za-z]/.test(v) || !/\d/.test(v))) msg = 'Password needs 6+ characters, a letter and a number.';
        else if (rules.includes('number') && (isNaN(v) || Number(v) < 0)) msg = 'Enter a number (0 or more).';
        else if (input.dataset.min && v.length < Number(input.dataset.min)) msg = 'At least ' + input.dataset.min + ' characters.';
        else if (input.dataset.max && v.length > Number(input.dataset.max)) msg = 'At most ' + input.dataset.max + ' characters.';
        else if (input.dataset.low && Number(v) < Number(input.dataset.low)) msg = 'Must be at least ' + input.dataset.low + '.';
        else if (input.dataset.high && Number(v) > Number(input.dataset.high)) msg = 'Must be at most ' + input.dataset.high + '.';
    }

    let e = input.nextElementSibling;
    if (!e || !e.classList.contains('error')) {
        e = document.createElement('span');
        e.className = 'error';
        input.after(e);
    }
    e.textContent = msg;
    return msg === '';
}

document.addEventListener('DOMContentLoaded', function () {

    // 1. live search: <input data-ajax-search="ajax/search_food.php" data-target="#foodBody" data-category="#category">
    document.querySelectorAll('[data-ajax-search]').forEach(function (input) {
        const category = document.querySelector(input.dataset.category);
        let timer = null;

        function search() {
            const url = input.dataset.ajaxSearch + '?keyword=' + encodeURIComponent(input.value) +
                        '&category=' + encodeURIComponent(category ? category.value : '');
            getJSON(url).then(function (res) {
                const target = document.querySelector(input.dataset.target);
                if (target && res.success) target.innerHTML = res.data.html;
            }).catch(console.error);
        }

        input.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(search, 300); });
        if (category) category.addEventListener('change', search);
    });

    // 2. buttons that do one action: <button data-ajax-post="ajax/file.php" data-id="3" data-to="ready" data-method="#m3">
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-ajax-post]');
        if (!btn) return;
        const data = { id: btn.dataset.id, csrf_token: window.CSRF_TOKEN };
        if (btn.dataset.to) data.to = btn.dataset.to;
        if (btn.dataset.method) data.method = document.querySelector(btn.dataset.method).value;

        postJSON(btn.dataset.ajaxPost, data).then(function (res) {
            showToast(res.message);
            // replace only the part of the page that changed
            const part = res.success && document.querySelector(res.data.target);
            if (part) part.outerHTML = res.data.html;
        }).catch(console.error);
    });

    // 3. dropdowns that save when you change them: <select data-ajax-change="ajax/file.php" data-id="2">
    document.addEventListener('change', function (e) {
        const sel = e.target.closest('[data-ajax-change]');
        if (!sel) return;
        postJSON(sel.dataset.ajaxChange, { id: sel.dataset.id, status: sel.value, csrf_token: window.CSRF_TOKEN })
            .then(res => showToast(res.message)).catch(console.error);
    });

    // 4. form validation: <form data-validate> with data-rule / data-min on the inputs
    //    (listens on the page, so forms added later by live search are checked too)
    document.addEventListener('submit', function (e) {
        const form = e.target.closest('form[data-validate]');
        if (!form) return;
        let ok = true;
        form.querySelectorAll('[data-rule],[data-min]').forEach(function (input) {
            if (!checkField(input)) ok = false;
        });
        if (!ok) e.preventDefault();
    });
});
