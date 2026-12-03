import './counters';
import './timeline';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// changing hero title animation
const heroTitles = [
    'Masa Depan Digital!',
    'Web Development!',
    'Mobile Apps!',
    'Game Modern!',
];

const heroTitle = document.getElementById('hero-title');

if (heroTitle) {
    let currentIndex = 0;

    setInterval(() => {
        heroTitle.classList.add('title-exit');

        setTimeout(() => {
            currentIndex = (currentIndex + 1) % heroTitles.length;
            heroTitle.textContent = heroTitles[currentIndex];

            heroTitle.classList.remove('title-exit');
        }, 400);
    }, 4000);
}
