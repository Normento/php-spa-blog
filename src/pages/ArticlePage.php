<?php

use PhpSPA\Component;

use function Component\useState;

$articles = require __DIR__ . '/../data/articles.php';
$comments = require __DIR__ . '/../data/comments.php';

return (new Component(function(array $path = []) use ($articles, $comments) {
   // Récupérer le slug depuis les paramètres de route
   $slug = $path['slug'] ?? null;
   
   // Si pas de slug valide, utiliser le premier article
   if (empty($slug)) {
      $slug = $articles[0]['slug'] ?? null;
   }
   
   $article = null;
   
   foreach ($articles as $art) {
      if ($art['slug'] === $slug) {
         $article = $art;
         break;
      }
   }
   
   if (!$article) {
      return <<<HTML
         <div class="min-h-screen bg-gray-50 flex items-center justify-center">
            <div class="text-center">
               <h1 class="text-4xl font-bold text-gray-900 mb-4">Article non trouvé</h1>
               <Component.Link to="/blog" class="text-blue-600 hover:text-blue-700">
                  Retour au blog
               </Component.Link>
            </div>
         </div>
      HTML;
   }

   $articleComments = $comments[$article['id']] ?? [];
   
   // Valeurs initiales pour le template
   $initialLikes = $article['likes'];
   $initialIsLiked = false;
   
   // useState pour le JavaScript côté client
   $likesState = useState('likes_' . $article['id'], $initialLikes);
   $isLikedState = useState('isLiked_' . $article['id'], $initialIsLiked);
   
   // Classes CSS basées sur l'état initial
   $likeBtnClass = $initialIsLiked ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200';
   $likeBtnFill = $initialIsLiked ? 'currentColor' : 'none';

   $commentsHtml = '';
   if (empty($articleComments)) {
      $commentsHtml = '<p class="text-gray-500 text-center py-8">Aucun commentaire pour le moment. Soyez le premier à commenter !</p>';
   } else {
      foreach ($articleComments as $comment) {
         $repliesHtml = '';
         if (!empty($comment['replies'])) {
            foreach ($comment['replies'] as $reply) {
               $repliesHtml .= <<<HTML
                  <div class="ml-8 mt-4 pl-4 border-l-2 border-gray-200">
                     <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                           <span class="text-blue-600 font-semibold text-sm">{$reply['author'][0]}</span>
                        </div>
                        <div class="flex-1">
                           <div class="flex items-center space-x-2 mb-1">
                              <span class="font-semibold text-gray-900">{$reply['author']}</span>
                              <span class="text-xs text-gray-500">{$reply['date']}</span>
                           </div>
                           <p class="text-gray-700">{$reply['content']}</p>
                           <button onclick="likeComment({$reply['id']})" class="mt-2 text-sm text-gray-500 hover:text-blue-600 flex items-center space-x-1">
                              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                              </svg>
                              <span>{$reply['likes']}</span>
                           </button>
                        </div>
                     </div>
                  </div>
HTML;
            }
         }

         $commentsHtml .= <<<HTML
            <div class="bg-white rounded-lg p-6 mb-4 shadow-sm">
               <div class="flex items-start space-x-3">
                  <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                     <span class="text-blue-600 font-semibold">{$comment['author'][0]}</span>
                  </div>
                  <div class="flex-1">
                     <div class="flex items-center space-x-2 mb-2">
                        <span class="font-semibold text-gray-900">{$comment['author']}</span>
                        <span class="text-xs text-gray-500">{$comment['date']}</span>
                     </div>
                     <p class="text-gray-700 mb-3">{$comment['content']}</p>
                     <div class="flex items-center space-x-4">
                        <button onclick="likeComment({$comment['id']})" class="text-sm text-gray-500 hover:text-blue-600 flex items-center space-x-1">
                           <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                           </svg>
                           <span>{$comment['likes']}</span>
                        </button>
                        <button onclick="showReplyForm({$comment['id']})" class="text-sm text-gray-500 hover:text-blue-600">
                           Répondre
                        </button>
                     </div>
                     {$repliesHtml}
                  </div>
               </div>
            </div>
HTML;
      }
   }

   $tagsHtml = '';
   foreach ($article['tags'] as $tag) {
      $tagsHtml .= <<<HTML
         <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm mr-2 mb-2">
            #{$tag}
         </span>
HTML;
   }

   return <<<HTML
      <div class="min-h-screen bg-gray-50">
         <!-- Article Header -->
         <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
               <Component.Link to="/blog" class="inline-flex items-center text-blue-100 hover:text-white mb-6 transition-colors">
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                  </svg>
                  Retour au blog
               </Component.Link>
               <div class="flex items-center text-sm text-blue-100 mb-4">
                  <span>{$article['date']}</span>
                  <span class="mx-2">•</span>
                  <span>{$article['author']}</span>
                  <span class="mx-2">•</span>
                  <span>{$article['category']}</span>
               </div>
               <h1 class="text-4xl md:text-5xl font-bold mb-4">{$article['title']}</h1>
               <p class="text-xl text-blue-100">{$article['excerpt']}</p>
            </div>
         </div>

         <!-- Article Content -->
         <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
               <div class="h-96 bg-cover bg-center" style="background-image: url('{$article['image']}')"></div>
               <div class="p-8 md:p-12">
                  <div class="prose prose-lg max-w-none mb-8">
                     <p class="text-gray-700 leading-relaxed text-lg">
                        {$article['content']}
                     </p>
                  </div>

                  <!-- Tags -->
                  <div class="border-t border-gray-200 pt-6 mb-6">
                     <h3 class="text-sm font-semibold text-gray-900 mb-3">Tags</h3>
                     <div class="flex flex-wrap">
                        {$tagsHtml}
                     </div>
                  </div>

                  <!-- Actions -->
                  <div class="border-t border-gray-200 pt-6">
                     <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="flex items-center space-x-6">
                           <button 
                              id="like-btn"
                              onclick="toggleLike()"
                              class="flex items-center space-x-2 px-4 py-2 rounded-lg transition-colors {$likeBtnClass}">
                              <svg class="w-5 h-5" fill="{$likeBtnFill}" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                              </svg>
                              <span id="likes-count">{$initialLikes}</span>
                           </button>
                           
                           <div class="flex items-center space-x-2">
                              <button onclick="shareArticle('facebook')" class="p-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Partager sur Facebook">
                                 <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                 </svg>
                              </button>
                              <button onclick="shareArticle('twitter')" class="p-2 text-gray-600 hover:text-blue-400 hover:bg-blue-50 rounded-lg transition-colors" title="Partager sur Twitter">
                                 <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                 </svg>
                              </button>
                              <button onclick="shareArticle('linkedin')" class="p-2 text-gray-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors" title="Partager sur LinkedIn">
                                 <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                 </svg>
                              </button>
                              <button onclick="copyLink()" class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors" title="Copier le lien">
                                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                 </svg>
                              </button>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Comments Section -->
            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
               <h2 class="text-3xl font-bold text-gray-900 mb-8">Commentaires ({$article['comments_count']})</h2>
               
               <!-- Comment Form -->
               <div class="mb-8 pb-8 border-b border-gray-200">
                  <h3 class="text-lg font-semibold text-gray-900 mb-4">Laisser un commentaire</h3>
                  <form id="comment-form" onsubmit="submitComment(event)" class="space-y-4">
                     <div>
                        <input 
                           type="text" 
                           id="comment-author" 
                           placeholder="Votre nom" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                     </div>
                     <div>
                        <textarea 
                           id="comment-content" 
                           rows="4" 
                           placeholder="Votre commentaire..." 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                     </div>
                     <button 
                        type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                        Publier le commentaire
                     </button>
                  </form>
               </div>

               <!-- Comments List -->
               <div id="comments-list">
                  {$commentsHtml}
               </div>
            </div>
         </article>
      </div>

      <script>
         function toggleLike() {
            const btn = document.getElementById('like-btn');
            const countEl = document.getElementById('likes-count');
            let count = parseInt(countEl.textContent);
            const isLiked = btn.classList.contains('bg-red-50');
            
            if (isLiked) {
               count--;
               btn.classList.remove('bg-red-50', 'text-red-600');
               btn.classList.add('bg-gray-100', 'text-gray-700');
               btn.querySelector('svg').setAttribute('fill', 'none');
            } else {
               count++;
               btn.classList.remove('bg-gray-100', 'text-gray-700');
               btn.classList.add('bg-red-50', 'text-red-600');
               btn.querySelector('svg').setAttribute('fill', 'currentColor');
            }
            
            countEl.textContent = count;
         }

         function shareArticle(platform) {
            const url = window.location.href;
            const title = '{$article['title']}';
            const text = '{$article['excerpt']}';
            
            let shareUrl = '';
            switch(platform) {
               case 'facebook':
                  shareUrl = `https://www.facebook.com/sharer/sharer.php?u=\${encodeURIComponent(url)}`;
                  break;
               case 'twitter':
                  shareUrl = `https://twitter.com/intent/tweet?url=\${encodeURIComponent(url)}&text=\${encodeURIComponent(title)}`;
                  break;
               case 'linkedin':
                  shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=\${encodeURIComponent(url)}`;
                  break;
            }
            
            if (shareUrl) {
               window.open(shareUrl, '_blank', 'width=600,height=400');
            }
         }

         function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
               alert('Lien copié dans le presse-papiers !');
            });
         }

         function likeComment(commentId) {
            console.log('Like comment', commentId);
            // Implémentation à venir avec API
         }

         function showReplyForm(commentId) {
            console.log('Show reply form for', commentId);
            // Implémentation à venir
         }

         function submitComment(e) {
            e.preventDefault();
            const author = document.getElementById('comment-author').value;
            const content = document.getElementById('comment-content').value;
            
            // Simuler l'ajout du commentaire
            const commentsList = document.getElementById('comments-list');
            const newComment = `
               <div class="bg-white rounded-lg p-6 mb-4 shadow-sm">
                  <div class="flex items-start space-x-3">
                     <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-600 font-semibold">\${author[0]}</span>
                     </div>
                     <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                           <span class="font-semibold text-gray-900">\${author}</span>
                           <span class="text-xs text-gray-500">Aujourd'hui</span>
                        </div>
                        <p class="text-gray-700 mb-3">\${content}</p>
                        <div class="flex items-center space-x-4">
                           <button onclick="likeComment(0)" class="text-sm text-gray-500 hover:text-blue-600 flex items-center space-x-1">
                              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                              </svg>
                              <span>0</span>
                           </button>
                           <button onclick="showReplyForm(0)" class="text-sm text-gray-500 hover:text-blue-600">
                              Répondre
                           </button>
                        </div>
                     </div>
                  </div>
               </div>
            `;
            
            commentsList.insertAdjacentHTML('afterbegin', newComment);
            document.getElementById('comment-form').reset();
            alert('Commentaire publié ! (simulation)');
         }
      </script>
   HTML;
}))
->route('/article/{slug}')
->title('Article - TechBlog');

