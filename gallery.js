// === Filtros & búsqueda ===
const chips = document.querySelectorAll(".gallery-filters .chip");
const search = document.getElementById("gallerySearch");
const grid = document.getElementById("galleryGrid");
const items = Array.from(grid.querySelectorAll(".gallery-item"));
const empty = document.getElementById("galleryEmpty");

let currentArtist = "all";

function applyFilters() {
  const q = (search.value || "").toLowerCase().trim();
  let visible = 0;

  items.forEach((figure) => {
    const artist = figure.dataset.artist;
    const text = figure.innerText.toLowerCase();

    const matchesArtist = currentArtist === "all" || artist === currentArtist;
    const matchesQuery = !q || text.includes(q);

    const show = matchesArtist && matchesQuery;
    figure.style.display = show ? "" : "none";
    if (show) visible++;
  });

  empty.hidden = visible > 0;
}

chips.forEach((btn) => {
  btn.addEventListener("click", () => {
    chips.forEach((c) => c.classList.remove("is-active"));
    btn.classList.add("is-active");
    currentArtist = btn.dataset.filter;
    applyFilters();
  });
});

search.addEventListener("input", applyFilters);
applyFilters();

// === Lightbox ===
const modal = document.getElementById("gLightbox");
const imgEl = document.getElementById("gImg");
const capEl = document.getElementById("gCaption");
const btnPrev = document.querySelector(".garrow--prev");
const btnNext = document.querySelector(".garrow--next");
const btnClose = document.querySelector(".gclose");

let currentIndex = -1;
let currentList = [];

// abre lightbox con la lista filtrada actual
function openAt(index) {
  currentList = items.filter((el) => el.style.display !== "none");
  if (!currentList.length) return;

  currentIndex = (index + currentList.length) % currentList.length;
  const fig = currentList[currentIndex];

  const img = fig.querySelector("img");
  const cap = fig.querySelector("figcaption")?.innerText || "";

  imgEl.src = img.src;
  imgEl.alt = img.alt || cap;
  capEl.textContent = cap;

  modal.hidden = false;
  modal.setAttribute("aria-hidden", "false");
}

function closeModal() {
  modal.hidden = true;
  modal.setAttribute("aria-hidden", "true");
  imgEl.src = "";
}

btnPrev.addEventListener("click", () => openAt(currentIndex - 1));
btnNext.addEventListener("click", () => openAt(currentIndex + 1));
btnClose.addEventListener("click", closeModal);
modal.addEventListener("click", (e) => {
  if (e.target.matches(".goverlay")) closeModal();
});
document.addEventListener("keydown", (e) => {
  if (modal.hidden) return;
  if (e.key === "Escape") closeModal();
  if (e.key === "ArrowLeft") openAt(currentIndex - 1);
  if (e.key === "ArrowRight") openAt(currentIndex + 1);
});

// click en miniaturas
items.forEach((fig, i) => {
  fig.addEventListener("click", () => {
    // reconstruimos índice respecto a los visibles
    const visibles = items.filter((el) => el.style.display !== "none");
    const idx = visibles.indexOf(fig);
    openAt(idx);
  });
});
