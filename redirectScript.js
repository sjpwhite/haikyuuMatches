export function switchPage(event) {
    if (event.currentTarget.id === 'header') {
        window.location.href = 'http://127.0.0.1:8000';
    } else {
        window.location.assign(event.currentTarget.dataset.url);
    }
}
document.getElementById('header').addEventListener('click', switchPage)