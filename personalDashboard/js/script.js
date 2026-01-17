let currentIndex = 0;
const projectsGrid = document.querySelector('.projects-grid');
const totalProjects = document.querySelectorAll('.project-card').length;
const leftArrow = document.querySelector('.left-arrow');
const rightArrow = document.querySelector('.right-arrow');

function updateSlider() {
  const offset = -currentIndex * 320;  // 320px is the width of each card
  projectsGrid.style.transform = `translateX(${offset}px)`;
}

leftArrow.addEventListener('click', () => {
  if (currentIndex > 0) {
    currentIndex--;
    updateSlider();
  }
});

rightArrow.addEventListener('click', () => {
  if (currentIndex < totalProjects - 3) {  // Prevent moving past the last project
    currentIndex++;
    updateSlider();
  }
});
