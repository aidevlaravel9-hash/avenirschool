/* =========================================================
   CAREER PAGE FORMS (Teaching / Non-Teaching)
   - multi-select dropdowns: show selected values, require at least one
   - "Other" checkbox / department: show + require the extra field
   - CV upload: show chosen file name
   Sending + SweetAlert is done by avenir-forms.js
========================================================= */
(function () {
    'use strict';

    document.querySelectorAll('form.avenir-career-form').forEach(function (form) {

        // ---------- multi-select (checkbox) dropdowns ----------
        var multis = form.querySelectorAll('[data-required-multi]');

        function updateMulti(details) {
            var label = details.querySelector('.avenir-career-multi-selection');
            var checked = Array.prototype.map.call(details.querySelectorAll('input[type="checkbox"]:checked'), function (c) { return c.value; });
            if (label) {
                if (!label.dataset.placeholder) { label.dataset.placeholder = label.textContent.trim(); }
                label.textContent = checked.length === 0 ? label.dataset.placeholder
                    : (checked.length <= 3 ? checked.join(', ') : checked.length + ' selected');
            }
            if (checked.length) { setError(details, ''); }
        }

        function setError(details, message) {
            var field = details.closest('.avenir-career-field');
            var error = field ? field.querySelector('.avenir-career-error') : null;
            if (error) { error.textContent = message; }
        }

        multis.forEach(function (details) {
            details.addEventListener('change', function () { updateMulti(details); });
            updateMulti(details);
        });

        // ---------- "Other" reveal ----------
        function toggleWrap(wrapId, show) {
            var wrap = document.getElementById(wrapId);
            if (!wrap) { return; }
            wrap.hidden = !show;
            wrap.querySelectorAll('input, select, textarea').forEach(function (input) {
                input.disabled = !show;
                input.required = show;
                if (!show) { input.value = ''; }
            });
        }

        form.querySelectorAll('input[data-reveal]').forEach(function (box) {
            box.addEventListener('change', function () { toggleWrap(box.dataset.reveal, box.checked); });
        });
        form.querySelectorAll('select[data-other-select]').forEach(function (select) {
            select.addEventListener('change', function () { toggleWrap(select.dataset.otherSelect, select.value === 'Other'); });
        });

        // ---------- CV file name ----------
        form.querySelectorAll('.avenir-career-file-input').forEach(function (input) {
            var nameBox = form.querySelector('label[for="' + input.id + '"] .avenir-career-upload-name');
            var original = nameBox ? nameBox.textContent : '';
            input.addEventListener('change', function () {
                if (nameBox) { nameBox.textContent = input.files.length ? input.files[0].name : original; }
            });
            form.addEventListener('reset', function () {
                setTimeout(function () { if (nameBox) { nameBox.textContent = original; } }, 0);
            });
        });

        // after a successful submit avenir-forms.js resets the form
        form.addEventListener('reset', function () {
            setTimeout(function () {
                multis.forEach(function (details) { details.open = false; updateMulti(details); });
                form.querySelectorAll('input[data-reveal]').forEach(function (box) { toggleWrap(box.dataset.reveal, false); });
                form.querySelectorAll('select[data-other-select]').forEach(function (s) { toggleWrap(s.dataset.otherSelect, false); });
            }, 0);
        });

        // ---------- check "at least one" before sending (capture = runs first) ----------
        form.addEventListener('submit', function (event) {
            var firstEmpty = null;
            multis.forEach(function (details) {
                if (!details.querySelector('input[type="checkbox"]:checked')) {
                    setError(details, 'Please select at least one option.');
                    firstEmpty = firstEmpty || details;
                }
            });
            if (firstEmpty) {
                event.preventDefault();
                event.stopImmediatePropagation();
                firstEmpty.open = true;
                firstEmpty.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, true);
    });
})();
