import { getBasePath } from '../../shared/js/loadComponents.js';

/* ------------------ AUTO-REDIRECT ADMINS ------------------ */
(function redirectAdminDashboard() {
  const user = window.loggedInUser;
  if (user?.role === "admin" && !window.location.pathname.includes("/admin-") && !window.location.pathname.includes("/submit-artwork")) {
    window.location.href = getBasePath() + "pages/admin-dashboard/admin-dashboard.php";
  }
})();

/* ------------------ NAVBAR VISIBILITY ------------------ */
function toggleNavbarActions() {
  const user = window.loggedInUser;

  const loggedOutEls = document.querySelectorAll('.navbar__actions-logged-out, .mobile-actions-logged-out');
  const loggedInEls  = document.querySelectorAll('.navbar__actions-logged-in, .mobile-actions-logged-in');
  const navLinks     = document.querySelector('.navbar__links');
  const mobileLinks  = document.querySelector('.mobile-links');
  const submitBtns   = document.querySelectorAll('#submit-artwork-btn');
  const avatars      = document.querySelectorAll('.navbar__avatar');
  const userTray     = document.querySelector('.navbar__usertray'); // <- NEW

  // --- Not logged in ---
  if (!user?.user_id) {
    loggedOutEls.forEach(el => el.style.display = 'flex');
    loggedInEls.forEach(el => el.style.display = 'none');
    if (navLinks) navLinks.style.display = '';
    if (mobileLinks) mobileLinks.style.display = '';
    submitBtns.forEach(btn => btn.style.display = '');
    if (userTray) userTray.style.display = 'none'; // <- HIDE TRAY
    return;
  }

  // --- Admin ---
  if (user.role === 'admin') {
    loggedOutEls.forEach(el => el.style.display = 'none');
    loggedInEls.forEach(el => el.style.display = 'none');
    if (navLinks) navLinks.style.display = 'none';
    if (mobileLinks) mobileLinks.style.display = 'none';
    submitBtns.forEach(btn => btn.style.display = 'none');
    avatars.forEach(av => av.style.display = 'flex');
    if (userTray) userTray.style.display = 'flex'; // <- SHOW TRAY
    return;
  }

  // --- Artist / General User ---
  loggedOutEls.forEach(el => el.style.display = 'none');
  loggedInEls.forEach(el => el.style.display = 'flex');
  if (navLinks) navLinks.style.display = '';
  if (mobileLinks) mobileLinks.style.display = '';
  submitBtns.forEach(btn => btn.style.display = '');
  avatars.forEach(av => av.style.display = 'flex');
  if (userTray) userTray.style.display = 'flex'; // <- SHOW TRAY
}


/* ------------------ DASHBOARD BUTTON ------------------ */
export function setDashboardButtonBehavior() {
  const desktopBtn = document.getElementById("dashboardToggle");
  const mobileBtn  = document.getElementById("dashboardToggleMobile");
  if (!desktopBtn || !mobileBtn) return;

  const isDashboardPage = document.body.classList.contains("dashboard-page");

  const updateText = (btn) => {
    const user = window.loggedInUser;
    btn.textContent = !user
      ? "Go to Dashboard"
      : isDashboardPage ? "Exit Dashboard" : "Go to Dashboard";
  };

  updateText(desktopBtn);
  updateText(mobileBtn);

  const handleClick = () => {
    const user = window.loggedInUser;
    const basePath = getBasePath();

    if (!user?.user_id) {
      window.location.href = basePath + "pages/login/login.php";
      return;
    }

    if (isDashboardPage) {
      window.location.href = basePath + "index.php";
      return;
    }

    if (user.role === "artist" || user.role === "user") {
      window.location.href = basePath + "pages/manage-submissions/manage-submissions.php";
    } else if (user.role === "admin") {
      window.location.href = basePath + "pages/admin-dashboard/admin-dashboard.php";
    }
  };

  desktopBtn.addEventListener("click", handleClick);
  mobileBtn.addEventListener("click", handleClick);
}

/* ------------------ NAVBAR MOBILE ------------------ */
function initNavbarMobile() {
  document.querySelectorAll('.navbar').forEach(navbar => {
    const hamburger = navbar.querySelector('.navbar__hamburger');
    const mobilePanel = navbar.querySelector('.navbar__mobile-panel');
    if (hamburger && mobilePanel) {
      hamburger.addEventListener('click', () => mobilePanel.classList.toggle('show'));
    }

    const mobileLinks = mobilePanel?.querySelectorAll('.mobile-links a, .mobile-dashboard-links a') || [];
    mobileLinks.forEach(link => link.addEventListener('click', () => mobilePanel.classList.remove('show')));
  });
}

