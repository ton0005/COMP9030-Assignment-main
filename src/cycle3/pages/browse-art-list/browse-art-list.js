let artworks = [];
let filteredArtworks = [];
let currentPage = 1;
const itemsPerPage = 12;

/**
 * Initialize page behaviour after DOM ready.
 * - Kicks off artwork loading and waits for navbar component before
 *   initialising inline components (search wiring etc.).
 */

document.addEventListener('DOMContentLoaded', () => {
    const waitForSearchInput = () => new Promise(resolve => {
        const interval = setInterval(() => {
            const input = document.getElementById('filterSearchBox');
            if (input) { clearInterval(interval); resolve(input); }
        }, 50);
    });

    waitForSearchInput().then(input => {
        loadArtworks().then(() => {
            // Prefill from URL
            const params = new URLSearchParams(window.location.search);
            const searchQuery = params.get('search');

            const filterBtn = document.getElementById('filterSearchBtn');

            const doSearch = (term) => {
                const q = (term || '').toLowerCase();
                filteredArtworks = q
                    ? artworks.filter(a =>
                        (a.title || '').toLowerCase().includes(q) ||
                        (a.artist || '').toLowerCase().includes(q) ||
                        (a.description || '').toLowerCase().includes(q)
                      )
                    : [...artworks];
                currentPage = 1;
                displayArtworks();
                updatePagination();
            };

            // Prefill and filter if search param exists
            if (searchQuery) {
                input.value = searchQuery;
                doSearch(searchQuery);
            }

            // Bind input and button
            input.addEventListener('input', e => doSearch(e.target.value));
            if (filterBtn) filterBtn.addEventListener('click', () => doSearch(input.value));
        });
    });
});


// document.addEventListener('DOMContentLoaded', () => {
//     loadArtworks();
//     waitForNavbarThenInit();
// });

/**
 * loadArtworks
 * - Purpose: load artworks from PHP-injected data, normalise items (derive period/region),
 *   and initialise the gallery state.
 * - Side-effects: updates global `artworks` and `filteredArtworks`, 
 *   triggers rendering and pagination.
 * - Error modes: logs and hides loading indicator on data errors.
 */

function loadArtworks() {
    showLoading();
    return new Promise((resolve, reject) => {
        try {
            // Get artworks from PHP-injected data instead of fetching JSON
            const data = window.ARTWORKS_DATA || [];
            
            artworks = (data || []).map(a => ({
                ...a,
                period: derivePeriod(a.date),
                region: deriveRegion(a.coords),
                artType: deriveArtType(a)
            }));

            filteredArtworks = [...artworks];
            currentPage = 1;
            hideLoading();
            displayArtworks();
            updatePagination();
            resolve();
        } catch (err) {
            console.error('Error loading artworks:', err);
            hideLoading();
            reject(err);
        }
    });
}


// function loadArtworks() {
//     showLoading();
//     fetch('../../shared/assets/artworks.json')
//         .then(response => response.json())
//         .then(data => {
//             artworks = (data || []).map(a => ({
//                 ...a,
//                 period: derivePeriod(a.date),
//                 region: deriveRegion(a.coords)
//             }));

//             filteredArtworks = [...artworks];
//             currentPage = 1;
//             hideLoading();
//             displayArtworks();
//             updatePagination();
//             bindSearch();
//         })
//         .catch(err => {
//             console.error('Error loading artworks:', err);
//             hideLoading();
//         });
// }

/**
 * displayArtworks
 * - Purpose: render the current page of `filteredArtworks` into
 *   `#galleryGrid` as a set of `.card` elements.
 * - Inputs: relies on `currentPage`, `itemsPerPage`, and `filteredArtworks`.
 * - Side-effects: mutates `#galleryGrid` innerHTML and binds navigation
 *   handlers to the generated cards.
 */
