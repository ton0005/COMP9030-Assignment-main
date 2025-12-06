function getBasePath() {
  // Find /src/cycle2/ in the path
  const path = window.location.pathname;
  const idx = path.indexOf('/src/cycle2/');
  if (idx !== -1) {
    return path.substring(0, idx + '/src/cycle2/'.length);
  }
  return './';
}

async function loadComponent(selector, componentPath) {
  try {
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

    // Add 'loaded' class to fade in
    container.classList.add('loaded');
    return container;
  } catch (err) {
    console.error('Component load failed:', err);
    return null;
  }
}

// OG ===
// async function initComponents() {
//   const basePath = getBasePath();

//   await loadComponent('#navbar-placeholder', 'components/navbar/navbar.html');
//   await loadComponent('#navbar-admin-placeholder', 'components/navbar-admin/navbar-admin.html');
//   await loadComponent('#footer-placeholder', 'components/footer/footer.html');
//   await loadComponent('#sidebar-placeholder', 'components/sidebar/sidebar.html');

//   try {
//     const navbar = await import(basePath + 'components/navbar/navbar.js');
//     navbar.initNavbar?.();

//     const sidebar = await import(basePath + 'components/sidebar/sidebar.js');
//     sidebar.initSidebarToggle?.();
//   } catch (err) {
//     console.error('Script import failed:', err);
//   }
// }

async function initComponents() {
  const basePath = getBasePath();

  await loadComponent('#navbar-placeholder', 'components/navbar/navbar.html');
  await loadComponent('#navbar-admin-placeholder', 'components/navbar-admin/navbar-admin.html');
  await loadComponent('#footer-placeholder', 'components/footer/footer.html');
  
  // Sidebar must be loaded and fully parsed before calling init
  const sidebarContainer = await loadComponent('#sidebar-placeholder', 'components/sidebar/sidebar.html');
  
  if (sidebarContainer) {
    // Wait a tick to ensure children are parsed
    setTimeout(async () => {
      try {
        const sidebar = await import(basePath + 'components/sidebar/sidebar.js');
        sidebar.initSidebarToggle?.();
      } catch (err) {
        console.error('Sidebar script import failed:', err);
      }
    }, 0);
  }

  try {
    const navbar = await import(basePath + 'components/navbar/navbar.js');
    navbar.initNavbar?.();
  } catch (err) {
    console.error('Navbar script import failed:', err);
  }
}

document.addEventListener('DOMContentLoaded', initComponents);

