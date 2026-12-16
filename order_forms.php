<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
$pageTitle = 'Order Forms';
$activePage = 'order_forms';
include __DIR__ . '/includes/member_header.php';
?>
<div class="page-heading">
  <div><div class="breadcrumb">Home　/　Documentation　/　Order Forms</div><h1>Order Forms</h1><p>Prepare and manage order forms.</p></div>
</div>
<section class="panel member-module-status">
  <div class="member-module-status-icon">✓</div>
  <div class="member-module-status-copy">
    <span class="status status-completed">Complete</span>
    <h2>Order Forms</h2>
    <p>This documentation section is marked as complete in the member portal.</p>
  </div>
</section>
<section class="panel">
  <div class="panel-heading"><div><h2>Section Status</h2><p class="panel-description">Completion status for this member-side module.</p></div><span class="status status-completed">Complete</span></div>
  <div class="member-completion-row"><div><strong>Order Forms</strong><small>Member portal section</small></div><span class="status status-completed">Complete</span></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
