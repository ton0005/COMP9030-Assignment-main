<?php
/**
 * browse-art-list.php
 * --------------------
 * Purpose: Display artworks from database with filtering, search and pagination.
 * Fetches artworks dynamically from the MySQL database and provides the same
 * functionality as the cycle2 HTML/JS version.
 */

require_once '../../inc/session.inc.php';
require_once '../../inc/dbconn.inc.php';
require_once '../../inc/url.inc.php';

// use normalize_image_url from inc/url.inc.php

// Fetch all artworks with artist information and images
$sql = "SELECT
            a.id,
            a.title,
            a.description,
            a.type,
            a.location,
            a.latitude,
            a.longitude,
            a.created_at,
            a.updated_at,
            u.full_name as artist_name,
            ai.url as image_url,
            ai.alt_text
        FROM artworks a
        INNER JOIN submissions s ON a.id = s.artwork_id
        LEFT JOIN users u ON a.artist_id = u.id
        LEFT JOIN artwork_images ai ON a.id = ai.artwork_id AND ai.sort_order = 0
        WHERE s.approval_status = 'Approved'
        ORDER BY a.created_at DESC";

$result = mysqli_query($conn, $sql);
$artworks = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $artworks[] = [
            'id' => $row['id'],
            'title' => htmlspecialchars($row['title']),
            'description' => htmlspecialchars($row['description'] ?? ''),
            'type' => htmlspecialchars($row['type'] ?? ''),
            'artist' => htmlspecialchars($row['artist_name'] ?? 'Unknown Artist'),
            'location' => htmlspecialchars($row['location'] ?? ''),
            'image' => $row['image_url'] ? normalize_image_url($row['image_url']) : '',
            'date' => $row['created_at'],
            'coords' => [
                'lat' => (float)$row['latitude'],
                'lng' => (float)$row['longitude']
            ]
        ];
    }
}

// Convert to JSON for JavaScript
$artworksJson = json_encode($artworks);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse our Collection - Art Gallery</title>
    <!--
        browse-art-list.php
        ---------------------
        Purpose: list artworks with filtering, search and pagination.
        - The page injects a search-with-filter component into
            `#search-filter-placeholder` using the shared loader helper.
        - `browse-art-list.js` expects specific DOM hooks:
            - `#galleryGrid` to render artwork cards
            - `#loadingIndicator` to show/hide loading state
            - `#paginationContainer`, `#prevBtn`, `#nextBtn`, `#pageNumbers`
            - filter controls with IDs: `filterPeriod`, `filterRegion`, `filterArtType`, `sortBy`
        - The shared navbar/footer are injected at runtime; the JS waits for
            the navbar to be marked `.loaded` before wiring some components.
    -->
    <link rel="stylesheet" href="../../shared/css/variables.css">
    <link rel="stylesheet" href="../../shared/css/reset.css">
    <link rel="stylesheet" href="../../shared/css/typography.css">
    <link rel="stylesheet" href="../../shared/css/utilities.css">

    <link rel="stylesheet" href="../../components/navbar/navbar.css">
    <link rel="stylesheet" href="../../components/footer/footer.css">
    <link rel="stylesheet" href="../../components/card/card.css">
    <link rel="stylesheet" href="../../components/search-with-filter/search-wtih-filter.css">

    <link rel="stylesheet" href="browse-art-list.css">
