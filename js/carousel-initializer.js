console.log("🚀 Carrossel Inicializador carregado."); 

document.addEventListener('DOMContentLoaded', () => {

    // Função genérica para inicializar um carrossel, adaptando-se aos diferentes seletores
    function initializeCarousel(trackSelectorId, prevBtnSelectorId, nextBtnSelectorId, itemSelectorClass, gap) {
        
        // 1. Seleciona os elementos principais por ID
        const track = document.getElementById(trackSelectorId);
        const prevButton = document.getElementById(prevBtnSelectorId);
        const nextButton = document.getElementById(nextBtnSelectorId);

        // Se os elementos não existirem na página atual, a função simplesmente retorna (ignora).
        if (!track || !prevButton || !nextButton) {
            return; 
        }

        // 2. Calcula a quantidade de rolagem
        const firstItem = track.querySelector(itemSelectorClass);
        // Usa a largura do item + o gap para saber exatamente o quanto rolar.
        const scrollAmount = firstItem ? firstItem.offsetWidth + gap : 300; 

        // 3. Listener para o botão 'Anterior'
        prevButton.addEventListener('click', () => {
            track.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        });

        // 4. Listener para o botão 'Próximo'
        nextButton.addEventListener('click', () => {
            track.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });

        console.log(`Carrossel '${trackSelectorId}' inicializado com sucesso.`);
    }

    // =========================================================
    // 1. Tenta inicializar o Carrossel da página INDEX
    // (Estrutura Antiga/Original: ID com 'carousel' e gap de 20px)
    // =========================================================
    initializeCarousel(
        'carouselTrack',    // ID do track (UL)
        'carouselPrev',     // ID do botão Anterior
        'carouselNext',     // ID do botão Próximo
        '.carousel-item',   // Classe do item
        20                  // Gap de 20px (do seu CSS antigo)
    );

    // =========================================================
    // 2. Tenta inicializar o Carrossel da página CARTINHAS
    // (Nova Estrutura: ID com 'cartinhas' e gap de 18px)
    // =========================================================
    // ATENÇÃO: Verifique se sua página de cartinhas está usando as IDs:
    // <div id="cartinhasContainer" ...>
    // <button id="prevBtn" ...>
    // <button id="nextBtn" ...>
    initializeCarousel(
        'cartinhasContainer', // ID do track (DIV)
        'prevBtn',            // ID do botão Anterior
        'nextBtn',            // ID do botão Próximo
        '.card-cartinha',     // Classe do item
        18,                   // Gap de 18px (do seu novo CSS de cartinhas)  
        1                    
    );
});