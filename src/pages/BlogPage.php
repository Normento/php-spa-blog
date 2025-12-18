<?php

use PhpSPA\Component;

use function Component\useState;

$articles = require __DIR__ . '/../data/articles.php';

return (new Component(function() use ($articles) {
   // Créer une copie du tableau pour éviter les problèmes de référence
   $sortedArticles = $articles;
   
   // Trier par date (plus récents en premier)
   usort($sortedArticles, function($a, $b) {
      return strtotime($b['date']) - strtotime($a['date']);
   });

   $articlesPerPage = 9;
   $totalArticles = count($sortedArticles);
   $initialPage = 1; // Page initiale côté serveur
   $displayedArticles = array_slice($sortedArticles, 0, $initialPage * $articlesPerPage);
   $hasMore = count($displayedArticles) < $totalArticles;
   
   // Note: useState est utilisé pour le JavaScript côté client, pas pour les calculs PHP

   $articlesHtml = '';
   foreach ($displayedArticles as $article) {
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
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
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

   $loadMoreBtn = '';
   if ($hasMore) {
      $loadMoreBtn = <<<HTML
               <button 
                  id="load-more-btn"
                  onclick="loadMoreArticles()"
                  class="bg-blue-600 text-white px-8 py-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                  Charger plus d'articles
               </button>
HTML;
   }

   return <<<HTML
      <div class="min-h-screen bg-gray-50">
         <!-- Header -->
         <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
               <h1 class="text-4xl md:text-5xl font-bold mb-4">Blog Tech</h1>
               <p class="text-xl text-blue-100 max-w-2xl">
                  Explorez nos articles sur les dernières technologies de développement web et mobile
               </p>
            </div>
         </div>

         <!-- Articles Grid -->
         <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div id="articles-container" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
               {$articlesHtml}
            </div>

            <!-- Load More Button -->
            <div id="load-more-container" class="text-center mt-12">
               {$loadMoreBtn}
            </div>
         </div>
      </div>

      <script>
         const articlesData = <?php echo json_encode($sortedArticles, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
         const articlesPerPage = {$articlesPerPage};
         let currentPage = {$initialPage};
         const totalArticles = {$totalArticles};

         function loadMoreArticles() {
            currentPage++;
            const startIndex = (currentPage - 1) * articlesPerPage;
            const endIndex = startIndex + articlesPerPage;
            const newArticles = articlesData.slice(startIndex, endIndex);
            
            const container = document.getElementById('articles-container');
            const loadMoreBtn = document.getElementById('load-more-btn');
            const loadMoreContainer = document.getElementById('load-more-container');
            
            if (!loadMoreBtn) return;
            
            // Simuler le chargement
            loadMoreBtn.disabled = true;
            loadMoreBtn.textContent = 'Chargement...';
            
            setTimeout(() => {
               newArticles.forEach(article => {
                  const articleHtml = `
                     <a href="/article/\${article.slug}" class="block group">
                        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 h-full">
                           <div class="h-48 bg-cover bg-center relative" style="background-image: url('\${article.image}')">
                              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                              <div class="absolute bottom-4 left-4">
                                 <span class="inline-block bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    \${article.category}
                                 </span>
                              </div>
                           </div>
                           <div class="p-6">
                              <div class="flex items-center text-xs text-gray-500 mb-3">
                                 <span>\${article.date}</span>
                                 <span class="mx-2">•</span>
                                 <span>\${article.author}</span>
                              </div>
                              <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors line-clamp-2">
                                 \${article.title}
                              </h3>
                              <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                 \${article.excerpt}
                              </p>
                              <div class="flex items-center justify-between text-sm text-gray-500">
                                 <div class="flex items-center space-x-3">
                                    <span class="flex items-center">
                                       <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                       </svg>
                                       \${article.likes}
                                    </span>
                                    <span class="flex items-center">
                                       <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                       </svg>
                                       \${article.comments_count}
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
                     </a>
                  `;
                  container.insertAdjacentHTML('beforeend', articleHtml);
               });
               
               // Vérifier s'il reste des articles
               if (endIndex >= totalArticles) {
                  if (loadMoreContainer) loadMoreContainer.remove();
               } else {
                  loadMoreBtn.disabled = false;
                  loadMoreBtn.textContent = 'Charger plus d\'articles';
               }
            }, 500);
         }

         // Infinite scroll avec intersection observer
         document.addEventListener('DOMContentLoaded', () => {
            const loadMoreBtn = document.getElementById('load-more-btn');
            if (loadMoreBtn) {
               const observer = new IntersectionObserver((entries) => {
                  entries.forEach(entry => {
                     if (entry.isIntersecting && !loadMoreBtn.disabled) {
                        loadMoreArticles();
                     }
                  });
               }, { threshold: 0.1 });
               
               observer.observe(loadMoreBtn);
            }
         });
      </script>
   HTML;
}))
->route('/blog')
->title('Blog - TechBlog');
