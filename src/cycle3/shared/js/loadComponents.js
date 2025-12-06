// loadComponents.js
export function getBasePath() {
  const path = window.location.pathname;
  if (path.includes('/cycle3/')) return path.substring(0, path.indexOf('/cycle3/')) + '/cycle3/';
  if (path.includes('/src/cycle3/')) return path.substring(0, path.indexOf('/src/cycle3/')) + '/src/cycle3/';
  return './';
}

async function loadComponent(selector, componentPath) {
  const basePath = getBasePath();
  const res = await fetch(basePath + componentPath);
  if (!res.ok) throw new Error(`Cannot fetch ${componentPath}`);
  const html = await res.text();
  const container = document.querySelector(selector);
  if (!container) return null;
  container.innerHTML = html;

  // Fix image paths
  container.querySelectorAll('img').forEach(img => {
    const src = img.getAttribute('src');
    if (src && !src.startsWith('http') && !src.startsWith('/')) {
      img.src = basePath + src.replace(/^(\.\/)+/, '');
    }
  });

  container.classList.add('loaded');
  return container;
}

async function loadSessionUser() {
  const basePath = getBasePath();
  return new Promise((resolve, reject) => {
    const script = document.createElement('script');
    script.src = basePath + 'inc/session-user.php';
    script.onload = () => resolve();
    script.onerror = () => reject('Failed to load session-user.php');
    document.body.appendChild(script);
  });
}

export async function initComponents() {
  const basePath = getBasePath();

  // Load HTML components in parallel
  const [navbarContainer, footerContainer, sidebarContainer] = await Promise.all([
    loadComponent('#navbar-placeholder', 'components/navbar/navbar.php'),
    loadComponent('#footer-placeholder', 'components/footer/footer.php'),
    loadComponent('#sidebar-placeholder', 'components/sidebar/sidebar.php'),
  ]);

  // Load session user and wait for it to complete
  try {
    await loadSessionUser();
  } catch (err) {
    console.error(err);
  }

  // Initialize scripts AFTER HTML and user data exist
  try {
    if (navbarContainer) {
      const navbar = await import(basePath + 'components/navbar/navbar.js');
      navbar.initNavbar?.();
    }

    if (sidebarContainer) {
      const sidebar = await import(basePath + 'components/sidebar/sidebar.js');
      sidebar.initSidebarToggle?.();
    }
  } catch (err) {
    console.error('Script import failed:', err);
  }
}

document.addEventListener('DOMContentLoaded', initComponents);
