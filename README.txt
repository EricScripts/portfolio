PORTFOLIO (PHP) - Eric Francis Adolfo

PAG-GAMIT SA XAMPP
1. I-copy ang folder nga "portfolio" sa:  C:\xampp\htdocs\
2. I-start ang Apache sa XAMPP Control Panel.
3. Ablihi sa browser:  http://localhost/portfolio/

UNSAY USBON
- data/config.php    -> ngalan, course, school, email ug GitHub
- data/projects.php  -> mga project (pwede ka mag-dugang ug 'link')
- data/skills.php    -> mga skill
- assets/img/photo.png -> imong litrato nga gigamit sa hero ug social preview; ilisi kung gusto ka mogamit ug laing litrato
- assets/css/style.css -> colors ug design

Walay database nga kinahanglan.

ADDING PROJECTS AND CREATIVE WORK
- Add a project by copying an array item in data/projects.php and updating its title, description, points, stack, and optional link. All text is escaped by the page.
- Add creative images under assets/img/creative/. In data/creative.php, add an item with a title, category (photo, video, or design), image path, and meaningful alt text. Description and link are optional.
- For a video, set category to 'video' and add its YouTube, Google Drive, Facebook, or local MP4 URL/path in the 'video' field. Local MP4 files can be placed under assets/video/ or assets/videos/. Video cards open in the on-page lightbox; add an optional 'poster' path under assets/img/creative/ for Drive or Facebook thumbnails.
- YouTube cards use the video thumbnail automatically. Local MP4 cards use a frame from the video unless a poster is provided. Drive and Facebook cards show a neutral title thumbnail when no poster is supplied. Add an optional 'duration' string to show a duration badge.
- Photos and graphic designs open in the built-in lightbox. Use the filter buttons to browse by category.
- Replace the remaining [Sample Graphic Design] entry and its placeholder SVG with your own work when ready.
- Add your CV as assets/cv.pdf. The Download CV button appears automatically only when that file exists.
- Replace bracketed personal placeholders in data/config.php with your real course, school, email address, and GitHub URL.

ANIMATION CONTROLS
- Edit the rotating hero titles in the 'roles' array in data/config.php.
- Tune motion using the --duration-fast, --duration-medium, --duration-slow, and --ease-out variables near the top of assets/css/style.css.
- The hero role switcher uses a typewriter effect, and the portrait floats and tilts on fine-pointer devices. Tech chips and parallax layers are part of the hero only; reduced-motion disables the hero's continuous and pointer-driven animations.
- Tune the hero by changing --hero-parallax-strength (0 disables pointer parallax; 1 is the default) and --hero-glow-rgb in assets/css/style.css.
- Animation features are initialized separately in assets/js/main.js (revealOnScroll, initNetworkAnimation, initRotatingText, initHeroParallax, initCardTilt, initScrollProgress, and initActiveNavigation).