/* ------------------ AVATAR DROPDOWNS ------------------ */
function initAvatarDropdowns() {
  document.querySelectorAll('.navbar__avatar').forEach(avatar => {
    const dropdown = avatar.querySelector('.avatar-dropdown');
    avatar.addEventListener('click', () => dropdown.classList.toggle('show'));
  });

  document.addEventListener('click', e => {
    document.querySelectorAll('.avatar-dropdown').forEach(dd => {
      if (!dd.parentElement.contains(e.target)) dd.classList.remove('show');
    });
  });
}

/* ------------------ LOGOUT ------------------ */
function initLogout() {
  const logoutLinks = document.querySelectorAll('.logout-link');
  const basePath = getBasePath();
  logoutLinks.forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      window.loggedInUser = null;
      localStorage.removeItem('loggedInUser');
      window.location.href = basePath + "logout.php";
    });
  });
}

/* ------------------ SIDEBAR -> MOBILE ------------------ */
function injectSidebarLinksIntoMobilePanel() {
  const sidebarNav = document.querySelector(".sidebar__nav");
  const mobilePanel = document.querySelector(".navbar__mobile-panel");
  const user = window.loggedInUser;
  if (!sidebarNav || !mobilePanel || !user) return;

  const roleSection = sidebarNav.querySelector(`[data-role="${user.role}"]`);
  if (!roleSection) return;

  const clonedSection = roleSection.cloneNode(true);
  clonedSection.classList.add("mobile-dashboard-links");
  clonedSection.querySelectorAll("*[id]").forEach(el => el.removeAttribute("id"));

  const mobileLinks = mobilePanel.querySelector(".mobile-links");
  if (mobileLinks) mobileLinks.insertAdjacentElement("afterend", clonedSection);
}

/* ------------------ AVATAR SETUP ------------------ */
function initUserAvatar() {
  const avatars = document.querySelectorAll('.navbar__avatar');
  const user = window.loggedInUser;
  const basePath = getBasePath();

  avatars.forEach(avatar => {
    const img = avatar.querySelector('.avatar-img');
    const dropdown = avatar.querySelector('.avatar-dropdown');

    // Set correct avatar image
    if (img) {
      img.src = user?.avatar_url || basePath + 'shared/assets/user-profile.jpg';
    }

    dropdown.innerHTML = '';

    if (user && user.role !== 'admin') {
      const editLink = document.createElement('a');
      editLink.href = basePath + "pages/artist-profile/profile-view.php";
      editLink.textContent = 'Edit Profile';
      dropdown.appendChild(editLink);
    }

    const logoutLink = document.createElement('a');
    logoutLink.href = '#';
    logoutLink.classList.add('logout-link');
    logoutLink.textContent = 'Logout';
    dropdown.appendChild(logoutLink);
  });

  initLogout();
}

/* ------------------ FIX NAVBAR PATHS ------------------ */
function fixNavbarPaths() {
  const basePath = getBasePath();
  document.querySelectorAll('.navbar a[href^="/cycle3/"]').forEach(link => {
    link.href = basePath + link.getAttribute('href').replace('/cycle3/', '');
  });
}

/* ------------------ INIT NAVBAR ------------------ */
export function initNavbar() {
  if (!window.loggedInUser) {
    // Wait until loadComponents() defines it
    setTimeout(initNavbar, 50);
    return;
  }

  fixNavbarPaths();
  toggleNavbarActions();
  setDashboardButtonBehavior();
  initNavbarMobile();
  initAvatarDropdowns();
  injectSidebarLinksIntoMobilePanel();
  initUserAvatar();

  // Submit artwork button
  const submitBtns = document.querySelectorAll("#submit-artwork-btn");

  submitBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      const user = window.loggedInUser;
      const basePath = getBasePath();

      // --- Not logged in ---
      if (!user || !user.user_id) {
        console.log("No logged-in user detected — redirecting to login...");
        window.location.href = basePath + "pages/login/login.php";
        return;
      }

      // --- Logged in: Artist or General User ---
      if (user.role === "artist" || user.role === "user") {
        console.log("User is allowed to submit artwork — redirecting...");
        window.location.href = basePath + "pages/submit-artwork/submit-artwork.php";
        return;
      }

      // --- Logged in: Admin (blocked) ---
      console.log("Admins cannot submit artworks.");
      alert("Only artists can submit artworks.");
    });
  });

}

/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 1
Improvement of existing js
#-# END COMMENT BLOCK #-# */