const menuBtn = document.querySelector('#menuBtn');
const nav = document.querySelector('#nav');

if (menuBtn && nav) {
  menuBtn.addEventListener('click', () => {
    nav.classList.toggle('open');
  });
}

const ratingChips = document.querySelectorAll('.rating-chip input');
ratingChips.forEach((input) => {
  input.addEventListener('change', () => {
    const groupName = input.name;
    document.querySelectorAll(`input[name="${groupName}"]`).forEach((item) => {
      item.closest('.rating-chip')?.classList.toggle('selected', item.checked);
    });
  });
});
