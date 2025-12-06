<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Disclaimer - Indigenous Art Atlas</title>

	<!-- Global styles -->
	<link rel="stylesheet" href="../../shared/css/reset.css">
	<link rel="stylesheet" href="../../shared/css/variables.css">
	<link rel="stylesheet" href="../../shared/css/typography.css">
	<link rel="stylesheet" href="../../shared/css/utilities.css">

	<!-- Components -->
	<link rel="stylesheet" href="../../components/navbar/navbar.css">
	<link rel="stylesheet" href="../../components/footer/footer.css">

	<!-- Page styles -->
	<link rel="stylesheet" href="./disclaimer.css">
</head>
<body>
	<!-- Navbar -->
	<div id="navbar-placeholder"></div>

	<main class="main page-disclaimer" aria-labelledby="page-title">
			<section class="disclaimer-wrap">
				<h1 id="page-title">Disclaimer</h1>

				<p class="lead">The Indigenous Art Atlas is a community-focused platform. The information and materials published here are provided for general informational purposes only.</p>

				<hr class="info-pages-divider">
				<h2>Accuracy of Information</h2>
				<p>We strive to ensure the accuracy of artist biographies, artwork descriptions, and location information. However, we do not guarantee that all information is complete, current, or free from error. Users should verify details with the artist or organisation where appropriate.</p>

				<hr class="info-pages-divider">
				<h2>Copyright & Attribution</h2>
				<p>Artwork and images featured on this site are used with permission where possible. Copyright remains with the original artists or rights holders unless otherwise stated. Where you believe your copyright has been infringed, please contact us so we can review and take action.</p>

				<hr class="info-pages-divider">
				<h2>Cultural Sensitivity</h2>
				<p>Certain artworks and location details may be culturally sensitive. In those cases, we may provide approximate locations or withhold specific cultural information to respect community protocols. Please respect any guidance provided on individual artwork pages.</p>

				<hr class="info-pages-divider">
				<h2>External Links</h2>
				<p>This site may link to external websites for further information. We are not responsible for the content or practices of those sites.</p>

	
			</section>

					<aside class="disclaimer-aside" aria-labelledby="aside-title">
						<div class="contact-box">
							<h3 id="aside-title">Contact & Corrections</h3>
							<p>If you have questions, corrections or concerns about any content on this site, please get in touch and we will aim to respond and rectify issues promptly.</p>
							<a class="btn btn-primary" href="../contact-us/contact-us.php">Contact Us</a>
						</div>
					</aside>
			</section>
	</main>

	<div id="footer-placeholder"></div>

	<script type="module" src="../../shared/js/loadComponents.js"></script>
	<script type="module" src="./disclaimer.js"></script>
     <script>
            (function ensureFooterLogo() {
                const logoPath = '/src/cycle3/shared/assets/logo.webp';
                function setLogo() {
                    const footer = document.getElementById('footer-placeholder');
                    if (!footer) return false;
                    // Find existing img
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
