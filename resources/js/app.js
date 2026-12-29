import './bootstrap';
import './side-panel';
import './driver-form';
import './trip-form';
import './account';
import './list-search';

const openNavigation = document.getElementById('open-navigation');
const navigation = document.getElementById('mobile-navigation');

if (openNavigation && navigation?.showModal) {
    openNavigation.hidden = false;
    openNavigation.addEventListener('click', () => navigation.showModal());

    // O botão pode não receber foco ao ser acionado por toque.
    navigation.addEventListener('close', () => openNavigation.focus({ preventScroll: true }));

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
    const trigger = menu.querySelector('summary');

    // Alguns navegadores enviam a tecla ao summary sem abrir o menu.
    // Evitamos a ação padrão para que cada tecla alterne o menu uma única vez.
    trigger.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' && event.key !== ' ') return;

        event.preventDefault();
        if (!event.repeat) menu.open = !menu.open;
    });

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
