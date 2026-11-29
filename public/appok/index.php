<?php
// Régi cím: az Appok oldal helyett a Termékeink (/termekek/) van, a fizetős és az ingyenes
// termékek külön szekcióban. A régi linkek, posztok és keresőtalálatok így is működnek.
// (A termékoldalak címe nem változott: /appok/<slug>/.)
declare(strict_types=1);

header('Location: /termekek/', true, 301);
