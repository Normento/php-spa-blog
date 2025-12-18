<?php 

return fn() => <<<HTML
   <!DOCTYPE html>
   <html lang="fr">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="description" content="Blog moderne sur les dernières technologies de développement web et mobile">
      <link rel="stylesheet" href="dist/tailwind.css">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
      <style>
         body { font-family: 'Inter', sans-serif; }
      </style>
   </head>
   <body class="bg-gray-50 antialiased">
      <!-- Navigation -->
      <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 backdrop-blur-sm bg-white/95">
         <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
               <div class="flex items-center">
                  <Component.Link to="/" class="flex items-center space-x-2 group">
                     <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center transform group-hover:scale-105 transition-transform">
                        <span class="text-white font-bold text-sm">B</span>
                     </div>
                     <span class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">TechBlog</span>
                  </Component.Link>
               </div>
               <div class="hidden md:flex items-center space-x-8">
                  <Component.Link to="/" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Accueil</Component.Link>
                  <Component.Link to="/blog" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Blog</Component.Link>
                  <Component.Link to="/about" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">À propos</Component.Link>
                  <Component.Link to="/contact" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Contact</Component.Link>
               </div>
               <!-- Mobile menu button -->
               <div class="md:hidden">
                  <button id="mobile-menu-btn" class="text-gray-700 hover:text-blue-600 p-2">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                     </svg>
                  </button>
               </div>
            </div>
         </div>
         <!-- Mobile menu -->
         <div id="mobile-menu" class="hidden md:hidden border-t border-gray-200 bg-white">
            <div class="px-4 py-4 space-y-3">
               <Component.Link to="/" class="block text-gray-700 hover:text-blue-600 font-medium">Accueil</Component.Link>
               <Component.Link to="/blog" class="block text-gray-700 hover:text-blue-600 font-medium">Blog</Component.Link>
               <Component.Link to="/about" class="block text-gray-700 hover:text-blue-600 font-medium">À propos</Component.Link>
               <Component.Link to="/contact" class="block text-gray-700 hover:text-blue-600 font-medium">Contact</Component.Link>
            </div>
         </div>
      </nav>

      <div id="app"></div>

      <!-- Footer -->
      <footer class="bg-gray-900 text-gray-300 mt-20">
         <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid md:grid-cols-4 gap-8">
               <div>
                  <div class="flex items-center space-x-2 mb-4">
                     <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">B</span>
                     </div>
                     <span class="text-xl font-bold text-white">TechBlog</span>
                  </div>
                  <p class="text-sm text-gray-400">Votre source d'inspiration pour le développement web et mobile moderne.</p>
               </div>
               <div>
                  <h3 class="text-white font-semibold mb-4">Navigation</h3>
                  <ul class="space-y-2 text-sm">
                     <li><Component.Link to="/" class="hover:text-blue-400 transition-colors">Accueil</Component.Link></li>
                     <li><Component.Link to="/blog" class="hover:text-blue-400 transition-colors">Blog</Component.Link></li>
                     <li><Component.Link to="/about" class="hover:text-blue-400 transition-colors">À propos</Component.Link></li>
                     <li><Component.Link to="/contact" class="hover:text-blue-400 transition-colors">Contact</Component.Link></li>
                  </ul>
               </div>
               <div>
                  <h3 class="text-white font-semibold mb-4">Catégories</h3>
                  <ul class="space-y-2 text-sm">
                     <li><a href="/blog?category=Frontend" class="hover:text-blue-400 transition-colors">Frontend</a></li>
                     <li><a href="/blog?category=Backend" class="hover:text-blue-400 transition-colors">Backend</a></li>
                     <li><a href="/blog?category=Mobile" class="hover:text-blue-400 transition-colors">Mobile</a></li>
                     <li><a href="/blog?category=DevOps" class="hover:text-blue-400 transition-colors">DevOps</a></li>
                  </ul>
               </div>
               <div>
                  <h3 class="text-white font-semibold mb-4">Suivez-nous</h3>
                  <div class="flex space-x-4">
                     <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                     </a>
                     <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                     </a>
                     <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                     </a>
                  </div>
               </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
               <p>&copy; 2024 TechBlog. Tous droits réservés.</p>
            </div>
         </div>
      </footer>

      <script>
         // Mobile menu toggle
         document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
               btn.addEventListener('click', function() {
                  menu.classList.toggle('hidden');
               });
            }
         });
      </script>
   </body>
   </html>
HTML;