function displayArtworks() {
    const grid = document.getElementById('galleryGrid');
    if (!grid) return;

    const start = (currentPage - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    const currentArtworks = filteredArtworks.slice(start, end);

    grid.innerHTML = currentArtworks.length
        ? currentArtworks.map(artwork => `
        <article class="card card--desktop" role="link" tabindex="0" data-id="${artwork.id}">
            <div class="card__media art-card-image">
                ${artwork.image
                    ? `<img class="card__media" src="${artwork.image}" alt="${artwork.title}">`
                    : `<div class="placeholder-text">${artwork.title}</div>`
                }
            </div>
            <div class="card__side art-card-content">
                <div class="card__text">
                    <h3 class="card__title">${artwork.title}</h3>
                    <p class="card__meta">by ${artwork.artist}</p>
                    <div class="description">${truncate(artwork.description, 140)}</div>
                </div>
            </div>
        </article>
    `).join('')
        : '<p>No artworks found.</p>';
    bindCardNavigation();
}

/**
 * bindCardNavigation
 * - Purpose: attach click and keyboard handlers to each generated card so
 *   it navigates to the artwork detail page when activated.
 * - Side-effects: registers DOM event listeners on `.card` elements.
 */
function bindCardNavigation() {
    const grid = document.getElementById('galleryGrid');
    if (!grid) return;
    const cards = grid.querySelectorAll('article.card');
    cards.forEach(card => {
        const id = card.dataset.id;
        if (!id) return;
        const navigate = () => {
            // Build a robust relative URL so it works under XAMPP subpaths
            const target = new URL('../art-detail-page/art-detail-page.php', window.location.href);
            target.searchParams.set('id', id);
            window.location.href = target.toString();
        };
        card.addEventListener('click', navigate);
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') navigate();
        });
    });
}

/**
 * truncate
 * - Purpose: safe utility to trim a string to `max` characters and add an
 *   ellipsis if truncated. Returns empty string for falsy inputs.
 */
function truncate(text, max) {
    if (!text) return '';
    return text.length > max ? text.slice(0, max-1) + '…' : text;
}

// Pagination
/**
 * changePage
 * - Purpose: change the pagination page by `direction` (+1 or -1) and
 *   re-render the gallery + pagination.
 */
function changePage(direction) {
    const totalPages = Math.ceil(filteredArtworks.length / itemsPerPage);
    if (direction === 1 && currentPage < totalPages) currentPage++;
    else if (direction === -1 && currentPage > 1) currentPage--;

    displayArtworks();
    updatePagination();
    document.getElementById('galleryGrid').scrollIntoView({ behavior: 'smooth' });
}

/**
 * updatePagination
 * - Purpose: rebuild pagination controls based on the number of filtered
 *   artworks and current page. Adds accessible page-number buttons.
 */
function updatePagination() {
    const totalPages = Math.ceil(filteredArtworks.length / itemsPerPage);
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const paginationInfo = document.getElementById('paginationInfo');
    const pageNumbers = document.getElementById('pageNumbers');

    prevBtn.disabled = currentPage === 1;
    nextBtn.disabled = currentPage === totalPages || totalPages === 0;

    if (paginationInfo) {
        paginationInfo.textContent = totalPages
            ? `Page ${currentPage} of ${totalPages}`
            : 'No results found';
    }

    // Maintain a single gallery-level result counter positioned above the gallery.
    // Show it when there's an active search query or any non-default filter applied.
    const gallery = document.getElementById('galleryGrid');
    let resultCount = document.getElementById('resultCount');
    if (!resultCount) {
        resultCount = document.createElement('div');
        resultCount.id = 'resultCount';
        resultCount.className = 'result-count';
        resultCount.style.margin = '0.75rem 0';
        if (gallery && gallery.parentNode) gallery.parentNode.insertBefore(resultCount, gallery);
    }

    const totalResults = filteredArtworks.length;

    // Determine whether filters are active
    const period = document.getElementById('filterPeriod')?.value || 'all';
    const region = document.getElementById('filterRegion')?.value || 'all';
    const artType = document.getElementById('filterArtType')?.value || 'all';
    const searchInput = document.getElementById('filterSearchBox');
    const hasQuery = !!(searchInput && (searchInput.value || '').trim());
    const filtersApplied = period !== 'all' || region !== 'all' || artType !== 'all';

    const shouldShow = hasQuery || filtersApplied;
    if (!shouldShow) {
        resultCount.style.display = 'none';
    } else {
        resultCount.style.display = '';
        resultCount.textContent = totalResults === 0
            ? '0 results'
            : `${totalResults} result${totalResults === 1 ? '' : 's'}`;
    }

    if (pageNumbers) {
        pageNumbers.innerHTML = '';
        for (let p = 1; p <= totalPages; p++) {
            const span = document.createElement('span');
            span.className = 'page-number' + (p === currentPage ? ' active' : '');
            span.textContent = p;
            span.setAttribute('role', 'button');
            span.tabIndex = 0;
            span.addEventListener('click', () => {
                if (currentPage === p) return;
                currentPage = p;
                displayArtworks();
                updatePagination();
                document.getElementById('galleryGrid').scrollIntoView({ behavior: 'smooth' });
            });
            span.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') { span.click(); }
            });
            pageNumbers.appendChild(span);
        }
    }
}

