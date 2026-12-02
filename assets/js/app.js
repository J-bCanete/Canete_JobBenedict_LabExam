(function () {
    'use strict';

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    function setError(form, name, message) {
        var field = form.querySelector('[name="' + name + '"]');
        var text = form.querySelector('[data-error-for="' + name + '"]');
        if (!field || !text) return;
        field.closest('.field').classList.toggle('has-error', !!message);
        text.textContent = message || '';
    }

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var type = form.dataset.validate;
            var valid = true;
            var val = function (n) { return form.elements[n] ? form.elements[n].value.trim() : ''; };
            var raw = function (n) { return form.elements[n] ? form.elements[n].value : ''; };

            function check(name, message) {
                setError(form, name, message);
                if (message) valid = false;
            }

            if (type === 'register') {
                check('name', val('name') === '' ? 'Enter your username.' :
                    (val('name').length < 2 ? 'Username must be at least 2 characters.' : ''));
            }

            check('email', val('email') === '' ? 'Enter your email address.' :
                (!emailPattern.test(val('email')) ? 'Enter a valid email, like name@example.com.' : ''));

            if (type === 'login') {
                check('password', raw('password') === '' ? 'Enter your password.' : '');
            } else {
                check('password', raw('password') === '' ? 'Enter a password.' :
                    (raw('password').length < 8 ? 'Password requires at least 8 characters' : ''));
                check('confirm', raw('confirm') === '' ? 'Re-enter your password.' :
                    (raw('confirm') !== raw('password') ? 'Password does not match' : ''));
            }

            if (!valid) {
                event.preventDefault();
                if (type === 'login') {
                    var t = document.getElementById('page-title');
                    var s = document.getElementById('page-subtitle');
                    if (t) t.textContent = 'Oh no!';
                    if (s) s.textContent = 'Try again!';
                }
                var first = form.querySelector('.has-error input');
                if (first) first.focus();
            }
        });
    });
})();
