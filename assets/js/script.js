function setCookie(name, value, days) {
    var expires = new Date();
    expires.setDate(expires.getDate() + days);
    document.cookie = name + '=' + encodeURIComponent(value) + '; expires=' + expires.toUTCString() + '; path=/';
}

function getCookie(name) {
    var parts = document.cookie.split('; ');
    for (var i = 0; i < parts.length; i++) {
        var pair = parts[i].split('=');
        if (pair[0] === name) {
            return decodeURIComponent(pair[1]);
        }
    }
    return '';
}

function isValidEmail(value) {
    var at = value.indexOf('@');
    var dot = value.lastIndexOf('.');
    return at > 0 && dot > at + 1 && dot < value.length - 1 && value.indexOf(' ') === -1;
}

function required(message) {
    return function (value) {
        return value === '' ? message : '';
    };
}

function emailRule(value) {
    return isValidEmail(value) ? '' : 'Enter a valid email address.';
}

function phoneRule(value) {
    return /^[6-9][0-9]{9}$/.test(value) ? '' : 'Enter a valid 10 digit phone number.';
}

function passwordRule(value) {
    var hasUpper = false;
    var hasLower = false;
    var hasDigit = false;
    for (var i = 0; i < value.length; i++) {
        var ch = value.charAt(i);
        if (ch >= 'A' && ch <= 'Z') {
            hasUpper = true;
        } else if (ch >= 'a' && ch <= 'z') {
            hasLower = true;
        } else if (ch >= '0' && ch <= '9') {
            hasDigit = true;
        }
    }
    if (value.length < 8 || !hasUpper || !hasLower || !hasDigit) {
        return 'Use at least 8 characters with uppercase, lowercase and a digit.';
    }
    return '';
}

function matchRule(otherField, message) {
    return function (value, form) {
        return value === form.elements[otherField].value ? '' : message;
    };
}

var rules = {
    register: {
        full_name: function (v) { return v.length < 3 ? 'Enter your full name (at least 3 letters).' : ''; },
        roll_number: function (v) { return /^[A-Za-z0-9]{6,20}$/.test(v) ? '' : 'Roll number must be 6 to 20 letters or digits.'; },
        email: emailRule,
        phone: phoneRule,
        department: required('Select your department.'),
        semester: required('Select your semester.'),
        password: passwordRule,
        confirm_password: matchRule('password', 'Passwords do not match.')
    },
    login: {
        email: emailRule,
        password: required('Password is required.')
    },
    password: {
        current_password: required('Enter your current password.'),
        new_password: passwordRule,
        confirm_password: matchRule('new_password', 'Passwords do not match.')
    },
    profile: {
        full_name: function (v) { return v.length < 3 ? 'Enter your full name (at least 3 letters).' : ''; },
        phone: phoneRule,
        department: required('Select your department.'),
        semester: required('Select your semester.')
    },
    category: {
        name: function (v) { return v.length < 2 ? 'Category name must be at least 2 characters.' : ''; }
    },
    feedback: {
        event_id: required('Select an event.'),
        rating: function (v) { return v === '' || v === '0' ? 'Please choose a star rating.' : ''; }
    },
    event: {
        title: function (v) { return v.length < 3 ? 'Title must be at least 3 characters.' : ''; },
        category_id: required('Select a category.'),
        description: function (v) { return v.length < 10 ? 'Description must be at least 10 characters.' : ''; },
        event_date: required('Select the event date.'),
        start_time: required('Select the start time.'),
        end_time: function (v, form) {
            if (v === '') { return 'Select the end time.'; }
            return v <= form.elements['start_time'].value ? 'End time must be after start time.' : '';
        },
        venue: function (v) { return v.length < 2 ? 'Enter the venue.' : ''; },
        max_participants: function (v) {
            var n = parseInt(v, 10);
            return isNaN(n) || n < 1 || n > 10000 ? 'Enter a number from 1 to 10000.' : '';
        },
        registration_deadline: function (v, form) {
            if (v === '') { return 'Select the registration deadline.'; }
            var deadline = new Date(v);
            var eventDate = new Date(form.elements['event_date'].value);
            return deadline > eventDate ? 'Deadline cannot be after the event date.' : '';
        }
    }
};

function showError(input, message) {
    var group = input.closest('.form-group');
    if (!group) { return; }
    var box = group.querySelector('.field-error');
    if (box) { box.textContent = message; }
    if (message !== '') {
        input.classList.add('invalid');
    } else {
        input.classList.remove('invalid');
    }
}

function checkField(form, name, rule) {
    var input = form.elements[name];
    if (!input) { return true; }
    var value = input.type === 'password' ? input.value : input.value.trim();
    var message = rule(value, form);
    showError(input, message);
    return message === '';
}

