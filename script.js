if (!localStorage.getItem("dexfolio_token")) {
  window.location.href = "login.html";
}
// Configuração do Fichário
const TOTAL_PAGES = 20; // Total de páginas (sempre número par)
const SLOTS_PER_PAGE = 9; // Grade 3x3

// Exemplo de dados das cartas (substitua pelas URLs das suas imagens)
// O índice representa o número do slot (1 até 180)
const collectionData = {
  1: { name: "Mega Charizard X EX", image: "https://pokemontcg.io" },
  2: { name: "Mewtwo EX", image: "https://pokemontcg.io" },
  3: { name: "Garchomp EX", image: "https://pokemontcg.io" },
  4: { name: "Gengar EX", image: "https://pokemontcg.io" },
  5: { name: "Treinador", image: "https://pokemontcg.io" },
  6: { name: "Rayquaza EX", image: "https://pokemontcg.io" },
  7: { name: "Ho-Oh EX", image: "https://pokemontcg.io" },
  8: { name: "Mega Venusaur EX", image: "https://pokemontcg.io" },
  9: { name: "Salamence EX", image: "https://pokemontcg.io" },
  10: { name: "Bulbasaur", image: "https://pokemontcg.io" },
  11: { name: "Charmander & Amigos", image: "https://pokemontcg.io" },
  // Slot 12 vazio propositalmente
  13: { name: "Preparação do Professor", image: "https://pokemontcg.io" },
  14: { name: "Squirtle", image: "https://pokemontcg.io" },
  15: { name: "Desafio do Red", image: "https://pokemontcg.io" },
  16: { name: "Charizard & Snorlax", image: "https://pokemontcg.io" },
  // Slot 17 vazio propositalmente
  18: { name: "Charmander", image: "https://pokemontcg.io" }
};

let currentSpread = 1; // 1 = Páginas 1-2, 2 = Páginas 3-4, etc.
let isColorMode = true;

// Elementos do DOM
const leftGrid = document.getElementById("left-grid");
const rightGrid = document.getElementById("right-grid");
const leftPageTitle = document.getElementById("left-page-title");
const rightPageTitle = document.getElementById("right-page-title");
const pageIndicator = document.getElementById("page-indicator");
const totalCardsEl = document.getElementById("total-cards");
const prevBtn = document.getElementById("prev-page");
const nextBtn = document.getElementById("next-page");
const colorBtn = document.getElementById("btn-color");
const fullscreenBtn = document.getElementById("btn-fullscreen");
const closeBtn = document.getElementById("btn-close");
const binderModal = document.getElementById("binder-modal");

// Renderiza uma página individual (9 slots)
function renderPage(pageNumber, gridElement) {
  gridElement.innerHTML = "";
  const startSlot = (pageNumber - 1) * SLOTS_PER_PAGE + 1;

  for (let i = 0; i < SLOTS_PER_PAGE; i++) {
    const slotNumber = startSlot + i;
    const card = collectionData[slotNumber];
    const slotDiv = document.createElement("div");
    slotDiv.className = "card-slot";

    if (card) {
      slotDiv.classList.add("has-card");
      slotDiv.innerHTML = `<img src="${card.image}" alt="${card.name}" title="${card.name} (#${slotNumber})" />`;
      slotDiv.addEventListener("click", () => {
        alert(`Carta: ${card.name} | Slot #${slotNumber}`);
      });
    } else {
      const formattedNumber = String(slotNumber).padStart(3, "0");
      slotDiv.innerHTML = `
        <div class="slot-placeholder">
          SLOT<br>#${formattedNumber}
        </div>
      `;
    }

    gridElement.appendChild(slotDiv);
  }
}

// Atualiza as duas páginas visíveis
function updateBinder() {
  const leftPageNum = currentSpread * 2 - 1;
  const rightPageNum = currentSpread * 2;

  leftPageTitle.textContent = `PÁGINA ${leftPageNum}`;
  rightPageTitle.textContent = `PÁGINA ${rightPageNum}`;
  pageIndicator.textContent = `Páginas ${leftPageNum}-${rightPageNum} de ${TOTAL_PAGES}`;
  totalCardsEl.textContent = Object.keys(collectionData).length;

  renderPage(leftPageNum, leftGrid);
  renderPage(rightPageNum, rightGrid);

  prevBtn.disabled = currentSpread === 1;
  nextBtn.disabled = rightPageNum >= TOTAL_PAGES;
}

// Navegação
prevBtn.addEventListener("click", () => {
  if (currentSpread > 1) {
    currentSpread--;
    updateBinder();
  }
});

nextBtn.addEventListener("click", () => {
  if (currentSpread * 2 < TOTAL_PAGES) {
    currentSpread++;
    updateBinder();
  }
});

// Navegação pelo teclado (Setas Esquerda/Direita)
document.addEventListener("keydown", (e) => {
  if (e.key === "ArrowLeft") prevBtn.click();
  if (e.key === "ArrowRight") nextBtn.click();
});

// Alternar Colorido / Preto e Branco
colorBtn.addEventListener("click", () => {
  isColorMode = !isColorMode;
  binderModal.classList.toggle("grayscale-mode", !isColorMode);
  colorBtn.innerHTML = isColorMode ? "<span>◐</span> Colorido" : "<span>◑</span> P&B";
});

// Tela Cheia
fullscreenBtn.addEventListener("click", () => {
  if (!document.fullscreenElement) {
    document.documentElement.requestFullscreen();
  } else {
    document.exitFullscreen();
  }
});

// Fechar Fichário
closeBtn.addEventListener("click", () => {
  binderModal.style.display = "none";
});

// Inicializar
updateBinder();
