document.addEventListener('DOMContentLoaded', setupTree);

function setupTree() {
    const branches = document.querySelectorAll('[data-branch]');

    branches.forEach(function(branch) {
        const toggleBtn = branch.querySelector('[data-toggle]');

        if (!toggleBtn) return;

        toggleBtn.addEventListener('click', function() {
            branch.classList.toggle('node--open');
        });
    });
}
