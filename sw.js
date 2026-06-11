// DreamLock Service Worker
// Version 1.0.0

const CACHE_NAME = 'dreamlock-v1.0.0';
const STATIC_CACHE = 'dreamlock-static-v1.0.0';
const DYNAMIC_CACHE = 'dreamlock-dynamic-v1.0.0';

// Files to cache for offline functionality
const STATIC_FILES = [
  '/',
  '/index.php',
  '/dream.php',
  '/subconscious.php',
  '/sleep_analysis.php',
  '/sleep_patterns.php',
  '/dream-sharing.php',
  '/contact.php',
  '/faq.php',
  '/login.php',
  '/register.php',
  '/premium.php',
  '/privacy.php',
  '/offline.html',
  '/manifest.json',
  '/assets/css/main.css',
  '/assets/js/main.js',
  '/assets/logo.png',
  '/assets/vendor/bootstrap-icons/bootstrap-icons.css',
  '/assets/vendor/bootstrap-icons/fonts/bootstrap-icons.woff',
  '/assets/vendor/bootstrap-icons/fonts/bootstrap-icons.woff2',
  'https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
];

// API endpoints that should be cached
const API_ENDPOINTS = [
  '/api/dreams',
  '/api/analysis',
  '/api/sleep-patterns'
];

// Install event - cache static files
self.addEventListener('install', event => {
  console.log('Service Worker: Installing...');
  
  event.waitUntil(
    caches.open(STATIC_CACHE)
      .then(cache => {
        console.log('Service Worker: Caching static files');
        return cache.addAll(STATIC_FILES);
      })
      .then(() => {
        console.log('Service Worker: Static files cached successfully');
        return self.skipWaiting();
      })
      .catch(error => {
        console.error('Service Worker: Error caching static files', error);
      })
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
  console.log('Service Worker: Activating...');
  
  event.waitUntil(
    caches.keys()
      .then(cacheNames => {
        return Promise.all(
          cacheNames.map(cacheName => {
            if (cacheName !== STATIC_CACHE && cacheName !== DYNAMIC_CACHE) {
              console.log('Service Worker: Deleting old cache', cacheName);
              return caches.delete(cacheName);
            }
          })
        );
      })
      .then(() => {
        console.log('Service Worker: Activated successfully');
        return self.clients.claim();
      })
  );
});

// Fetch event - serve from cache or network
self.addEventListener('fetch', event => {
  const { request } = event;
  const url = new URL(request.url);
  
  // Skip non-GET requests
  if (request.method !== 'GET') {
    return;
  }
  
  // Skip chrome-extension and other non-http requests
  if (!url.protocol.startsWith('http')) {
    return;
  }
  
  event.respondWith(
    handleRequest(request)
  );
});

async function handleRequest(request) {
  const url = new URL(request.url);
  
  try {
    // Strategy 1: Cache First for static assets
    if (isStaticAsset(request)) {
      return await cacheFirst(request);
    }
    
    // Strategy 2: Network First for API calls
    if (isApiRequest(request)) {
      return await networkFirst(request);
    }
    
    // Strategy 3: Stale While Revalidate for HTML pages
    if (isHtmlRequest(request)) {
      return await staleWhileRevalidate(request);
    }
    
    // Default: Network First
    return await networkFirst(request);
    
  } catch (error) {
    console.error('Service Worker: Error handling request', error);
    
    // Return offline page for navigation requests
    if (request.mode === 'navigate') {
      return await caches.match('/offline.html') || new Response('Offline', { status: 503 });
    }
    
    // Return cached version if available
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }
    
    throw error;
  }
}

// Cache First Strategy
async function cacheFirst(request) {
  const cachedResponse = await caches.match(request);
  if (cachedResponse) {
    return cachedResponse;
  }
  
  const networkResponse = await fetch(request);
  if (networkResponse.ok) {
    const cache = await caches.open(STATIC_CACHE);
    cache.put(request, networkResponse.clone());
  }
  
  return networkResponse;
}

// Network First Strategy
async function networkFirst(request) {
  try {
    const networkResponse = await fetch(request);
    if (networkResponse.ok) {
      const cache = await caches.open(DYNAMIC_CACHE);
      cache.put(request, networkResponse.clone());
    }
    return networkResponse;
  } catch (error) {
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }
    throw error;
  }
}

// Stale While Revalidate Strategy
async function staleWhileRevalidate(request) {
  const cache = await caches.open(DYNAMIC_CACHE);
  const cachedResponse = await cache.match(request);
  
  const fetchPromise = fetch(request).then(networkResponse => {
    if (networkResponse.ok) {
      cache.put(request, networkResponse.clone());
    }
    return networkResponse;
  }).catch(() => cachedResponse);
  
  return cachedResponse || fetchPromise;
}

