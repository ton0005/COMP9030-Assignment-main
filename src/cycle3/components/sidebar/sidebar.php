<?php
// sidebar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prepare session user info for JS
$sidebarUser = [
    "user_id"   => $_SESSION['user_id'] ?? null,
    "full_name" => $_SESSION['full_name'] ?? null,
    "role"      => $_SESSION['role'] ?? 'user',
];
?>

<aside
	class="sidebar"
	id="sidebar"
>
	<div class="sidebar__header">
		<h2 class="sidebar__title">Dashboard</h2>
	</div>
	<nav class="sidebar__nav">
		<!-- Artist Links -->
		<div
			class="sidebar__section"
			data-role="artist"
		>
			<h3 class="sidebar__section-title">Artist</h3>
			<ul>
				<li>

					<a href="../submit-artwork/submit-artwork.php"
						>Submit New Art Entry</a
					>
				</li>
				<li>
					<a href="../manage-submissions/manage-submissions.php"
						>Manage Submissions</a
					>
				</li>
				<li><a href="../artist-collections/artist-collections.php">Manage Collections</a></li>
				<li><a href="../artist-profile/profile-view.php">View or Update Profile</a></li>
			</ul>
		</div>

		<!-- General Public User -->
		<div
			class="sidebar__section"
			data-role="user"
		>
			<h3 class="sidebar__section-title">General Public User</h3>
			<ul>
				<li>

					<a href="../submit-artwork/submit-artwork.php"
						>Submit New Art Entry</a
					>
				</li>
				<li>
					<a href="../manage-submissions/manage-submissions.php"
						>Manage Submissions</a
					>
				</li>
				<li><a href="../artist-collections/artist-collections.php">Manage Collections</a></li>
				<li><a href="../artist-profile/profile-view.php">View or Update Profile</a></li>
				<li><a href="../request-artist-verification/request-artist-verification.php">Request Artist Verification</a></li>
				
			</ul>
		</div>

		<!-- Admin Links -->
		<div
			class="sidebar__section"
			data-role="admin"
		>
			<h3 class="sidebar__section-title">Admin</h3>
			<ul>
				<li><a href="../admin-dashboard/admin-dashboard.php">View Statistics</a></li>
				<li><a href="../admin-submissions-review/admin-submissions-review.php">Moderation Queues</a></li>
				<li><a href="../admin-user-management/admin-user-management.php">Manage Registered Users</a></li>
				<li><a href="../admin-category-tag-management/admin-category-tag-management.php">Manage Categories/Tags</a></li>
				<li><a href="../admin-sensitive-regions/admin-sensitive-regions.php">Manage Sensitive Regions</a></li>
				<li><a href="../admin-alerts/admin-alerts.php">Alerts & Notifications</a></li>
				<li><a href="../admin-dashboard/reports.php">Artwork Reports</a></li>
				<li><a href="../admin-contact-report/contact-report.php">Contact Report</a></li>
				<li><a href="../admin-audit-trail/version-history.php?artwork_id=<?= isset($artworkId)?(int)$artworkId:'' ?>">Audit Trail</a></li>
			</ul>
		</div>
	</nav>
</aside>

<script>
  window.loggedInUser = <?php echo json_encode($sidebarUser); ?>;
</script>
