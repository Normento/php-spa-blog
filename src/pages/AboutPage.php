<?php

use PhpSPA\Component;

return (new Component(fn() => <<<HTML
   <div class="min-h-screen bg-gray-50">
      <!-- Header -->
      <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-16">
         <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">À propos de TechBlog</h1>
            <p class="text-xl text-blue-100 max-w-2xl">
               Votre source d'inspiration pour le développement web et mobile moderne
            </p>
         </div>
      </div>

      <!-- Main Content -->
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
         <!-- Mission -->
         <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Notre Mission</h2>
            <p class="text-gray-700 text-lg leading-relaxed mb-4">
               TechBlog est né de la passion pour les technologies modernes de développement. 
               Notre mission est de partager les dernières tendances, tutoriels et bonnes pratiques 
               dans le domaine du développement web et mobile.
            </p>
            <p class="text-gray-700 text-lg leading-relaxed">
               Nous croyons que le partage de connaissances est essentiel pour faire progresser 
               la communauté des développeurs. C'est pourquoi nous nous efforçons de créer du 
               contenu de qualité, accessible et à jour.
            </p>
         </div>

         <!-- Values -->
         <div class="grid md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white rounded-xl shadow-md p-6 text-center">
               <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                  </svg>
               </div>
               <h3 class="text-xl font-bold text-gray-900 mb-2">Innovation</h3>
               <p class="text-gray-600">
                  Nous explorons constamment les nouvelles technologies et tendances du secteur.
               </p>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 text-center">
               <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                  </svg>
               </div>
               <h3 class="text-xl font-bold text-gray-900 mb-2">Communauté</h3>
               <p class="text-gray-600">
                  Nous construisons une communauté forte de développeurs passionnés et bienveillants.
               </p>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 text-center">
               <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                  </svg>
               </div>
               <h3 class="text-xl font-bold text-gray-900 mb-2">Qualité</h3>
               <p class="text-gray-600">
                  Nous nous engageons à fournir du contenu de haute qualité et vérifié.
               </p>
            </div>
         </div>

         <!-- Team -->
         <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Notre Équipe</h2>
            <div class="grid md:grid-cols-2 gap-8">
               <div class="flex items-start space-x-4">
                  <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center flex-shrink-0">
                     <span class="text-white font-bold text-xl">JD</span>
                  </div>
                  <div>
                     <h3 class="text-xl font-bold text-gray-900 mb-1">Jean Dupont</h3>
                     <p class="text-blue-600 mb-2">Rédacteur en Chef</p>
                     <p class="text-gray-600">
                        Passionné de développement frontend avec plus de 10 ans d'expérience. 
                        Expert en React, Vue.js et technologies modernes.
                     </p>
                  </div>
               </div>

               <div class="flex items-start space-x-4">
                  <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-teal-600 rounded-full flex items-center justify-center flex-shrink-0">
                     <span class="text-white font-bold text-xl">MM</span>
                  </div>
                  <div>
                     <h3 class="text-xl font-bold text-gray-900 mb-1">Marie Martin</h3>
                     <p class="text-blue-600 mb-2">Développeuse Full-Stack</p>
                     <p class="text-gray-600">
                        Spécialisée dans les architectures modernes et les meilleures pratiques. 
                        Auteure de nombreux articles techniques.
                     </p>
                  </div>
               </div>
            </div>
         </div>

         <!-- Stats -->
         <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-lg p-8 md:p-12 text-white">
            <h2 class="text-3xl font-bold mb-8 text-center">TechBlog en Chiffres</h2>
            <div class="grid md:grid-cols-4 gap-8 text-center">
               <div>
                  <div class="text-4xl font-bold mb-2">30+</div>
                  <div class="text-blue-100">Articles publiés</div>
               </div>
               <div>
                  <div class="text-4xl font-bold mb-2">5000+</div>
                  <div class="text-blue-100">Lecteurs mensuels</div>
               </div>
               <div>
                  <div class="text-4xl font-bold mb-2">15+</div>
                  <div class="text-blue-100">Catégories</div>
               </div>
               <div>
                  <div class="text-4xl font-bold mb-2">100%</div>
                  <div class="text-blue-100">Contenu gratuit</div>
               </div>
            </div>
         </div>
      </div>
   </div>
HTML))
->route('/about')
->title('À propos - TechBlog');
