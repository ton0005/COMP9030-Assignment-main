<?php
// Optional: session_start();
// Optional: access control or includes here
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta
		name="viewport"
		content="width=device-width, initial-scale=1.0" />
	<title>Manage Submissions</title>

	<!-- Global CSS -->
	<link
		rel="stylesheet"
		href="../../shared/css/variables.css" />
	<link
		rel="stylesheet"
		href="../../shared/css/reset.css" />
	<link
		rel="stylesheet"
		href="../../shared/css/typography.css" />
	<link
		rel="stylesheet"
		href="../../shared/css/utilities.css" />

	<!-- Component CSS -->
	<link
		rel="stylesheet"
		href="../../components/navbar/navbar.css" />
	<link
		rel="stylesheet"
		href="../../components/footer/footer.css" />
	<link
		rel="stylesheet"
		href="../../components/sidebar/sidebar.css" />

	<!-- Page CSS -->
	<link
		rel="stylesheet"
		href="./manage-submissions.css" />
</head>

<body class="dashboard-page">
	<!-- Navbar -->
	<div id="navbar-placeholder"></div>

	<!-- Sidebar -->
	<div id="sidebar-placeholder"></div>

	<!-- Main Content -->
	<main class="main padding">
		<h1>Manage Submissions</h1>

		<!-- Search + Filters -->
		<section class="section">
			<div class="search-bar-wrapper">
				<!-- Art Type Filter -->
				<div
					class="filter-dropdown"
					data-dropdown="art-type">
					<label class="dropdown-label">Art Type</label>
					<div class="filter-selected">
						<span>All</span>
						<svg
							class="icon icon-dropdown"
							xmlns="http://www.w3.org/2000/svg"
							fill="none"
							viewBox="0 0 24 24"
							stroke="currentColor">
							<path
								stroke-linecap="round"
								stroke-linejoin="round"
								stroke-width="2"
								d="M19 9l-7 7-7-7" />
						</svg>
					</div>
					<ul class="filter-options">
						<li data-value="All">All</li>
						<li data-value="Painting">Painting</li>
						<li data-value="Digital">Digital</li>
						<li data-value="Sculpture">Sculpture</li>
						<li data-value="Textile">Textile</li>
						<li data-value="Other">Other</li>
					</ul>
				</div>

				<!-- Status Filter -->
				<div
					class="filter-dropdown"
					data-dropdown="status">
					<label class="dropdown-label">Status</label>
					<div class="filter-selected">
						<span>All</span>
						<svg
							class="icon icon-dropdown"
							xmlns="http://www.w3.org/2000/svg"
							fill="none"
							viewBox="0 0 24 24"
							stroke="currentColor">
							<path
								stroke-linecap="round"
								stroke-linejoin="round"
								stroke-width="2"
								d="M19 9l-7 7-7-7" />
						</svg>
					</div>
					<ul class="filter-options">
						<li data-value="All">All</li>
						<li data-value="Approved">Approved</li>
						<li data-value="Pending">Pending</li>
						<li data-value="Rejected">Rejected</li>
					</ul>
				</div>

				<!-- Submission Filter -->
				<div
					class="filter-dropdown"
					data-dropdown="submission">
					<label>Submission Status</label>
					<div class="filter-selected">
						<span>All</span>
						<svg
							class="icon icon-dropdown"
							xmlns="http://www.w3.org/2000/svg"
							fill="none"
							viewBox="0 0 24 24"
							stroke="currentColor">
							<path
								stroke-linecap="round"
								stroke-linejoin="round"
								stroke-width="2"
								d="M19 9l-7 7-7-7" />
						</svg>
					</div>
					<ul class="filter-options">
						<li data-value="All">All</li>
						<li data-value="Submitted">Submitted</li>
						<li data-value="Draft">Draft</li>
					</ul>
				</div>

				<!-- Search Input -->
				<div class="search-input-box">
					<input
						type="text"
						placeholder="Search artworks..."
						id="search-input" />
					<button class="icon-button">
						<svg
							class="icon icon-search"
							xmlns="http://www.w3.org/2000/svg"
							fill="none"
							viewBox="0 0 24 24"
							stroke="currentColor">
							<circle
								cx="11"
								cy="11"
								r="8"
								stroke-width="2" />
							<line
								x1="21"
								y1="21"
								x2="16.65"
								y2="16.65"
								stroke-width="2" />
						</svg>
					</button>
				</div>
			</div>
		</section>

		<!-- Artworks Table -->
		<section class="section">
			<div class="table-container">
				<table
					class="table"
					id="artworks-table">
					<thead>
						<tr>
							<th><input type="checkbox" id="select-all-checkbox" /></th>
							<th>Artwork</th>
							<th>Submission Status</th>
							<th>Type</th>
							<th>Date</th>
							<th>Approval Status</th>
							<th>Actions</th>
						</tr>
					</thead>

					<tbody>
						<!-- Populated by JS -->
					</tbody>
				</table>
			</div>
		</section>
	</main>

	<!-- Footer -->
	<div id="footer-placeholder"></div>

	<!-- JS -->
	<script
		type="module"
		src="../../shared/js/loadComponents.js"></script>
	<script
		type="module"
		src="./manage-submissions.js"></script>
</body>

</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 3
Gave structure to build upon and translation of ideas into code
#-# END COMMENT BLOCK #-# -->