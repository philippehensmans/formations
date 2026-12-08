<?php
/**
 * Configuration de l'API Claude (Anthropic)
 * Ce fichier est gitignore - ne pas commiter avec la cle API
 *
 * Instructions :
 * 1. Copiez ce fichier dans ai-config.php a la racine du projet
 * 2. Remplacez 'YOUR_API_KEY_HERE' par votre cle API Anthropic
 * 3. Le fichier est automatiquement ignore par git
 *
 * SECURITE :
 * - Ne jamais laisser une copie ou une sauvegarde (ai-config.php.bak, ai-config.php~...)
 *   dans le dossier web : elle exposerait la cle en clair. Le .htaccess racine bloque
 *   deja ces fichiers sous Apache, mais la methode la plus sure est de placer le
 *   fichier HORS du dossier web et de definir la variable d'environnement :
 *       AI_CONFIG_PATH=/chemin/hors/webroot/ai-config.php
 * - La cle ne doit jamais etre affichee dans le HTML ni envoyee au navigateur.
 */

define('ANTHROPIC_API_KEY', 'YOUR_API_KEY_HERE');
define('ANTHROPIC_MODEL', 'claude-sonnet-4-5-20250929');
define('ANTHROPIC_MAX_TOKENS', 4096);