</head>
<body>

    <div id="navbar-placeholder" class="navbar"></div>
    <main class="main">
    <div class="container">
        <div class="page-title">
            <h1>Browse our Collection</h1>
            <p>Discover amazing artworks from our Indigenous artists</p>
        </div>

        <div class="search-filter-section">
            <div class="filter-container">
                <div class="filters">
                    <div id="search-filter-placeholder" class="filter-group search-center"></div>
                    <div class="filter-group">
                        <label for="sortBy">Sort by</label>
                        <select class="filter-select" id="sortBy" onchange="applySorting()">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="title">Title A-Z</option>
                            <option value="artist">Artist A-Z</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="filterPeriod">Period</label>
                        <select class="filter-select" id="filterPeriod" onchange="applyFilter()">
                            <option value="all">All Periods</option>
                            <option value="ancient">Ancient</option>
                            <option value="historic">Historic</option>
                            <option value="contemporary">Contemporary</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="filterArtType">Art Type</label>
                        <select class="filter-select" id="filterArtType" onchange="applyFilter()">
                            <option value="all">All Types</option>
                            <option value="cave-art">Cave Art</option>
                            <option value="mural">Mural</option>
                            <option value="fresco">Fresco</option>
                            <option value="mosaic">Mosaic</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="filterRegion">Region</label>
                        <select class="filter-select" id="filterRegion" onchange="applyFilter()">
                            <option value="all">All Regions</option>
                            <option value="nt">Northern Territory</option>
                            <option value="wa">Western Australia</option>
                            <option value="sa">South Australia</option>
                            <option value="nsw">New South Wales</option>
                            <option value="qld">Queensland</option>
                            <option value="vic">Victoria</option>
                            <option value="tas">Tasmania</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="loading" id="loadingIndicator">
            <div class="spinner"></div>
            <p>Loading artworks...</p>
        </div>

        <div class="gallery-grid" id="galleryGrid"></div>

        <div class="pagination" id="paginationContainer">
            <button id="prevBtn" class="pagination-btn" aria-label="Previous page" onclick="changePage(-1)">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span class="btn-text">Previous</span>
            </button>

            <div id="pageNumbers" class="page-numbers" aria-hidden="false"></div>

            <button id="nextBtn" class="pagination-btn" aria-label="Next page" onclick="changePage(1)">
                <span class="btn-text">Next</span>
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>        
    </main>

    <div id="footer-placeholder" class="footer"></div>

    <script type="module" src="../../shared/js/loadComponents.js"></script>
        <script>
            // Ensure any images injected into the footer use a correct base path
            (function fixFooterImgs(){
                const path = window.location.pathname;
                const idx = path.indexOf('/src/cycle3/');
                const base = idx !== -1 ? path.substring(0, idx + '/src/cycle3/'.length)
                                                                 : (path.includes('/cycle3/') ? path.substring(0, path.indexOf('/cycle3/') + '/cycle3/'.length) : './');
                const fix = (root) => {
                    root.querySelectorAll && root.querySelectorAll('#footer-placeholder img').forEach(img => {
                        const src = img.getAttribute('src');
                        if (!src || src.startsWith('http') || src.startsWith('/') || src.startsWith('data:')) return;
                        img.src = (base + src.replace(/^(?:\.\/)+/, '')).replace(/\/+/g,'/');
                    });
                };
                fix(document);
                const mo = new MutationObserver(muts => muts.forEach(m => m.addedNodes.forEach(n => fix(n))));
                mo.observe(document.body, {childList:true, subtree:true});
                window.addEventListener('beforeunload', ()=>mo.disconnect());
            })();
        </script>
    <script>
        document.addEventListener('DOMContentLoaded', async () => {

            const selector = '#search-filter-placeholder';
            const componentPath = '../../components/search-with-filter/search-with-filter.html';

            function safeLog(...args) {
                try { console.log('[loader]', ...args); } catch(e){}
            }

            safeLog('starting loader for', selector, componentPath);

            try {
                let container = null;
                if (window.loadComponent && typeof window.loadComponent === 'function') {
                    safeLog('calling window.loadComponent');
                    container = await window.loadComponent(selector, componentPath);
                    safeLog('window.loadComponent returned', !!container);
                }

                if (!container) {
                    safeLog('fallback: manual fetch of', componentPath);
                    const res = await fetch(componentPath);
                    if (!res.ok) throw new Error('fetch failed: ' + res.status);
                    const html = await res.text();
                    container = document.querySelector(selector);
                    if (!container) throw new Error('container not found: ' + selector);
                    container.innerHTML = html;
                    container.classList.add('loaded');
                    safeLog('manual inject complete');
                }

                if (container) {
                    const input = container.querySelector('input');
                    const btn = container.querySelector('.icon-button');
                    if (input) input.id = 'filterSearchBox';
                    if (btn) btn.id = 'filterSearchBtn';
                    safeLog('wired input/button IDs');
                }
            } catch (err) {
                safeLog('loader error:', err && err.message ? err.message : err);
            }
        });
    </script>
    
    <!-- Inject artworks data from PHP -->
    <script>
        // Artworks data from database
        window.ARTWORKS_DATA = <?php echo $artworksJson; ?>;
    </script>
    
    <script src="browse-art-list.js"></script>
    <script>
        (function ensureFooterLogo() {
            const logoPath = "<?php echo htmlspecialchars(normalize_image_url('src/cycle3/shared/assets/logo.webp')); ?>";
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
<!-- #-# START COMMENT BLOCK #-#
//AI Tool used
//ton0005's Link 2
//Gave structure to build upon and translation of ideas into code
//#-# END COMMENT BLOCK #-# -->