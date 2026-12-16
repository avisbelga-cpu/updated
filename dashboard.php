<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';

/*
 * Preview records: replace this array with a database query when the
 * projects table is connected. Only Completed projects belong here.
 */
$completedProjects = [
    ['title' => 'Community Clean-Up Drive', 'date' => 'Nov 18, 2026', 'status' => 'Completed'],
    ['title' => 'Youth Sports Development Program', 'date' => 'Oct 24, 2026', 'status' => 'Completed'],
    ['title' => 'Barangay Information Campaign', 'date' => 'Sep 12, 2026', 'status' => 'Completed'],
];

include __DIR__ . '/includes/member_header.php';
?>
<div class="page-heading">
  <div>
    <div class="breadcrumb">Home　/　Dashboard</div>
    <h1>Dashboard</h1>
    <p>View completed SK projects and the completion status of member portal sections.</p>
  </div>
</div>

<section class="summary-grid">
  <article class="summary-card">
    <div class="summary-top"><span>Completed Projects</span><span class="summary-icon">✓</span></div>
    <strong class="summary-value"><?= count($completedProjects) ?></strong>
    <small>Projects marked as completed</small>
  </article>
  <article class="summary-card">
    <div class="summary-top"><span>Project Design</span><span class="summary-icon">▣</span></div>
    <strong class="summary-value">Tracking</strong>
    <small>Ongoing, pending, and other project statuses</small>
  </article>
  <article class="summary-card">
    <div class="summary-top"><span>Procurement</span><span class="summary-icon">✓</span></div>
    <strong class="summary-value">Complete</strong>
    <small>All procurement sections</small>
  </article>
  <article class="summary-card">
    <div class="summary-top"><span>Documentation</span><span class="summary-icon">✓</span></div>
    <strong class="summary-value">Complete</strong>
    <small>All documentation sections</small>
  </article>
</section>

<section class="panel">
  <div class="panel-heading">
    <div><h2>Completed Projects</h2><p class="panel-description">Only projects with a Completed status are displayed here. View Project Design for projects still in progress or awaiting action.</p></div>
    <a class="button button-secondary" href="projects.php">View Project Design</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Project Title</th><th>Date Completed</th><th>Status</th></tr></thead>
      <tbody>
      <?php if ($completedProjects): ?>
        <?php foreach ($completedProjects as $project): ?>
          <tr>
            <td class="strong-cell"><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($project['date'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><span class="status status-completed">Completed</span></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="3">No completed projects to display yet.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer"><span>Showing <?= count($completedProjects) ?> completed project(s)</span><span>Ongoing and pending projects are listed under Project Design.</span></div>
</section>

<section class="panel">
  <div class="panel-heading"><div><h2>Section Completion</h2><p class="panel-description">Procurement and Documentation sections are marked complete in the member portal.</p></div></div>
  <div class="member-completion-list">
    <div class="member-completion-row"><div><strong>Procurement</strong><small>PR, PQ, Negotiated Procurement, AOC, PO, Inspection &amp; Acceptance</small></div><span class="status status-completed">Complete</span></div>
    <div class="member-completion-row"><div><strong>Documentation</strong><small>Document Library, Attendance, Order Forms, Recipient Forms</small></div><span class="status status-completed">Complete</span></div>
  </div>
</section>
<div class="page-footnote">SK Carolina Community Information System · Member Portal</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
