
function openAddModal() {
    window.location.href = '/?action=create';
}

function openEditModal(userId) {
    window.location.href = '/?action=edit&id=' + userId;
}

function viewUser(id) {
    window.location.href = '/?action=view&id=' + id;
}

function deleteUser(id, login) {
    if (confirm(`Are you sure you want to delete user "${login}"?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/?action=delete&id=' + id;
        document.body.appendChild(form);
        form.submit();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    });
});

