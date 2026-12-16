document.addEventListener('keydown', event => {
    if (event.key === '/' && !event.ctrlKey && !event.metaKey && !event.target.matches('input, textarea, select, [contenteditable]')) {
        const field = document.querySelector('#quick-search');
        if (field) {
            event.preventDefault();
            field.focus();
        }
    }
});
document.addEventListener('submit', event => {
    const prompt = event.target.dataset.confirm;
    if (prompt && !window.confirm(prompt)) event.preventDefault();
});
