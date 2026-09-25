// app.js — shared utilities for OrgaLIv


// =========================================
// NAVBAR
// =========================================

function initNav() {

    const user = DB.getCurrentUser();

    const dashLink =
        document.getElementById('dashLink');

    const navGuest =
        document.getElementById('navGuest');

    const navUser =
        document.getElementById('navUser');

    const userGreeting =
        document.getElementById('userGreeting');


    // USER LOGGED IN
    if (user) {

        if (navGuest)
            navGuest.style.display = 'none';

        if (navUser)
            navUser.style.display = 'flex';

        if (dashLink)
            dashLink.style.display = 'inline';

        if (userGreeting)
            userGreeting.textContent =
                'Hi, ' + user.name;
    }

    // USER NOT LOGGED IN
    else {

        if (navGuest)
            navGuest.style.display = 'flex';

        if (navUser)
            navUser.style.display = 'none';
    }
}


// =========================================
// LOGOUT
// =========================================

function logout() {

    DB.logout();

    window.location.href = 'index.html';
}


// =========================================
// COUNT ANIMATION
// =========================================

function animateCount(id, target) {

    const el =
        document.getElementById(id);

    if (!el) return;

    let current = 0;

    const step =
        Math.max(
            1,
            Math.floor(target / 40)
        );

    const timer = setInterval(() => {

        current =
            Math.min(
                current + step,
                target
            );

        el.textContent = current;

        if (current >= target) {

            clearInterval(timer);
        }

    }, 30);
}


// =========================================
// ORGAN EMOJI
// =========================================

function organEmoji(type) {

    const map = {

        Kidney: '🫘',
        Liver: '🫁',
        Heart: '🫀',
        Cornea: '👁️',
        Lung: '🫁',
        Pancreas: '🧬',
        Blood: '🩸',
        Bone: '🦴'
    };

    return map[type] || '🔬';
}


// =========================================
// BLOOD GROUP BADGE
// =========================================

function bloodBadgeClass(bg) {

    const map = {

        'O+': 'bg-red',
        'O-': 'bg-darkred',
        'A+': 'bg-blue',
        'A-': 'bg-darkblue',
        'B+': 'bg-green',
        'B-': 'bg-darkgreen',
        'AB+': 'bg-purple',
        'AB-': 'bg-darkpurple',
        'Any': 'bg-gray'
    };

    return map[bg] || 'bg-gray';
}


// =========================================
// TOAST MESSAGE
// =========================================

function showToast(
    msg,
    type = 'success'
) {

    const toast =
        document.createElement('div');

    toast.className =
        'toast toast-' + type;

    toast.textContent = msg;

    document.body.appendChild(toast);

    setTimeout(() => {

        toast.classList.add('show');

    }, 10);

    setTimeout(() => {

        toast.classList.remove('show');

        setTimeout(() => {

            toast.remove();

        }, 400);

    }, 3000);
}


// =========================================
// DATE FORMAT
// =========================================

function formatDate(str) {

    if (!str) return '';

    return new Date(str)
        .toLocaleDateString(
            'en-IN',
            {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            }
        );
}


// =========================================
// SAFE AUTH CHECK
// =========================================

function requireAuth() {

    return DB.getCurrentUser();
}


// =========================================
// SAFE HOSPITAL CHECK
// =========================================

function requireHospital() {

    const user =
        DB.getCurrentUser();

    if (
        !user ||
        user.type !== 'hospital'
    ) {

        return null;
    }

    return user;
}