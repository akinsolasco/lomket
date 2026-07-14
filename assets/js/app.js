(function () {
    var navToggle = document.querySelector('.nav-toggle');
    var siteNav = document.querySelector('.site-nav');

    if (navToggle && siteNav) {
        navToggle.addEventListener('click', function () {
            var isOpen = siteNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    var revealItems = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach(function (item) {
            observer.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
    }

    var filterButtons = document.querySelectorAll('[data-filter]');
    var courseCards = document.querySelectorAll('[data-course-category]');

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var filter = button.getAttribute('data-filter');

            filterButtons.forEach(function (item) {
                item.classList.remove('active');
            });
            button.classList.add('active');

            courseCards.forEach(function (card) {
                var category = card.getAttribute('data-course-category');
                card.classList.toggle('hidden', filter !== 'all' && category !== filter);
            });
        });
    });

    var courseSelect = document.getElementById('course-select');
    var enrollButtons = document.querySelectorAll('[data-enroll-course]');

    enrollButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var course = button.getAttribute('data-enroll-course');
            if (courseSelect) {
                courseSelect.value = course;
            }

            var apply = document.getElementById('apply');
            if (apply) {
                apply.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    var fileInputs = document.querySelectorAll('.file-input');
    fileInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            var small = input.parentElement ? input.parentElement.querySelector('small') : null;
            if (small && input.files && input.files.length) {
                small.textContent = 'Selected: ' + input.files[0].name;
            }
        });
    });
}());
