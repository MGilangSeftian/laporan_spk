
document.addEventListener('DOMContentLoaded', function () {

    // Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const appWrapper = document.getElementById('appWrapper');

    if (sidebarToggle && appWrapper) {
        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                appWrapper.classList.toggle('sidebar-open');
            } else {
                appWrapper.classList.toggle('sidebar-collapsed');
            }
        });
    }

    // Password Toggle untuk Login dan Register
    const passwordButtons = document.querySelectorAll('.toggle-password');

    passwordButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const targetId = button.dataset.target || 'password';
            const passwordInput = document.getElementById(targetId);

            if (!passwordInput) return;

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            button.innerHTML = isPassword
                ? `
                    <svg width="20" height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5
                        c6.5 0 10 7 10 7a13 13 0 0 1-3 3.8"/>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12
                        s3.5 7 10 7a10 10 0 0 0 4-.8"/>
                    </svg>
                `
                : `
                    <svg width="20" height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                `;

            button.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Lihat password'
            );
        });

    });

});
