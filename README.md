# Plugin Typo pour Dotclear 2

[![Release](https://img.shields.io/github/v/release/franck-paul/typo)](https://github.com/franck-paul/typo/releases)
[![Date](https://img.shields.io/github/release-date/franck-paul/typo)](https://github.com/franck-paul/typo/releases)
[![Issues](https://img.shields.io/github/issues/franck-paul/typo)](https://github.com/franck-paul/typo/issues)
[![License](https://img.shields.io/github/license/franck-paul/typo)](https://github.com/franck-paul/typo/blob/main/LICENSE)

## Présentation

Applique des remplacements typographiques au contenu des billets et des commentaires avec SmartyPants & Typographer.

Ce plugin utilise la bibliothèque [PHP SmartyPants & Typographer](https://michelf.ca/projets/php-smartypants/) de Michel Fortin, portage PHP de la bibliothèque Perl [SmartyPants originale](https://daringfireball.net/projects/smartypants/) de John Gruber. Elle convertit les signes de ponctuation ASCII ordinaires en entités HTML typographiques.

## Exemple

Le texte suivant :

> Un jour \-- ou plutôt une nuit \--, je crois cela se déroulait pendant ma lecture de << À la recherche du temps perdu >>, il me semble\... Mais je m\'égare alors reprenons le fil de notre conversation : \"¿ Cómo estás ?\" me demandait le garçon de café auquel j\'avais répondu sans faire attention d\'un >>Ich weiß es nicht<< maladroit.

Sera transformé ainsi :

> Un jour — ou plutôt une nuit —, je crois que cela se déroulait pendant ma lecture de « À la recherche du temps perdu », il me semble… Mais je m’égare alors reprenons le fil de notre conversation : “¿ Cómo estás ?” me demandait le garçon de café auquel j’avais répondu sans faire attention d’un »Ich weiß es nicht« maladroit.
