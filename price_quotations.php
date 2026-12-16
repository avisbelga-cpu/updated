<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
$pageTitle = 'Price Quotation (PQ)';
$activePage = 'price_quotations';
include __DIR__ . '/includes/member_header.php';
?>
<div class="page-heading">
  <div><div class="breadcrumb">Home　/　Procurement　/　Price Quotation (PQ)</div><h1>Price Quotation (PQ)</h1><p>Record and review supplier price quotations.</p></div>
</div>
<section class="panel member-module-status">
  <div class="member-module-status-icon">✓</div>
  <div class="member-module-status-copy">
    <span class="status status-completed">Complete</span>
    <h2>Price Quotation (PQ)</h2>
    <p>This procurement section is marked as complete in the member portal.</p>
  </div>
</section>
<section class="panel">
  <div class="panel-heading"><div><h2>Section Status</h2><p class="panel-description">Completion status for this member-side module.</p></div><span class="status status-completed">Complete</span></div>
  <div class="member-completion-row"><div><strong>Price Quotation (PQ)</strong><small>Member portal section</small></div><span class="status status-completed">Complete</span></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
