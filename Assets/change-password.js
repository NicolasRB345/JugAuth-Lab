async function doChangePassword() {
    const response = await fetch('/change-password', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            username: document.getElementById('username').value,
            password: document.getElementById('password').value
        })
    });

    const data = await response.json();
    alert(data.message);

    if (data.success) {
        document.location = '/login';
    }
}