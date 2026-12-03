<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.color = '#9CA8A3';
    Chart.defaults.font.family = '"Plus Jakarta Sans", "Inter", sans-serif';
    Chart.defaults.borderColor = 'rgba(255,255,255,0.07)';
    const sbRp = (v) => 'Rp ' + Number(v).toLocaleString('id-ID');

    function sbLine(id, labels, values, label, money) {
        const ctx = document.getElementById(id); if (!ctx) return;
        const g = ctx.getContext('2d').createLinearGradient(0, 0, 0, 260);
        g.addColorStop(0, 'rgba(46,229,125,0.35)'); g.addColorStop(1, 'rgba(46,229,125,0)');
        new Chart(ctx, { type: 'line', data: { labels, datasets: [{ label, data: values, borderColor: '#2EE57D', backgroundColor: g, fill: true, tension: .38, pointRadius: 3, pointBackgroundColor: '#2EE57D', borderWidth: 2.5 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => money ? sbRp(c.parsed.y) : c.parsed.y + ' booking' } } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => money ? (v >= 1000 ? (v / 1000) + 'rb' : v) : v, precision: 0 } }, x: { grid: { display: false } } } } });
    }
    function sbBar(id, labels, values, label) {
        const ctx = document.getElementById(id); if (!ctx) return;
        new Chart(ctx, { type: 'bar', data: { labels, datasets: [{ label, data: values, backgroundColor: 'rgba(46,229,125,0.55)', borderColor: '#2EE57D', borderWidth: 1.5, borderRadius: 8 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } } });
    }
    function sbDonut(id, labels, values) {
        const ctx = document.getElementById(id); if (!ctx) return;
        new Chart(ctx, { type: 'doughnut', data: { labels, datasets: [{ data: values, backgroundColor: ['#2EE57D', '#135E38', '#FACC15', '#60A5FA', '#F472B6', '#A78BFA'], borderColor: '#0b1210', borderWidth: 3 }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } } } });
    }
</script>
