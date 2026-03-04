<h3>Welcome to Dashboard</h3>
<p>Dashboard sederhana. Tambahkan grafik Chart.js, kalender, atau ringkasan di sini.</p>
<canvas id="chartMain" width="400" height="150"></canvas>
<script>
if (typeof Chart !== 'undefined') {
    const ctx = document.getElementById('chartMain').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: { labels: ['A','B','C'], datasets: [{ label: 'Sample', data: [3,7,4], backgroundColor: ['#007bff','#28a745','#ffc107'] }] }
    });
}
</script>