document.addEventListener('DOMContentLoaded', function () {
    // Mobile navigation toggle
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function () {
            navLinks.classList.toggle('active');
        });
    }

    // Live word counter for comment textarea
    const commentTextarea = document.getElementById('comment');
    const wordCounter = document.getElementById('wordCounter');
    if (commentTextarea && wordCounter) {
        commentTextarea.addEventListener('input', function () {
            const words = commentTextarea.value.trim().split(/\s+/).filter(Boolean);
            const count = words.length;
            wordCounter.textContent = count + ' / 100 words';
            wordCounter.style.color = count > 100 ? 'var(--danger)' : 'var(--text-light)';
        });
    }

    // Comment form validation (required fields + word limit)
    const commentForm = document.getElementById('commentForm');
    if (commentForm) {
        commentForm.addEventListener('submit', function (e) {
            const name = commentForm.querySelector('#name').value.trim();
            const email = commentForm.querySelector('#email').value.trim();
            const comment = commentForm.querySelector('#comment').value.trim();
            const wordCount = comment.split(/\s+/).filter(Boolean).length;

            if (!name || !email || !comment) {
                e.preventDefault();
                alert('Please fill in all fields before submitting your comment.');
                return;
            }
            if (wordCount > 100) {
                e.preventDefault();
                alert('Your comment exceeds the 100-word limit. Please shorten it.');
            }
        });
    }

    // Smooth scroll for internal anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId.length > 1) {
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });

    // ---- Secret key access for Admin login ----
    // Type this word anywhere on the site (not while typing in a form field)
    // to be redirected to the admin login page.
    const SECRET_CODE = 'manifestadmin';
    let secretBuffer = '';

    function getLoginPath() {
        return window.location.pathname.includes('/admin/') ? '../login.php' : 'login.php';
    }

    document.addEventListener('keydown', function (e) {
        const active = document.activeElement;
        const isTyping = active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA');
        if (isTyping) return;

        if (e.key.length === 1) {
            secretBuffer += e.key.toLowerCase();
            secretBuffer = secretBuffer.slice(-SECRET_CODE.length);

            if (secretBuffer === SECRET_CODE) {
                secretBuffer = '';
                window.location.href = getLoginPath();
            }
        }
    });
});