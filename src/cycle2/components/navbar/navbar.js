// navbar.js

(function redirectAdminDashboard() {
  const user = JSON.parse(localStorage.getItem("loggedInUser")) || JSON.parse(sessionStorage.getItem("loggedInUser"));

  // Allow ALL admin pages (anything inside /pages/admin-*)
  if (
    user &&
    user.role === "admin" &&
    !window.location.pathname.includes("/pages/admin-")
  ) {
    window.location.href = "/src/cycle2/pages/admin-dashboard/admin-dashboard.html";
  }
})();

function toggleNavbarActions() {
  const user = JSON.parse(localStorage.getItem("loggedInUser")) || JSON.parse(sessionStorage.getItem("loggedInUser"));

  const loggedOutEls = document.querySelectorAll('.navbar__actions-logged-out, .mobile-actions-logged-out');
  const loggedInEls = document.querySelectorAll('.navbar__actions-logged-in, .mobile-actions-logged-in');
  const navLinks = document.querySelector('.navbar__links');
  const mobileLinks = document.querySelector('.mobile-links');
  const submitBtns = document.querySelectorAll('#submit-artwork-btn');

  if (!user) {
    // Not logged in
    loggedOutEls.forEach(el => (el.style.display = 'flex'));
    loggedInEls.forEach(el => (el.style.display = 'none'));
    if (navLinks) navLinks.style.display = '';
    if (mobileLinks) mobileLinks.style.display = '';
    submitBtns.forEach(btn => btn.style.display = '');
  } else if (user.role === 'admin') {
    // Admin: hide all links/buttons except avatar
    loggedOutEls.forEach(el => (el.style.display = 'none'));
    loggedInEls.forEach(el => (el.style.display = 'none'));
    if (navLinks) navLinks.style.display = 'none';
    if (mobileLinks) mobileLinks.style.display = 'none';
    submitBtns.forEach(btn => btn.style.display = 'none');
    // Avatar should always be visible
    const avatars = document.querySelectorAll('.navbar__avatar');
    avatars.forEach(av => (av.style.display = 'flex'));
  } else {
    // Artist: normal navbar
    loggedOutEls.forEach(el => (el.style.display = 'none'));
    loggedInEls.forEach(el => (el.style.display = 'flex'));
    if (navLinks) navLinks.style.display = '';
    if (mobileLinks) mobileLinks.style.display = '';
    submitBtns.forEach(btn => btn.style.display = '');
    const avatars = document.querySelectorAll('.navbar__avatar');
    avatars.forEach(av => (av.style.display = 'flex'));
  }
}


export function setDashboardButtonBehavior() {
  const desktopBtn = document.getElementById("dashboardToggle");
  const mobileBtn = document.getElementById("dashboardToggleMobile");
  if (!desktopBtn || !mobileBtn) return;

  const user = JSON.parse(localStorage.getItem("loggedInUser"));

  // ✅ Use dashboard-page class instead of pathname
  const isDashboardPage = document.body.classList.contains("dashboard-page");

  const setText = (btn) => {
    if (!user) {
      btn.textContent = "Go to Dashboard";
    } else {
      btn.textContent = isDashboardPage ? "Exit Dashboard" : "Go to Dashboard";
    }
  };

  setText(desktopBtn);
  setText(mobileBtn);

  const handleClick = () => {
    const user = JSON.parse(localStorage.getItem("loggedInUser"));
    if (!user) {
      window.location.href = "/src/cycle2/pages/login/login.html";
      return;
    }

    if (isDashboardPage) {
      // ✅ Exiting dashboard → always go back to index
      window.location.href = "/src/cycle2/index.html";
    } else {
      // ✅ Going to dashboard → depends on role
      if (user.role === "artist") {
        window.location.href = "/src/cycle2/pages/manage-submissions/manage-submissions.html";
      } else if (user.role === "admin") {
        window.location.href = "/src/cycle2/pages/admin-dashboard/admin-dashboard.html";
      }
    }
  };

  desktopBtn.addEventListener("click", handleClick);
  mobileBtn.addEventListener("click", handleClick);
}

function initNavbarMobile() {
  document.querySelectorAll('.navbar').forEach(navbar => {
    const hamburger = navbar.querySelector('.navbar__hamburger');
    const mobilePanel = navbar.querySelector('.navbar__mobile-panel');
    
    if (hamburger && mobilePanel) {
      // Toggle mobile panel
      hamburger.addEventListener('click', () => mobilePanel.classList.toggle('show'));
    }

    // Close mobile panel when clicking a link
    const mobileLinks = mobilePanel.querySelectorAll('.mobile-links a, .mobile-dashboard-links a');
    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobilePanel.classList.remove('show');
      });
    });
  });
}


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

