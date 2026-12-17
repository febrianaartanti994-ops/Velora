document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuButton = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const modal = document.getElementById('schedule-modal');
    const completeForm = document.getElementById('complete-form');
    const closeModalButtons = [
        document.getElementById('close-modal-x'),
        document.getElementById('close-modal-btn'),
    ].filter(Boolean);

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            mobileMenuButton.setAttribute('aria-expanded', String(!isExpanded));
            mobileMenu.classList.toggle('hidden', isExpanded);
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenuButton.setAttribute('aria-expanded', 'false');
                mobileMenu.classList.add('hidden');
            });
        });
    }

    if (!modal) {
        return;
    }

    const dayButtons = document.querySelectorAll('.calendar-day');
    const scheduleButtons = document.querySelectorAll('.schedule-item');
    const closeModal = () => {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');
    };

    const highlightDate = (dateString) => {
        dayButtons.forEach((button) => {
            const badge = button.querySelector('.day-badge');

            if (!badge) {
                return;
            }

            badge.classList.toggle('ring-2', button.dataset.date === dateString);
            badge.classList.toggle('ring-white', button.dataset.date === dateString);
            badge.classList.toggle('scale-105', button.dataset.date === dateString);
        });
    };

    const openScheduleModal = (schedule) => {
        if (!schedule) {
            return;
        }

        document.getElementById('modal-source').textContent =
            schedule.sumber === 'ai' ? 'Rekomendasi AI' : 'Jadwal Petani';
        document.getElementById('modal-title').textContent = schedule.jenis_aktivitas;
        document.getElementById('modal-date').textContent = schedule.tanggal_jadwal;
        document.getElementById('modal-note').textContent =
            schedule.catatan || 'Tidak ada catatan tambahan.';

        const targetName = schedule.nama_tanaman || schedule.nama_batch;
        const targetRow = document.getElementById('modal-target-row');
        targetRow.classList.toggle('hidden', !targetName);

        if (targetName) {
            document.getElementById('modal-target').textContent = targetName;
        }

        if (completeForm) {
            completeForm.action = `/activity/${schedule.id}/complete`;
            completeForm.classList.toggle('hidden', Boolean(schedule.is_completed));
        }

        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
        document.getElementById('close-modal-x').focus();
    };

    dayButtons.forEach((button) => {
        button.addEventListener('click', () => {
            highlightDate(button.dataset.date);
            openScheduleModal(JSON.parse(button.dataset.schedule || 'null'));
        });
    });

    scheduleButtons.forEach((button) => {
        button.addEventListener('click', () => {
            highlightDate(button.dataset.targetDate);
            openScheduleModal(JSON.parse(button.dataset.schedule || 'null'));
        });
    });

    closeModalButtons.forEach((button) => button.addEventListener('click', closeModal));

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
