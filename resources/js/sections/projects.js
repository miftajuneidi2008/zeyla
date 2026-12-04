export function initProjects() {
    const dialog = document.getElementById('project-modal');
    if (!dialog) return;

    const body = dialog.querySelector('[data-modal-body]');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    let closing = false;

    function open(id) {
        const tpl = document.getElementById(`project-detail-${id}`);
        if (!tpl) return;
        body.replaceChildren(tpl.content.cloneNode(true));
        body.scrollTop = 0;
        closing = false;
        document.documentElement.style.overflow = 'hidden'; // lock page scroll
        dialog.showModal();
        requestAnimationFrame(() => dialog.classList.add('is-open'));
    }

    function close() {
        if (!dialog.open || closing) return;
        closing = true;
        document.documentElement.style.overflow = ''; // unlock now so the #contact jump works
        dialog.classList.remove('is-open');
        setTimeout(() => dialog.close(), reduce.matches ? 0 : 200);
    }

    dialog.addEventListener('close', () => {
        document.documentElement.style.overflow = '';
        closing = false;
    });

    // Esc closes with the same fade
    dialog.addEventListener('cancel', (e) => {
        e.preventDefault();
        close();
    });

    // Close buttons, the "Talk to us" link, and the dim backdrop
    dialog.addEventListener('click', (e) => {
        if (e.target === dialog) return close();
        if (e.target.closest('[data-modal-close], [data-modal-cta]')) close();
    });

    document.querySelectorAll('[data-project-open]').forEach((btn) => {
        btn.addEventListener('click', () => open(btn.dataset.projectOpen));
    });
}
