document.addEventListener('DOMContentLoaded', function () {
    function setupChips(chipsContainerId, hiddenInputId) {
        const container = document.getElementById(chipsContainerId);
        const hidden = document.getElementById(hiddenInputId);
        if (!container || !hidden) return;

        const customInput = container.querySelector('.variant-custom-input');

        let selected = [];
        try {
            const parsed = JSON.parse(hidden.value || '[]');
            if (Array.isArray(parsed)) selected = parsed;
        } catch (e) {
            selected = [];
        }

        function findChip(value) {
            return Array.from(container.querySelectorAll('.variant-chip')).find(function (chip) {
                return chip.dataset.value === value;
            });
        }

        function sync() {
            hidden.value = JSON.stringify(selected);
            container.querySelectorAll('.variant-chip').forEach(function (chip) {
                chip.classList.toggle('active', selected.indexOf(chip.dataset.value) >= 0);
            });
        }

        // Materialize chips for pre-selected custom values (e.g. on edit forms).
        selected.forEach(function (value) {
            if (findChip(value)) return;
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'variant-chip';
            chip.dataset.value = value;
            chip.textContent = value;
            container.insertBefore(chip, customInput);
        });

        container.addEventListener('click', function (e) {
            const chip = e.target.closest('.variant-chip');
            if (!chip) return;

            const value = chip.dataset.value;
            const idx = selected.indexOf(value);

            if (idx >= 0) {
                selected.splice(idx, 1);
            } else {
                selected.push(value);
            }

            sync();
        });

        if (customInput) {
            customInput.addEventListener('keydown', function (e) {
                if (e.key !== 'Enter') return;
                e.preventDefault();
                const value = this.value.trim();
                if (!value || selected.indexOf(value) >= 0) return;

                selected.push(value);

                if (!findChip(value)) {
                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = 'variant-chip';
                    chip.dataset.value = value;
                    chip.textContent = value;
                    container.insertBefore(chip, this);
                }

                sync();
                this.value = '';
            });
        }

        sync();
    }

    setupChips('color-chips', 'selected-colors');
    setupChips('size-chips', 'selected-sizes');
});
