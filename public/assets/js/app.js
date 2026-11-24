
document.addEventListener('submit', function (event) {
    const form = event.target;
    if (form.matches('[data-confirm]') && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const deadlineInput = document.querySelector('#deadline');

    if (deadlineInput && typeof AirDatepicker !== 'undefined') {
        const currentValue = deadlineInput.value;
        let selectedDate = null;

        if (currentValue) {
            const parsedDate = new Date(currentValue);
            if (!Number.isNaN(parsedDate.getTime())) {
                selectedDate = parsedDate;
            }
        }

        new AirDatepicker(deadlineInput, {
            dateFormat(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');
                return `${year}-${month}-${day}T${hours}:${minutes}`;
            },
            timepicker: true,
            timeFormat: 'HH:mm',
            minutesStep: 5,
            autoClose: true,
            firstDay: 1,
            fixedHeight: true,
            isMobile: false,
            selectedDates: selectedDate ? [selectedDate] : [],
            buttons: [
                {
                    content: 'Сегодня',
                    onClick: (datepicker) => {
                        datepicker.selectDate(new Date());
                    }
                },
                'clear'
            ]
        });
    } else if (deadlineInput) {
        console.warn('Air Datepicker не загружен!');
    }

    if (typeof TomSelect !== 'undefined') {
        document.querySelectorAll('.js-custom-select').forEach(function (element) {
            if (element.tomselect) {
                return;
            }

            new TomSelect(element, {
                create: false,
                allowEmptyOption: true,
                closeAfterSelect: true,
                searchField: ['text'],
                placeholder: element.dataset.placeholder || 'Выберите вариант',
                render: {
                    no_results: function () {
                        return '<div class="no-results">Ничего не найдено</div>';
                    }
                }
            });
        });
    } else {
        console.warn('Tom Select не загружен!');
    }
});
