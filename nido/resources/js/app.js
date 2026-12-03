import 'bootstrap';

/**
 * Calcola la differenza esatta in anni, mesi e giorni tra una data di nascita e oggi.
 */
function calcolaEtaDettagliata(dateString) {
    if (!dateString) {
        return '';
    }

    const parts = dateString.split('-').map(Number);
    if (parts.length !== 3 || parts.some(isNaN)) {
        return '';
    }

    const birthDate = new Date(parts[0], parts[1] - 1, parts[2]);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    birthDate.setHours(0, 0, 0, 0);

    if (birthDate > today) {
        return 'La data selezionata è nel futuro';
    }

    let years = today.getFullYear() - birthDate.getFullYear();
    let months = today.getMonth() - birthDate.getMonth();
    let days = today.getDate() - birthDate.getDate();

    if (days < 0) {
        months -= 1;
        const previousMonth = new Date(today.getFullYear(), today.getMonth(), 0);
        days += previousMonth.getDate();
    }

    if (months < 0) {
        years -= 1;
        months += 12;
    }

    const anniLabel = years === 1 ? '1 anno' : `${years} anni`;
    const mesiLabel = months === 1 ? '1 mese' : `${months} mesi`;
    const giorniLabel = days === 1 ? '1 giorno' : `${days} giorni`;

    return `${anniLabel} ${mesiLabel} e ${giorniLabel}`;
}

document.addEventListener('DOMContentLoaded', () => {
    const birthInputs = document.querySelectorAll('[data-birth-input]');

    birthInputs.forEach((input) => {
        const targetId = input.getAttribute('data-birth-target');
        const targetParagraph = targetId ? document.getElementById(targetId) : null;

        const updateAgeText = () => {
            if (!targetParagraph) {
                return;
            }
            const testo = calcolaEtaDettagliata(input.value);
            const textSpan = targetParagraph.querySelector('[data-age-text]');
            if (testo) {
                if (textSpan) {
                    textSpan.textContent = testo;
                } else {
                    targetParagraph.textContent = testo;
                }
                targetParagraph.classList.remove('d-none');
            } else {
                targetParagraph.classList.add('d-none');
            }
        };

        input.addEventListener('input', updateAgeText);
        input.addEventListener('change', updateAgeText);
        updateAgeText();
    });

    const cfInputs = document.querySelectorAll('input[name="codice_fiscale"]');
    cfInputs.forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.toUpperCase();
        });
    });

    // Chiusura automatica dei messaggi alert success dopo 5 secondi
    const successAlerts = document.querySelectorAll('.alert-success');
    successAlerts.forEach((alertEl) => {
        setTimeout(() => {
            if (alertEl && alertEl.parentNode) {
                alertEl.classList.remove('show');
                alertEl.classList.add('fade');
                setTimeout(() => {
                    alertEl.remove();
                }, 300);
            }
        }, 5000);
    });
});
