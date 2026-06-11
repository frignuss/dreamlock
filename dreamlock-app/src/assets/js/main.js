/**
* Template Name: Day
* Template URL: https://bootstrapmade.com/day-multipurpose-html-template-for-free/
* Updated: Aug 07 2024 with Bootstrap v5.3.3
* Author: BootstrapMade.com
* License: https://bootstrapmade.com/license/
*/

(function() {
  "use strict";

  /**
   * Apply .scrolled class to the body as the page is scrolled down
   */
  function toggleScrolled() {
    const selectBody = document.querySelector('body');
    const selectHeader = document.querySelector('#header');
    if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
    window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
  }

  document.addEventListener('scroll', toggleScrolled);
  window.addEventListener('load', toggleScrolled);

  /**
   * Mobile nav toggle
   */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

  function mobileNavToogle() {
    document.querySelector('body').classList.toggle('mobile-nav-active');
    mobileNavToggleBtn.classList.toggle('bi-list');
    mobileNavToggleBtn.classList.toggle('bi-x');
  }
  mobileNavToggleBtn.addEventListener('click', mobileNavToogle);

  /**
   * Hide mobile nav on same-page/hash links
   */
  document.querySelectorAll('#navmenu a').forEach(navmenu => {
    navmenu.addEventListener('click', () => {
      if (document.querySelector('.mobile-nav-active')) {
        mobileNavToogle();
      }
    });

  });

  /**
   * Toggle mobile nav dropdowns
   */
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
    navmenu.addEventListener('click', function(e) {
      e.preventDefault();
      this.parentNode.classList.toggle('active');
      this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
      e.stopImmediatePropagation();
    });
  });

  /**
   * Preloader
   */
  const preloader = document.querySelector('#preloader');
  if (preloader) {
    window.addEventListener('load', () => {
      preloader.remove();
    });
  }

  /**
   * Scroll top button
   */
  let scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (scrollTop) {
      window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
    }
  }
  scrollTop.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  window.addEventListener('load', toggleScrollTop);
  document.addEventListener('scroll', toggleScrollTop);

  /**
   * Animation on scroll function and init
   */
  function aosInit() {
    AOS.init({
      duration: 600,
      easing: 'ease-in-out',
      once: true,
      mirror: false
    });
  }
  window.addEventListener('load', aosInit);

  /**
   * Init swiper sliders
   */
  function initSwiper() {
    document.querySelectorAll(".init-swiper").forEach(function(swiperElement) {
      let config = JSON.parse(
        swiperElement.querySelector(".swiper-config").innerHTML.trim()
      );

      if (swiperElement.classList.contains("swiper-tab")) {
        initSwiperWithCustomPagination(swiperElement, config);
      } else {
        new Swiper(swiperElement, config);
      }
    });
  }

  window.addEventListener("load", initSwiper);

  /**
   * Initiate glightbox
   */
  const glightbox = GLightbox({
    selector: '.glightbox'
  });

  /**
   * Init isotope layout and filters
   */
  document.querySelectorAll('.isotope-layout').forEach(function(isotopeItem) {
    let layout = isotopeItem.getAttribute('data-layout') ?? 'masonry';
    let filter = isotopeItem.getAttribute('data-default-filter') ?? '*';
    let sort = isotopeItem.getAttribute('data-sort') ?? 'original-order';

    let initIsotope;
    imagesLoaded(isotopeItem.querySelector('.isotope-container'), function() {
      initIsotope = new Isotope(isotopeItem.querySelector('.isotope-container'), {
        itemSelector: '.isotope-item',
        layoutMode: layout,
        filter: filter,
        sortBy: sort
      });
    });

    isotopeItem.querySelectorAll('.isotope-filters li').forEach(function(filters) {
      filters.addEventListener('click', function() {
        isotopeItem.querySelector('.isotope-filters .filter-active').classList.remove('filter-active');
        this.classList.add('filter-active');
        initIsotope.arrange({
          filter: this.getAttribute('data-filter')
        });
        if (typeof aosInit === 'function') {
          aosInit();
        }
      }, false);
    });

  });

  /**
   * Correct scrolling position upon page load for URLs containing hash links.
   */
  window.addEventListener('load', function(e) {
    if (window.location.hash) {
      if (document.querySelector(window.location.hash)) {
        setTimeout(() => {
          let section = document.querySelector(window.location.hash);
          let scrollMarginTop = getComputedStyle(section).scrollMarginTop;
          window.scrollTo({
            top: section.offsetTop - parseInt(scrollMarginTop),
            behavior: 'smooth'
          });
        }, 100);
      }
    }
  });

  /**
   * Navmenu Scrollspy
   */
  let navmenulinks = document.querySelectorAll('.navmenu a');

  function navmenuScrollspy() {
    navmenulinks.forEach(navmenulink => {
      if (!navmenulink.hash) return;
      let section = document.querySelector(navmenulink.hash);
      if (!section) return;
      let position = window.scrollY + 200;
      if (position >= section.offsetTop && position <= (section.offsetTop + section.offsetHeight)) {
        document.querySelectorAll('.navmenu a.active').forEach(link => link.classList.remove('active'));
        navmenulink.classList.add('active');
      } else {
        navmenulink.classList.remove('active');
      }
    })
  }
  window.addEventListener('load', navmenuScrollspy);
  document.addEventListener('scroll', navmenuScrollspy);

  /**
   * Notification Management for DreamLock PWA
   */
  class NotificationManager {
    constructor() {
      this.isSupported = 'Notification' in window && 'serviceWorker' in navigator;
      this.permission = Notification.permission;
      this.init();
    }

    init() {
      if (!this.isSupported) {
        console.log('Notifications not supported');
        return;
      }

      // Check if user has already granted permission
      if (this.permission === 'granted') {
        this.scheduleDailyNotification();
      } else if (this.permission === 'default') {
        // Otomatik olarak izin iste (2 saniye sonra)
        setTimeout(() => {
          this.requestPermission();
        }, 2000);
      }
    }

    async requestPermission() {
      if (!this.isSupported) {
        throw new Error('Notifications not supported');
      }

      try {
        const permission = await Notification.requestPermission();
        this.permission = permission;
        
        if (permission === 'granted') {
          this.scheduleDailyNotification();
          this.showNotificationSuccess();
          return true;
        } else {
          this.showNotificationDenied();
          return false;
        }
      } catch (error) {
        console.error('Error requesting notification permission:', error);
        return false;
      }
    }

    scheduleDailyNotification() {
      if (!this.isSupported || this.permission !== 'granted') {
        return;
      }

      // Send message to service worker to schedule daily notification
      if ('serviceWorker' in navigator) {
        navigator.serviceWorker.ready.then(registration => {
          registration.active.postMessage({
            type: 'SCHEDULE_DAILY_NOTIFICATION'
          });
        });
      }
    }


    showNotificationSuccess() {
      const successMsg = document.createElement('div');
      successMsg.innerHTML = `
        <div style="position: fixed; top: 20px; right: 20px; background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%); 
                    color: #000; padding: 15px 25px; border-radius: 10px; z-index: 10002; 
                    box-shadow: 0 5px 20px rgba(57, 255, 20, 0.3); font-weight: 600;">
          <i class="fas fa-check-circle"></i> Notifications enabled! You'll get daily dream reminders at 9 AM.
        </div>
      `;
      document.body.appendChild(successMsg);
      
      setTimeout(() => {
        if (successMsg.parentNode) {
          successMsg.remove();
        }
      }, 4000);
    }

    showNotificationDenied() {
      const deniedMsg = document.createElement('div');
      deniedMsg.innerHTML = `
        <div style="position: fixed; top: 20px; right: 20px; background: rgba(255, 0, 0, 0.9); 
                    color: #fff; padding: 15px 25px; border-radius: 10px; z-index: 10002; 
                    box-shadow: 0 5px 20px rgba(255, 0, 0, 0.3); font-weight: 600;">
          <i class="fas fa-times-circle"></i> Notifications blocked. You can enable them in your browser settings.
        </div>
      `;
      document.body.appendChild(deniedMsg);
      
      setTimeout(() => {
        if (deniedMsg.parentNode) {
          deniedMsg.remove();
        }
      }, 4000);
    }

    // Test notification (for development)
    testNotification() {
      if (this.permission === 'granted') {
        const options = {
          body: 'This is a test notification from DreamLock!',
          icon: '/icon/icon-192x192.png',
          badge: '/icon/icon-72x72.png',
          vibrate: [200, 100, 200],
          tag: 'test-notification',
          data: {
            url: '/',
            type: 'test'
          }
        };

        new Notification('DreamLock - Test Notification', options);
      }
    }

    // Check notification status
    getStatus() {
      return {
        supported: this.isSupported,
        permission: this.permission,
        scheduled: localStorage.getItem('dreamlock-notification-scheduled') === 'true'
      };
    }
  }

  // Initialize notification manager
  const notificationManager = new NotificationManager();

  // Make it globally available
  window.notificationManager = notificationManager;

  // Add notification settings to user menu (if exists)
  document.addEventListener('DOMContentLoaded', function() {
    // Add notification toggle to any settings menu
    const settingsMenu = document.querySelector('.settings-menu, .user-menu, .profile-menu');
    if (settingsMenu) {
      const notificationToggle = document.createElement('div');
      notificationToggle.className = 'notification-settings';
      notificationToggle.innerHTML = `
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px; border-bottom: 1px solid rgba(57, 255, 20, 0.1);">
          <div>
            <h4 style="margin: 0 0 5px 0; color: #39FF14; font-size: 1rem;">Daily Dream Reminders</h4>
            <p style="margin: 0; color: #aaa; font-size: 0.9rem;">Get reminded at 9 AM to record your dreams</p>
          </div>
          <button onclick="notificationManager.requestPermission()" 
                  style="background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%); color: #000; border: none; 
                         padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.9rem;">
            ${notificationManager.permission === 'granted' ? 'Enabled' : 'Enable'}
          </button>
        </div>
      `;
      settingsMenu.appendChild(notificationToggle);
    }
  });

})();