function setupValidation() {
    var forms = document.querySelectorAll('form[data-form]');
    for (var i = 0; i < forms.length; i++) {
        (function (form) {
            var set = rules[form.getAttribute('data-form')];
            if (!set) { return; }
            form.addEventListener('submit', function (event) {
                var firstBad = null;
                for (var name in set) {
                    if (!checkField(form, name, set[name]) && firstBad === null) {
                        firstBad = form.elements[name];
                    }
                }
                if (firstBad !== null) {
                    event.preventDefault();
                    if (firstBad.type !== 'hidden') { firstBad.focus(); }
                }
            });
            for (var field in set) {
                var input = form.elements[field];
                if (input && input.type !== 'hidden') {
                    input.addEventListener('blur', (function (n) {
                        return function () { checkField(form, n, set[n]); };
                    })(field));
                }
            }
        })(forms[i]);
    }
}

function setupConfirm() {
    var forms = document.querySelectorAll('form[data-confirm]');
    for (var i = 0; i < forms.length; i++) {
        forms[i].addEventListener('submit', function (event) {
            if (!window.confirm(this.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    }
}

function setupPasswordToggle() {
    var inputs = document.querySelectorAll('input[type="password"]');
    for (var i = 0; i < inputs.length; i++) {
        (function (input) {
            var wrap = document.createElement('div');
            wrap.className = 'pass-wrap';
            input.parentNode.insertBefore(wrap, input);
            wrap.appendChild(input);
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'toggle-pass';
            button.textContent = 'Show';
            wrap.appendChild(button);
            button.addEventListener('click', function () {
                if (input.type === 'password') {
                    input.type = 'text';
                    button.textContent = 'Hide';
                } else {
                    input.type = 'password';
                    button.textContent = 'Show';
                }
            });
        })(inputs[i]);
    }
}

function setupCounter() {
    var box = document.getElementById('comments');
    var counter = document.getElementById('commentsCount');
    if (!box || !counter) { return; }
    function update() {
        counter.textContent = box.value.length + ' / 500';
    }
    box.addEventListener('input', update);
    update();
}

function setupRating() {
    var box = document.getElementById('rating');
    var hidden = document.getElementById('ratingValue');
    if (!box || !hidden) { return; }
    var stars = box.querySelectorAll('.star');
    function paint(count) {
        for (var i = 0; i < stars.length; i++) {
            if (i < count) {
                stars[i].classList.add('on');
            } else {
                stars[i].classList.remove('on');
            }
        }
    }
    for (var i = 0; i < stars.length; i++) {
        (function (star) {
            var value = parseInt(star.getAttribute('data-value'), 10);
            star.addEventListener('click', function () {
                hidden.value = value;
                paint(value);
            });
            star.addEventListener('mouseover', function () { paint(value); });
            star.addEventListener('mouseout', function () { paint(parseInt(hidden.value, 10) || 0); });
        })(stars[i]);
    }
    paint(parseInt(hidden.value, 10) || 0);
}

function setupLiveSearch() {
    var search = document.getElementById('liveSearch');
    var cards = document.querySelectorAll('#eventGrid .event-card');
    if (!search || cards.length === 0) { return; }
    var count = document.getElementById('resultCount');
    var none = document.getElementById('noMatch');
    search.addEventListener('input', function () {
        var term = search.value.trim().toLowerCase();
        var shown = 0;
        for (var i = 0; i < cards.length; i++) {
            var text = cards[i].getAttribute('data-title');
            if (term !== '' && text.indexOf(term) === -1) {
                cards[i].style.display = 'none';
                continue;
            }
            cards[i].style.display = '';
            shown++;
        }
        count.textContent = shown;
        none.hidden = shown > 0;
    });
}

function setupAutoSubmit() {
    var ids = ['categoryFilter', 'whenFilter', 'eventFilter'];
    for (var i = 0; i < ids.length; i++) {
        var select = document.getElementById(ids[i]);
        if (select) {
            select.addEventListener('change', function () {
                this.form.submit();
            });
        }
    }
}

function setupMenus() {
    var pairs = [['navToggle', 'navLinks'], ['sideToggle', 'sidebar']];
    for (var i = 0; i < pairs.length; i++) {
        var button = document.getElementById(pairs[i][0]);
        var menu = document.getElementById(pairs[i][1]);
        if (button && menu) {
            button.addEventListener('click', (function (m) {
                return function () { m.classList.toggle('open'); };
            })(menu));
        }
    }
}

function setupLastVisit() {
    var box = document.getElementById('lastVisit');
    if (!box) { return; }
    var last = getCookie('cc_last_visit');
    if (last !== '') {
        var when = new Date(parseInt(last, 10));
        box.textContent = 'Welcome back! Your last visit was on ' + when.toDateString() + '.';
    } else {
        box.textContent = 'Welcome to CampusConnect!';
    }
    setCookie('cc_last_visit', String(new Date().getTime()), 30);
}

document.addEventListener('DOMContentLoaded', function () {
    setupPasswordToggle();
    setupValidation();
    setupConfirm();
    setupCounter();
    setupRating();
    setupLiveSearch();
    setupAutoSubmit();
    setupMenus();
    setupLastVisit();
});
