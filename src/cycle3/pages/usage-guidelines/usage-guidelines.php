<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Usage Guidelines - Indigenous Art Atlas</title>

	<!-- Global styles -->
	<link rel="stylesheet" href="../../shared/css/reset.css">
	<link rel="stylesheet" href="../../shared/css/variables.css">
	<link rel="stylesheet" href="../../shared/css/typography.css">
	<link rel="stylesheet" href="../../shared/css/utilities.css">

	<!-- Components -->
	<link rel="stylesheet" href="../../components/navbar/navbar.css">
	<link rel="stylesheet" href="../../components/footer/footer.css">

	<!-- Page styles -->
	<link rel="stylesheet" href="./usage-guidelines.css">
</head>
<body>
	<!-- Navbar -->
	<div id="navbar-placeholder"></div>

	<main class="main page-guidelines" aria-labelledby="page-title">
		<section class="guidelines-wrap">
			<h1 id="page-title">Usage Guidelines</h1>

			<p class="lead">These guidelines outline what you can do on the Indigenous Art Atlas, what content is appropriate, and how we expect all users to behave.</p>
			
			<hr class="info-pages-divider">
			<h2>For Visitors</h2>
			<p>As a public visitor, you can:</p>
			<ul>
				<li>Browse and search Indigenous artworks, artists, and cultural sites.</li>
				<li>Learn from curated descriptions and community-provided information.</li>
				<li>Respect all cultural guidance displayed with each artwork.</li>
			</ul>

			<hr class="info-pages-divider">
			<h2>For Registered Users & Artists</h2>
			<p>When logged in, you can:</p>
			<ul>
				<li><strong>Submit new artworks</strong> with accurate descriptions, images, and context.</li>
				<li><strong>Manage your submissions</strong> — update or remove entries you have created.</li>
				<li><strong>Provide proper attribution</strong> when referencing other sources or communities.</li>
			</ul>

			<hr class="info-pages-divider">
			<h2>For Administrators</h2>
			<p>Administrators are responsible for:</p>
			<ul>
				<li>Moderating all submissions to ensure cultural sensitivity and accuracy.</li>
				<li>Removing content that is inappropriate, offensive, or lacks proper permission.</li>
				<li>Managing registered users and responding to reports or disputes.</li>
			</ul>

			<hr class="info-pages-divider">
			<h2>Content Standards</h2>
			<p>You may contribute:</p>
			<ul>
				<li>Original artworks you created.</li>
				<li>Publicly displayed art (murals, installations, performances) that you have documented respectfully.</li>
				<li>Historical Indigenous artworks with correct sources and context.</li>
			</ul>

			<p>You must <strong>not</strong> submit:</p>
			<ul>
				<li>Restricted or sacred cultural materials without community permission.</li>
				<li>Content that is offensive, derogatory, or misrepresents Indigenous cultures.</li>
				<li>Commercial promotions unrelated to Indigenous art.</li>
			</ul>

			<hr class="info-pages-divider">
			<h2>Ethical Considerations</h2>
			<p>We require all users to respect Indigenous cultural protocols. Please take the following actions where relevant:</p>
			<ul>
				<li><strong>Seek Permission:</strong> If you are submitting art or information that is not your own, ask the rightful cultural authority before sharing.</li>
				<li><strong>Provide Context:</strong> Explain the meaning, location, and background of the artwork, if appropriate, to support accurate understanding.</li>
				<li><strong>Respect Sacred Knowledge:</strong> Do not upload restricted images, stories, or practices without explicit approval from the community.</li>
				<li><strong>Use Respectful Language:</strong> Avoid stereotypes, offensive terms, or generalisations.</li>
			</ul>
			<div class="ethical-considerations-btns">
				<a class="btn btn-primary" href="../contact-us/contact-us.php">Request Permission or Report Content</a>
				<a class="btn btn-hero" href="../disclaimer/disclaimer.php"> View Full Ethical Considerations Disclaimer</a>	
			</div>

        
			<hr class="info-pages-divider">
			<h2>Enforcement</h2>
			<p>Violations of these guidelines may result in content removal, temporary suspension, or permanent bans. Administrators will prioritise Indigenous community voices when making decisions.</p>
		</section>

		<aside class="guidelines-aside" aria-labelledby="aside-title">
			<div class="contact-box">
				<h3 id="aside-title">Need Help?</h3>
				<p>If you are unsure whether your submission is appropriate, or if you have questions about these guidelines, please get in touch with our team.</p>
				<a class="btn btn-primary" href="../contact-us/contact-us.php">Contact Us</a>
				        
			</div>
		</aside>
	</main>

	<div id="footer-placeholder"></div>

	<script type="module" src="../../shared/js/loadComponents.js"></script>
	<script type="module" src="./usage-guidelines.js"></script>
	<script>
		(function ensureFooterLogo() {
			const logoPath = '/src/cycle3/shared/assets/logo.webp';
			function setLogo() {
				const footer = document.getElementById('footer-placeholder');
				if (!footer) return false;
				let img = footer.querySelector('img.footer__logo');
				if (img) {
					img.src = logoPath;
					img.style.display = '';
					return true;
				}
				const branding = footer.querySelector('.footer__branding') || footer;
				img = document.createElement('img');
				img.className = 'footer__logo';
				img.alt = 'Logo';
				img.src = logoPath;
				branding.insertBefore(img, branding.firstChild);
				return true;
			}

			let tries = 0;
			const max = 30;
			const id = setInterval(() => {
				tries++;
				if (setLogo() || tries >= max) clearInterval(id);
			}, 150);
		})();
	</script>
</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 2
kara0268's Link 1 and Link 2
Provided efficiency in repetitive tasks
#-# END COMMENT BLOCK #-# -->