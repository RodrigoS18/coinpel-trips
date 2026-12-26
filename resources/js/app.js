import './bootstrap';

const openNavigation = document.getElementById('open-navigation');
const navigation = document.getElementById('mobile-navigation');

if (openNavigation && navigation) {
    openNavigation.addEventListener('click', () => navigation.showModal());

    // O painel ocupa toda a altura e fica encostado à esquerda.
    navigation.addEventListener('click', (event) => {
        if (event.clientX >= navigation.getBoundingClientRect().right) {
            navigation.close();
        }
    });

    window.addEventListener('resize', () => {
        if (navigation.open && !openNavigation.getClientRects().length) {
            navigation.close();
        }
    });
}

const actions = document.querySelectorAll('[data-row-actions]');

for (const menu of actions) {
    menu.addEventListener('toggle', () => {
        menu.classList.remove('opens-up');

        if (menu.open) {
            const list = menu.querySelector('[data-action-list]');
            const bounds = list.getBoundingClientRect();

            if (bounds.bottom > window.innerHeight && menu.getBoundingClientRect().top > bounds.height) {
                menu.classList.add('opens-up');
            }
        }
    });
}

function closeOutsideActions(event) {
    const menu = document.querySelector('[data-row-actions][open]');

    if (menu && !menu.contains(event.target)) {
        menu.open = false;
    }
}

document.addEventListener('click', closeOutsideActions);
document.addEventListener('focusin', closeOutsideActions);

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    const menu = document.querySelector('[data-row-actions][open]');

    if (menu) {
        menu.open = false;
        menu.querySelector('summary').focus();
    }
});
