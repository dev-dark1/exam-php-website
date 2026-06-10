const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');

if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
        const open = navLinks.classList.toggle('is-open');
        navToggle.setAttribute('aria-expanded', String(open));
    });
}

const revealItems = document.querySelectorAll('.reveal');

if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    revealItems.forEach((item) => observer.observe(item));
} else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
}

const voteForm = document.querySelector('#voteForm');
const modal = document.querySelector('#confirmModal');
const confirmMessage = document.querySelector('#confirmMessage');
const confirmVote = document.querySelector('#confirmVote');
const cancelVote = document.querySelector('#cancelVote');
let pendingSubmit = false;

function escapeHtml(value) {
    return value.replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    }[char]));
}

function showFieldError(field, message) {
    field.classList.add('input-error');
    field.setCustomValidity(message);
    field.reportValidity();
}

function clearFieldErrors(form) {
    form.querySelectorAll('.input-error').forEach((field) => {
        field.classList.remove('input-error');
        field.setCustomValidity('');
    });
}

if (voteForm && modal && confirmVote && cancelVote && confirmMessage) {
    voteForm.addEventListener('submit', (event) => {
        if (pendingSubmit) {
            return;
        }

        event.preventDefault();
        clearFieldErrors(voteForm);

        const studentId = voteForm.querySelector('#id_etudiant');
        const studentName = voteForm.querySelector('#nom_etudiant');
        const candidate = voteForm.querySelector('#id_candidat');

        if (!studentId.value.trim()) {
            showFieldError(studentId, 'Veuillez saisir votre identifiant etudiant.');
            return;
        }

        if (studentId.value.trim().length > 20) {
            showFieldError(studentId, 'L identifiant ne doit pas depasser 20 caracteres.');
            return;
        }

        if (!studentName.value.trim()) {
            showFieldError(studentName, 'Veuillez saisir votre nom complet.');
            return;
        }

        if (!candidate.value) {
            showFieldError(candidate, 'Veuillez choisir un candidat.');
            return;
        }

        const candidateName = candidate.options[candidate.selectedIndex].text.trim();
        confirmMessage.innerHTML = `
            <strong>Etes-vous sur ?</strong><br>
            Nom : ${escapeHtml(studentName.value.trim())}<br>
            ID : ${escapeHtml(studentId.value.trim())}<br>
            Candidat : ${escapeHtml(candidateName)}
        `;
        modal.hidden = false;
        confirmVote.focus();
    });

    confirmVote.addEventListener('click', () => {
        pendingSubmit = true;
        modal.hidden = true;
        voteForm.submit();
    });

    cancelVote.addEventListener('click', () => {
        modal.hidden = true;
        pendingSubmit = false;
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.hidden = true;
        }
    });
}

function createVoteChart(canvasId, config) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    new Chart(canvas, config);
}

if (window.voteResults && Array.isArray(window.voteResults.labels)) {
    const labels = window.voteResults.labels;
    const votes = window.voteResults.votes;
    const percents = window.voteResults.percents;
    const colors = ['#1267ff', '#071a3d', '#22c55e', '#f8c14a', '#7c3aed'];

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#07111f',
                    font: { weight: 'bold' },
                },
            },
            tooltip: {
                callbacks: {
                    label: (context) => {
                        const value = context.raw ?? 0;
                        const percent = percents[context.dataIndex] ?? 0;
                        return `${context.label}: ${value} votes (${percent}%)`;
                    },
                },
            },
        },
        animation: {
            duration: 900,
            easing: 'easeOutQuart',
        },
    };

    createVoteChart('pieChart', {
        type: 'pie',
        data: { labels, datasets: [{ data: votes, backgroundColor: colors, borderColor: '#ffffff', borderWidth: 3 }] },
        options: commonOptions,
    });

    createVoteChart('doughnutChart', {
        type: 'doughnut',
        data: { labels, datasets: [{ data: votes, backgroundColor: colors, borderColor: '#ffffff', borderWidth: 3 }] },
        options: { ...commonOptions, cutout: '64%' },
    });

    createVoteChart('barChart', {
        type: 'bar',
        data: { labels, datasets: [{ label: 'Votes', data: votes, backgroundColor: colors, borderRadius: 8 }] },
        options: { ...commonOptions, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
    });

    createVoteChart('horizontalBarChart', {
        type: 'bar',
        data: { labels, datasets: [{ label: 'Votes', data: votes, backgroundColor: colors, borderRadius: 8 }] },
        options: { ...commonOptions, indexAxis: 'y', scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } },
    });

    createVoteChart('lineChart', {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Pourcentage',
                data: percents,
                borderColor: '#1267ff',
                backgroundColor: 'rgba(18, 103, 255, 0.14)',
                tension: 0.35,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: '#071a3d',
            }],
        },
        options: { ...commonOptions, scales: { y: { beginAtZero: true, max: 100 } } },
    });
}
