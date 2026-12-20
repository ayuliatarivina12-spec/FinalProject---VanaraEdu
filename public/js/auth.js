
function togglePassword(id, button) {
    const input = document.getElementById(id);

    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = 'Sembunyikan';
    } else {
        input.type = 'password';
        button.textContent = 'Lihat';
    }
}