/**
 * bindSearch
 * - Purpose: wire the search input and button (from the search component)
 *   to filter the artworks client-side.
 */
function bindSearch() {
    const filterBox = document.getElementById('filterSearchBox');
    const filterBtn = document.getElementById('filterSearchBtn');

    const doSearch = (query) => {
        const term = (query || '').toLowerCase();
        filteredArtworks = term
            ? artworks.filter(a =>
                (a.title || '').toLowerCase().includes(term) ||
                (a.artist || '').toLowerCase().includes(term) ||
                (a.description || '').toLowerCase().includes(term)
            )
            : [...artworks];

        currentPage = 1;
        displayArtworks();
        updatePagination();
    };

    if (filterBox) {
        filterBox.addEventListener('input', e => doSearch(e.target.value));
    }
    if (filterBtn && filterBox) {
        filterBtn.addEventListener('click', () => doSearch(filterBox.value));
    }
}

/**
 * applyFilter
 * - Purpose: filter `artworks` by period and region selectors and reset
 *   pagination.
 */
function applyFilter() {
    const period = document.getElementById('filterPeriod')?.value || 'all';
    const region = document.getElementById('filterRegion')?.value || 'all';
    const artType = document.getElementById('filterArtType')?.value || 'all';

    filteredArtworks = artworks.filter(a => 
        (period === 'all' || a.period === period) &&
        (region === 'all' || a.region === region) &&
        (artType === 'all' || a.artType === artType)
    );

    currentPage = 1;
    displayArtworks();
    updatePagination();
}


/**
 * applySorting
 * - Purpose: sort `filteredArtworks` using the selected sort option and
 *   re-render the current page.
 */
function applySorting() {
    const sortBy = document.getElementById('sortBy')?.value || 'newest';

    filteredArtworks.sort((a, b) => {
        switch (sortBy) {
            case 'newest': return new Date(b.date) - new Date(a.date);
            case 'oldest': return new Date(a.date) - new Date(b.date);
            case 'title': return a.title.localeCompare(b.title);
            case 'artist': return a.artist.localeCompare(b.artist);
        }
    });

    displayArtworks();
}

// Reset 
/**
 * resetGallery
 * - Purpose: clear all filters and restore the full artworks list and
 *   initial pagination state.
 */
function resetGallery() {
    filteredArtworks = [...artworks];
    currentPage = 1;
    document.getElementById('sortBy').value = 'newest';
    document.getElementById('filterSearchBox').value = '';
    document.getElementById('filterPeriod').value = 'all';
    const artTypeEl = document.getElementById('filterArtType');
    if (artTypeEl) artTypeEl.value = 'all';
    document.getElementById('filterRegion').value = 'all';
    displayArtworks();
    updatePagination();
}

/**
 * openArtworkDetail
 * - Purpose: populate and open an in-page modal for the selected item.
 * - Side-effects: updates modal DOM nodes and toggles the `.open` class.
 */
function openArtworkDetail(id) {
    const artwork = artworks.find(a => a.id === id);
    if (!artwork) return;

    const modal = document.getElementById('artworkDetailModal');
    if (!modal) return;

    const img = document.getElementById('modalImage');
    const title = document.getElementById('modalTitle');
    const artist = document.getElementById('modalArtist');
    const desc = document.getElementById('modalDescription');
    const tags = document.getElementById('modalTags');

    if (artwork.image) {
        img.src = artwork.image;
        img.alt = artwork.title;
        img.style.display = '';
    } else img.style.display = 'none';

    title.textContent = artwork.title;
    artist.textContent = `by ${artwork.artist}`;
    desc.textContent = artwork.description;
    tags.innerHTML = (artwork.tags || []).map(t => `<span class="tag">${t}</span>`).join('');

    modal.classList.add('open');
}