function initLogout() {
  const logoutLinks = document.querySelectorAll('.logout-link');
  logoutLinks.forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      localStorage.removeItem("loggedInUser");
      sessionStorage.removeItem("loggedInUser");

      toggleNavbarActions();
      setDashboardButtonBehavior();
      window.location.href = "/src/cycle2/index.html";
    });
  });
}

function injectSidebarLinksIntoMobilePanel() {
  const sidebarNav = document.querySelector(".sidebar__nav");
  const mobilePanel = document.querySelector(".navbar__mobile-panel");

  if (!sidebarNav || !mobilePanel) return;

  // Get logged-in user
  const user = JSON.parse(localStorage.getItem("loggedInUser")) || JSON.parse(sessionStorage.getItem("loggedInUser"));
  if (!user) return;

  // Clone only the section for this user’s role
  const roleSection = sidebarNav.querySelector(`[data-role="${user.role}"]`);
  if (!roleSection) return;

  const clonedSection = roleSection.cloneNode(true);
  clonedSection.classList.add("mobile-dashboard-links");

  // Remove IDs to avoid duplicates
  clonedSection.querySelectorAll("*[id]").forEach(el => el.removeAttribute("id"));

  // Append after main mobile links
  const mobileLinks = mobilePanel.querySelector(".mobile-links");
  if (mobileLinks) {
    mobileLinks.insertAdjacentElement("afterend", clonedSection);
  }
}

function initUserAvatar() {
  const avatars = document.querySelectorAll('.navbar__avatar');
  const user = JSON.parse(localStorage.getItem("loggedInUser")) || JSON.parse(sessionStorage.getItem("loggedInUser"));

  avatars.forEach(avatar => {
    const img = avatar.querySelector('.avatar-img');
    const dropdown = avatar.querySelector('.avatar-dropdown');

    // Set avatar image
    if (user && user.avatar) img.src = user.avatar;

    // Clear existing links
    dropdown.innerHTML = '';

    // Add "Edit Profile" only if not admin
    if (user && user.role !== 'admin') {
      const editLink = document.createElement('a');
      editLink.href = "/src/cycle2/pages/artist-profile/profile-view.html";
      editLink.textContent = 'Edit Profile';
      dropdown.appendChild(editLink);
    }

    // Always add Logout
    const logoutLink = document.createElement('a');
    logoutLink.href = '#';
    logoutLink.classList.add('logout-link');
    logoutLink.textContent = 'Logout';
    dropdown.appendChild(logoutLink);

    // Toggle dropdown
    avatar.addEventListener('click', e => {
      e.stopPropagation();
      dropdown.classList.toggle('show');
    });
  });

  // Close dropdown when clicking outside
  document.addEventListener('click', e => {
    document.querySelectorAll('.avatar-dropdown').forEach(dd => {
      if (!dd.parentElement.contains(e.target)) dd.classList.remove('show');
    });
  });

  // Attach logout functionality
  document.querySelectorAll('.logout-link').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      localStorage.removeItem("loggedInUser");
      sessionStorage.removeItem("loggedInUser");
      location.href = "/src/cycle2/index.html";
    });
  });
}

// Run it after navbar is loaded
initUserAvatar();



// Master init
export function initNavbar() {
  toggleNavbarActions();
  setDashboardButtonBehavior();
  initNavbarMobile();
  initAvatarDropdowns();
  injectSidebarLinksIntoMobilePanel();
  initUserAvatar()
  initLogout();

    // ✅ Submit Artwork button
  const submitBtn = document.getElementById("submit-artwork-btn");
  if (submitBtn) {
    submitBtn.addEventListener("click", () => {
      const user = JSON.parse(localStorage.getItem("loggedInUser"));

      if (!user) {
        // Not logged in → send to login
        window.location.href = "/src/cycle2/pages/login/login.html";
        return;
      }

      if (user.role === "artist") {
        // Artist → go to submit page
        window.location.href = "/src/cycle2/pages/submit-artwork/submit-artwork.html";
      } else {
        // Admin or other → block
        alert("Only artists can submit artworks.");
      }
    });
  }
}

/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 1
Provided dynamic interaction samples
#-# END COMMENT BLOCK #-# */