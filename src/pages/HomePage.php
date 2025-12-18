<?php

use PhpSPA\Component;

$articles = require __DIR__ . '/../data/articles.php';
// Trier par date (plus récents en premier) et prendre les 6 premiers
usort($articles, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});
$latestArticles = array_slice($articles, 0, 6);

return (new Component(function() use ($latestArticles) {
   $featured = $latestArticles[0];
   $otherArticles = array_slice($latestArticles, 1);

   $articlesHtml = '';
   foreach ($otherArticles as $article) {
      $articlesHtml .= <<<HTML
            <Component.Link to="/article/{$article['slug']}" class="block group">
               <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 h-full">
                  <div class="h-48 bg-cover bg-center relative" style="background-image: url('{$article['image']}')">
                     <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                     <div class="absolute bottom-4 left-4">
                        <span class="inline-block bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                           {$article['category']}
                        </span>
                     </div>
                  </div>
                  <div class="p-6">
                     <div class="flex items-center text-xs text-gray-500 mb-3">
                        <span>{$article['date']}</span>
                        <span class="mx-2">•</span>
                        <span>{$article['author']}</span>
                     </div>
                     <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors line-clamp-2">
                        {$article['title']}
                     </h3>
                     <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        {$article['excerpt']}
                     </p>
                     <div class="flex items-center justify-between text-sm text-gray-500">
                        <div class="flex items-center space-x-3">
                           <span class="flex items-center">
                              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                              </svg>
                              {$article['likes']}
                           </span>
                           <span class="flex items-center">
                              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                              </svg>
                              {$article['comments_count']}
                           </span>
                        </div>
                        <span class="text-blue-600 font-semibold group-hover:translate-x-1 transition-transform inline-flex items-center">
                           Lire
                           <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                           </svg>
                        </span>
                     </div>
                  </div>
               </div>
            </Component.Link>
HTML;
   }

   return <<<HTML
      <!-- Hero Section -->
      <div class="relative bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 text-white overflow-hidden">
         <div class="absolute inset-0 bg-black opacity-10"></div>
         <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="text-center">
               <h1 class="text-5xl md:text-6xl font-bold mb-6">
                  Découvrez les <span class="text-yellow-300">Dernières Technologies</span>
               </h1>
               <p class="text-xl md:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto">
                  Votre source d'inspiration pour le développement web et mobile moderne
               </p>
               <div class="flex flex-col sm:flex-row gap-4 justify-center">
                  <Component.Link to="/blog" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-blue-50 transition-all transform hover:scale-105 shadow-lg">
                     Explorer le Blog
                  </Component.Link>
                  <Component.Link to="/about" class="bg-blue-500 text-white px-8 py-4 rounded-lg font-semibold hover:bg-blue-400 transition-all transform hover:scale-105 border-2 border-white/30">
                     En savoir plus
                  </Component.Link>
               </div>
            </div>
         </div>
         <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-gray-50 to-transparent"></div>
      </div>

      <!-- Featured Article -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10">
         <Component.Link to="/article/{$featured['slug']}" class="block group">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
               <div class="md:flex">
                  <div class="md:w-1/2">
                     <div class="h-64 md:h-full bg-cover bg-center" style="background-image: url('{$featured['image']}')">
                        <div class="h-full bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
                           <span class="inline-block bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                              {$featured['category']}
                           </span>
                        </div>
                     </div>
                  </div>
                  <div class="md:w-1/2 p-8 md:p-12">
                     <div class="flex items-center text-sm text-gray-500 mb-4">
                        <span>{$featured['date']}</span>
                        <span class="mx-2">•</span>
                        <span>{$featured['author']}</span>
                     </div>
                     <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 group-hover:text-blue-600 transition-colors">
                        {$featured['title']}
                     </h2>
                     <p class="text-gray-600 text-lg mb-6 line-clamp-3">
                        {$featured['excerpt']}
                     </p>
                     <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-gray-500">
                           <span class="flex items-center">
                              <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                              </svg>
                              {$featured['likes']}
                           </span>
                           <span class="flex items-center">
                              <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                              </svg>
                              {$featured['views']}
                           </span>
                        </div>
                        <span class="text-blue-600 font-semibold group-hover:translate-x-2 transition-transform inline-flex items-center">
                           Lire la suite
                           <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                           </svg>
                        </span>
                     </div>
                  </div>
               </div>
            </div>
         </Component.Link>
      </div>

      <!-- Latest Articles Grid -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
         <div class="flex items-center justify-between mb-12">
            <div>
               <h2 class="text-4xl font-bold text-gray-900 mb-2">Articles Récents</h2>
               <p class="text-gray-600">Découvrez nos derniers articles sur les technologies modernes</p>
            </div>
            <Component.Link to="/blog" class="hidden md:block text-blue-600 font-semibold hover:text-blue-700 transition-colors">
               Voir tout →
            </Component.Link>
         </div>

         <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            {$articlesHtml}
         </div>

         <div class="text-center mt-12">
            <Component.Link to="/blog" class="inline-block bg-blue-600 text-white px-8 py-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors shadow-lg">
               Voir tous les articles
            </Component.Link>
         </div>
      </div>

      <!-- Categories Section -->
      <div class="bg-gray-100 py-16">
         <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Explorez par Catégorie</h2>
            <div class="grid md:grid-cols-4 gap-6">
               <Component.Link to="/blog?category=Frontend" class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-all transform hover:-translate-y-1">
                  <div class="text-4xl mb-4">🎨</div>
                  <h3 class="text-xl font-bold text-gray-900 mb-2">Frontend</h3>
                  <p class="text-gray-600 text-sm">React, Vue, Angular et plus</p>
               </Component.Link>
               <Component.Link to="/blog?category=Backend" class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-all transform hover:-translate-y-1">
                  <div class="text-4xl mb-4">⚙️</div>
                  <h3 class="text-xl font-bold text-gray-900 mb-2">Backend</h3>
                  <p class="text-gray-600 text-sm">Node.js, Laravel, Python</p>
               </Component.Link>
               <Component.Link to="/blog?category=Mobile" class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-all transform hover:-translate-y-1">
                  <div class="text-4xl mb-4">📱</div>
                  <h3 class="text-xl font-bold text-gray-900 mb-2">Mobile</h3>
                  <p class="text-gray-600 text-sm">React Native, Flutter, Swift</p>
               </Component.Link>
               <Component.Link to="/blog?category=DevOps" class="bg-white rounded-xl p-6 text-center hover:shadow-lg transition-all transform hover:-translate-y-1">
                  <div class="text-4xl mb-4">🚀</div>
                  <h3 class="text-xl font-bold text-gray-900 mb-2">DevOps</h3>
                  <p class="text-gray-600 text-sm">Docker, Kubernetes, CI/CD</p>
               </Component.Link>
            </div>
         </div>
      </div>
   HTML;
}))
->route('/')
->title('TechBlog - Dernières Technologies de Développement');
