// Toggle dropdown menu
document.getElementById('user-menu-button').addEventListener('click', function() {
    document.getElementById('user-menu').classList.toggle('hidden');
});

document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".hamburger").forEach(hamburger => {
        hamburger.addEventListener("click", function() {
            document.querySelector(".sidebar-toggle").classList.toggle("hidden");
            document.querySelector(".sideside").classList.toggle("-translate-x-full");
        });
    });
});

// Show modal
function showModal(type) {
    const modal = document.getElementById(`${type}-modal`);
    modal.classList.remove('hidden');
}
// Hide modal
function hideModal(type) {
    const modal = document.getElementById(`${type}-modal`);
    modal.classList.add('hidden');
}