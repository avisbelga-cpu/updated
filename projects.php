<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();

$pageTitle = 'Project Design';
$activePage = 'projects';

/* Preview records. Connect this list to the project database table when available. */
$projects = [
    ['title' => 'Youth Development Program', 'date' => 'Dec 02, 2026', 'status' => 'Ongoing'],
    ['title' => 'Community Clean-Up Drive', 'date' => 'Nov 18, 2026', 'status' => 'Completed'],
    ['title' => 'Sports Equipment Acquisition', 'date' => 'Nov 05, 2026', 'status' => 'For Review'],
    ['title' => 'Barangay Information Campaign', 'date' => 'Oct 20, 2026', 'status' => 'Pending'],
];
include __DIR__ . '/includes/member_header.php';
?>
<div class="page-heading">
  <div><div class="breadcrumb">Home　/　Project Design</div><h1>Project Design</h1><p>Track project proposals through their different stages.</p></div>
</div>
<section class="summary-grid project-status-grid">
  <?php
  $statusCounts = ['Total Projects' => count($projects), 'Ongoing' => 0, 'Pending' => 0, 'For Review' => 0, 'Completed' => 0];
  foreach ($projects as $project) {
      if (isset($statusCounts[$project['status']])) $statusCounts[$project['status']]++;
  }
  foreach ($statusCounts as $label => $count):
  ?>
  <article class="summary-card"><div class="summary-top"><span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span><span class="summary-icon"><?= $label === 'Completed' ? '✓' : '▤' ?></span></div><strong class="summary-value"><?= $count ?></strong><small>Project record(s)</small></article>
  <?php endforeach; ?>
</section>
<section class="panel">
  <div class="panel-heading">
    <div><h2>Project Records</h2><p class="panel-description">Ongoing, pending, for-review, and completed projects are managed in this section.</p></div>
    <div class="table-tools"><input id="projectSearch" type="search" placeholder="Search projects..." aria-label="Search projects"><select id="statusFilter" aria-label="Filter by status"><option value="">All Status</option><option>Ongoing</option><option>Pending</option><option>For Review</option><option>Completed</option></select></div>
  </div>
  <div class="table-wrap"><table id="projectsTable"><thead><tr><th>Project Title</th><th>Date Created</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($projects as $project): $statusClass = strtolower(str_replace(' ', '-', $project['status'])); ?>
    <tr data-status="<?= htmlspecialchars($project['status'], ENT_QUOTES, 'UTF-8') ?>"><td class="strong-cell"><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($project['date'], ENT_QUOTES, 'UTF-8') ?></td><td><span class="status status-<?= htmlspecialchars($statusClass, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($project['status'], ENT_QUOTES, 'UTF-8') ?></span></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
  <div class="table-footer"><span id="recordCount">Showing <?= count($projects) ?> project records</span><span>Use the status filter to track project progress.</span></div>
</section>
<script>
(() => {
  const search = document.getElementById('projectSearch');
  const filter = document.getElementById('statusFilter');
  const rows = [...document.querySelectorAll('#projectsTable tbody tr')];
  const count = document.getElementById('recordCount');
  function update() {
    const term = search.value.toLowerCase().trim();
    let visible = 0;
    rows.forEach(row => {
      const matchesText = row.textContent.toLowerCase().includes(term);
      const matchesStatus = !filter.value || row.dataset.status === filter.value;
      row.hidden = !(matchesText && matchesStatus);
      if (!row.hidden) visible++;
    });
    count.textContent = `Showing ${visible} of ${rows.length} project records`;
  }
  search.addEventListener('input', update);
  filter.addEventListener('change', update);
})();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
