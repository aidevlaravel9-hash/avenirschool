/* =========================================================
   AVENIR WEBSITE FORMS
   Any <form data-avenir-form> is sent with fetch() and the
   result is shown with SweetAlert2. Without JavaScript the
   form still posts normally.
========================================================= */
(function () {
    'use strict';

    var PRIMARY = '#6B2E55';

    function alertBox(icon, title, html) {
        if (window.Swal) {
            return Swal.fire({ icon: icon, title: title, html: html, confirmButtonColor: PRIMARY });
        }
        alert(title + '\n\n' + html.replace(/<[^>]+>/g, '\n'));
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function errorList(errors) {
        var items = [];
        Object.keys(errors || {}).forEach(function (key) {
            (errors[key] || []).forEach(function (msg) { items.push('<li>' + escapeHtml(msg) + '</li>'); });
        });
        return items.length
            ? '<ul style="text-align:left;margin:0;padding-left:1.2em">' + items.join('') + '</ul>'
            : 'Please check the form and try again.';
    }

    document.querySelectorAll('form[data-avenir-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var button = form.querySelector('[type="submit"]');
            if (button) { button.disabled = true; button.style.opacity = '0.7'; }

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
                .then(function (response) {
                    return response.json().catch(function () { return {}; }).then(function (data) {
                        return { status: response.status, data: data };
                    });
                })
                .then(function (res) {
                    if (res.status >= 200 && res.status < 300 && res.data.success) {
                        form.reset();
                        alertBox('success', 'Thank You!', escapeHtml(res.data.message || 'Your form has been submitted.'));
                    } else if (res.status === 422) {
                        alertBox('error', 'Please check the form', errorList(res.data.errors));
                    } else if (res.status === 419) {
                        alertBox('warning', 'Page expired', 'Please refresh the page and submit the form again.');
                    } else if (res.status === 429) {
                        alertBox('warning', 'Too many attempts', 'Please wait a minute and try again.');
                    } else {
                        alertBox('error', 'Something went wrong', 'Please try again later.');
                    }
                })
                .catch(function () {
                    alertBox('error', 'Network error', 'Please check your internet connection and try again.');
                })
                .finally(function () {
                    if (button) { button.disabled = false; button.style.opacity = ''; }
                });
        });
    });
})();
