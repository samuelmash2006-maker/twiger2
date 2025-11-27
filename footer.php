<footer class="text-center py-3" style="color:#ccc; font-size:0.9rem; text-shadow:0 0 5px #00ffe7;">
    <div class="container">
        © <?= date('Y'); ?> Twiger Event Planners — Powered by Samuel
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
<script>
    // Toggle password visibility
    function togglePassword(inputId, iconClass) {
        const input = document.getElementById(inputId);
        const icon = document.querySelector(iconClass);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // Animate counters
    document.querySelectorAll('.counter').forEach(el => {
        let count = parseInt(el.innerText);
        el.innerText = '0';
        let step = Math.ceil(count / 50);
        let current = 0;
        const interval = setInterval(() => {
            current += step;
            if (current >= count) {
                el.innerText = count;
                clearInterval(interval);
            } else {
                el.innerText = current;
            }
        }, 20);
    });
</script>
