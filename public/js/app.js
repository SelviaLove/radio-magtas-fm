document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    document.querySelectorAll('[data-tabs]').forEach((tabGroup) => {
        tabGroup.querySelectorAll('[data-tab]').forEach((button) => {
            button.addEventListener('click', () => {
                const target = button.dataset.tab;
                tabGroup.querySelectorAll('[data-tab]').forEach((item) => item.classList.remove('active'));
                button.classList.add('active');
                document.querySelectorAll('[data-panel]').forEach((panel) => {
                    panel.classList.toggle('active', panel.dataset.panel === target);
                });
            });
        });
    });

    const audio = document.querySelector('[data-radio-audio]');
    const toggle = document.querySelector('[data-player-toggle]');
    if (audio && toggle) {
        toggle.addEventListener('click', async () => {
            try {
                if (audio.paused) {
                    await audio.play();
                    toggle.innerHTML = '<i data-lucide="pause"></i>';
                    toggle.classList.add('playing');
                } else {
                    audio.pause();
                    toggle.innerHTML = '<i data-lucide="play"></i>';
                    toggle.classList.remove('playing');
                }
                if (window.lucide) {
                    window.lucide.createIcons();
                }
            } catch (error) {
                alert('Streaming belum bisa diputar. Periksa URL stream di file .env.');
            }
        });
    }
});
