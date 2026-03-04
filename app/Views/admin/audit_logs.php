<h3>Audit Logs</h3>
<p>Daftar aktivitas user di sistem (last 100 entries).</p>

<table class="table table-striped table-sm" id="tblAuditLogs">
    <thead>
        <tr>
            <th>Timestamp</th>
            <th>User ID</th>
            <th>Action</th>
            <th>Table</th>
            <th>Record ID</th>
            <th>IP</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($logs as $log): ?>
        <tr>
            <td><?= esc($log['created_at']) ?></td>
            <td><?= esc($log['user_id']) ?></td>
            <td><?= esc($log['action']) ?></td>
            <td><?= esc($log['table_name']) ?></td>
            <td><?= esc($log['record_id']) ?></td>
            <td><?= esc($log['ip_address']) ?></td>
            <td>
                <button class="btn btn-sm btn-info" onclick="showDetails('<?= htmlspecialchars($log['new_values'] ?? '{}') ?>')">View</button>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<script>
function showDetails(data) {
    try {
        let obj = JSON.parse(data);
        alert(JSON.stringify(obj, null, 2));
    } catch(e) {
        alert('Invalid JSON: ' + data);
    }
}
document.addEventListener('DOMContentLoaded', function(){
    if (typeof $ !== 'undefined' && $.fn.DataTable) {
        $('#tblAuditLogs').DataTable({ order: [[0, 'desc']] });
    }
});
</script>