/**
 * closeArtworkDetail
 * - Purpose: close the artwork detail modal if present.
 */
function closeArtworkDetail() {
    const modal = document.getElementById('artworkDetailModal');
    if (!modal) return;
    modal.classList.remove('open');
}

/**
 * showLoading / hideLoading
 * - Purpose: toggle visibility of loading indicator and gallery grid.
 */
function showLoading() {
    document.getElementById('loadingIndicator').style.display = 'block';
    document.getElementById('galleryGrid').style.display = 'none';
}
function hideLoading() {
    document.getElementById('loadingIndicator').style.display = 'none';
    document.getElementById('galleryGrid').style.display = 'grid';
}

/**
 * initInlineComponents
 * - Purpose: initialise UI components that require the navbar/search
 *   component to be present. Called after navbar load check.
 */
function initInlineComponents() {
    bindSearch();
    applyFilter();
}
/**
 * waitForNavbarThenInit
 * - Purpose: poll for the navbar component to be marked as `.loaded` then
 *   call initialisation hooks. Falls back to immediate init after timeout.
 */
function waitForNavbarThenInit(timeout = 2000) {
    const start = Date.now();
    const check = () => {
        const nav = document.querySelector('#navbar-placeholder');
        if (nav && nav.classList.contains('loaded')) {
            setTimeout(initInlineComponents, 50);
            return;
        }
        if (Date.now() - start < timeout) setTimeout(check, 100);
        else initInlineComponents();
    };
    check();
}

/**
 * derivePeriod
 * - Purpose: derive a coarser period classification from a date string.
 * - Returns: one of 'ancient', 'historic', or 'contemporary'.
 */
function derivePeriod(dateStr) {
    if (!dateStr) return 'contemporary';
    const y = (new Date(dateStr)).getFullYear();
    if (!y || isNaN(y)) return 'contemporary';
    if (y < 1900) return 'ancient';
    if (y < 1980) return 'historic';
    return 'contemporary';
}

/**
 * deriveRegion
 * - Purpose: very small heuristic to map coordinates to Australian
 *   state/territory codes used by the filter selector.
 * - Note: this is approximate and intentionally simple for demo use.
 */
function deriveRegion(coords) {
    // Very basic region mapping for Australia by lat/lng ranges.
    if (!coords || typeof coords.lat !== 'number') return 'other';
    const lat = coords.lat;
    const lng = coords.lng || 0;
    // Northern Territory approx
    if (lat <= -10 && lat >= -25 && lng >= 129 && lng <= 138) return 'nt';
    // Western Australia approx
    if (lng < 129 && lat <= -12 && lat >= -35) return 'wa';
    // South Australia approx
    if (lng >= 129 && lng <= 141 && lat < -26) return 'sa';
    // New South Wales approx
    if (lng > 141 || (lat < -28 && lat > -38 && lng >= 140)) return 'nsw';
    // Queensland approx
    if (lat > -28 && lat < -10 && lng >= 138) return 'qld';
    // Victoria
    if (lat < -36 && lat > -39) return 'vic';
    // Tasmania edge-case
    if (lat < -40) return 'tas';
    return 'other';
}

/**
 * deriveArtType
 * - Purpose: derive art type classification from the artwork's category or type field.
 * - Returns: one of 'cave-art', 'mural', 'fresco', 'mosaic', or 'other'.
 */
function deriveArtType(artwork) {
    // Check both category and type fields
    const category = (artwork.category || '').toLowerCase();
    const type = (artwork.type || '').toLowerCase();
    const style = (artwork.style || '').toLowerCase();
    
    // Check for specific art types
    if (category.includes('cave') || style.includes('cave') || type.includes('cave')) return 'cave-art';
    if (category.includes('mural') || style.includes('mural') || type.includes('mural')) return 'mural';
    if (category.includes('fresco') || style.includes('fresco') || type.includes('fresco')) return 'fresco';
    if (category.includes('mosaic') || style.includes('mosaic') || type.includes('mosaic')) return 'mosaic';
    
    return 'other';
}
