const CACHE_NAME = "gram-seba-v3";

const ASSETS = [
  "/",
  "/index.php",
  "/manifest.json",
  "/offline.html",

  "/assets/img/logo.png",

  "/api/search.php",

  "/pages/doctors.php",
  "/pages/vet.php",
  "/pages/ambulance.php",
  "/pages/blood.php",
  "/pages/pharmacy.php",
  "/pages/diagnostic.php",
  "/pages/hospitals.php",
  "/pages/services.php",
  "/pages/schools.php",
  "/pages/govt.php",
  "/pages/bank.php",
  "/pages/emergency.php"
];

self.addEventListener("install", (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(ASSETS))
  );
  self.skipWaiting();
});

self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(
        keys.map((key) => {
          if(key !== CACHE_NAME) return caches.delete(key);
        })
      )
    )
  );
  self.clients.claim();
});

self.addEventListener("fetch", (event) => {
  event.respondWith(
    caches.match(event.request).then((cached) => {
      return cached || fetch(event.request).catch(() => caches.match("/offline.html"));
    })
  );
});