# Architecture MVC

La nouvelle racine web est public/.

Organisation :

app/
  Controllers/
  Core/
  Models/
  Services/
  Views/
    home/
    pages/
public/
  index.php
  assets/
data/

Le serveur de développement peut être lancé depuis public/ :

cd /d C:\Users\Admin\Desktop\badappli\public
C:\wamp64\bin\php\php8.5.0\php.exe -S 127.0.0.1:8000

Les pages métier sont regroupées dans app/Views/pages et sont exposées uniquement par les points d’entrée public/. Les fichiers communs sont centralisés dans app/Core ; aucun fichier métier n'est conservé à la racine du projet.