// Helper functions
function isStaticAsset(request) {
  const url = new URL(request.url);
  return url.pathname.match(/\.(css|js|png|jpg|jpeg|gif|svg|woff|woff2|ttf|eot)$/);
}

function isApiRequest(request) {
  const url = new URL(request.url);
  return url.pathname.startsWith('/api/') || 
         API_ENDPOINTS.some(endpoint => url.pathname.includes(endpoint));
}

function isHtmlRequest(request) {
  return request.headers.get('accept')?.includes('text/html');
}

// Background Sync for offline dream recording
self.addEventListener('sync', event => {
  if (event.tag === 'dream-sync') {
    event.waitUntil(syncDreams());
  }
});

async function syncDreams() {
  try {
    // Get pending dreams from IndexedDB
    const pendingDreams = await getPendingDreams();
    
    for (const dream of pendingDreams) {
      try {
        const response = await fetch('/api/dreams', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(dream)
        });
        
        if (response.ok) {
          // Remove from pending dreams
          await removePendingDream(dream.id);
          console.log('Dream synced successfully:', dream.id);
        }
      } catch (error) {
        console.error('Failed to sync dream:', dream.id, error);
      }
    }
  } catch (error) {
    console.error('Background sync failed:', error);
  }
}

// Push notifications
self.addEventListener('push', event => {
  if (!event.data) return;
  
  const data = event.data.json();
  const options = {
    body: data.body,
    icon: '/icon/icon-192x192.png',
    badge: '/icon/icon-72x72.png',
    vibrate: [100, 50, 100],
    data: data.data || {},
    actions: [
      {
        action: 'open',
        title: 'Open DreamLock',
        icon: '/icon/icon-96x96.png'
      },
      {
        action: 'dismiss',
        title: 'Dismiss',
        icon: '/icon/icon-96x96.png'
      }
    ]
  };
  
  event.waitUntil(
    self.registration.showNotification(data.title, options)
  );
});

// Daily notification at 9 AM
self.addEventListener('message', event => {
  if (event.data && event.data.type === 'SCHEDULE_DAILY_NOTIFICATION') {
    scheduleDailyNotification();
  }
});

// Schedule daily notification at 9 AM
function scheduleDailyNotification() {
  // Clear any existing notifications
  self.registration.getNotifications().then(notifications => {
    notifications.forEach(notification => {
      if (notification.tag === 'daily-dream-reminder') {
        notification.close();
      }
    });
  });

  // Calculate time until next 9 AM
  const now = new Date();
  const next9AM = new Date();
  next9AM.setHours(9, 0, 0, 0);
  
  // If it's already past 9 AM today, schedule for tomorrow
  if (now.getHours() >= 9) {
    next9AM.setDate(next9AM.getDate() + 1);
  }

  const timeUntil9AM = next9AM.getTime() - now.getTime();

  // Schedule the notification
  setTimeout(() => {
    showDailyDreamNotification();
    
    // Schedule the next day's notification
    scheduleDailyNotification();
  }, timeUntil9AM);
}

// Show daily dream notification
function showDailyDreamNotification() {
  const options = {
    body: 'What did you see in your dream today?',
    icon: '/icon/icon-192x192.png',
    badge: '/icon/icon-72x72.png',
    vibrate: [200, 100, 200],
    tag: 'daily-dream-reminder',
    data: {
      url: '/dream.php',
      type: 'daily-reminder'
    },
    actions: [
      {
        action: 'record-dream',
        title: 'Record Dream',
        icon: '/icon/icon-96x96.png'
      },
      {
        action: 'dismiss',
        title: 'Dismiss',
        icon: '/icon/icon-96x96.png'
      }
    ],
    requireInteraction: true,
    silent: false
  };

  self.registration.showNotification('DreamLock - Daily Dream Reminder', options);
}

// Notification click
self.addEventListener('notificationclick', event => {
  event.notification.close();
  
  if (event.action === 'open' || !event.action) {
    event.waitUntil(
      clients.openWindow('/')
    );
  } else if (event.action === 'record-dream') {
    event.waitUntil(
      clients.openWindow('/dream.php')
    );
  } else if (event.action === 'dismiss') {
    // Just close the notification, no action needed
    return;
  }
});

// Message handling
self.addEventListener('message', event => {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
});

// IndexedDB helpers (simplified - you'll need to implement these based on your data structure)
async function getPendingDreams() {
  // Implementation depends on your IndexedDB structure
  return [];
}

async function removePendingDream(dreamId) {
  // Implementation depends on your IndexedDB structure
  console.log('Removing pending dream:', dreamId);
}

// Update available notification
self.addEventListener('message', event => {
  if (event.data && event.data.type === 'UPDATE_AVAILABLE') {
    // Notify the client that an update is available
    self.clients.matchAll().then(clients => {
      clients.forEach(client => {
        client.postMessage({
          type: 'UPDATE_AVAILABLE'
        });
      });
    });
  }
});



