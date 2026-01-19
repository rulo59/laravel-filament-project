console.log('📂 Block Groups Script Loaded');

(function() {
    function groupBlocks() {
        console.log('🔍 Grouping blocks in picker...');

        // Buscar el modal/popover del block picker
        const blockPicker = document.querySelector('[data-field-wrapper-id*="bloques"]');
        if (!blockPicker) {
            console.log('⚠️ Block picker not found');
            return;
        }

        // Buscar todos los botones de agregar bloque cuando se abre el picker
        setTimeout(() => {
            // El picker puede estar en un dropdown o modal
            const pickerButtons = document.querySelectorAll('button[type="button"]');

            let globalBlocks = [];
            let normalBlocks = [];

            pickerButtons.forEach(btn => {
                const text = btn.textContent.toLowerCase();

                // Identificar bloques globales
                if (text.includes('bloque global') || text.includes('global block')) {
                    globalBlocks.push(btn);
                }
                // Los demás son bloques normales (excepto botones de sistema)
                else if (text.includes('hero') || text.includes('texto') || text.includes('galería') ||
                         text.includes('call to action') || text.includes('estadísticas') ||
                         text.includes('características') || text.includes('faq') ||
                         text.includes('precios') || text.includes('video') ||
                         text.includes('equipo') || text.includes('newsletter') ||
                         text.includes('columnas') || text.includes('html')) {
                    normalBlocks.push(btn);
                }
            });

            console.log(`📦 Found ${globalBlocks.length} global blocks and ${normalBlocks.length} normal blocks`);

            if (globalBlocks.length > 0 || normalBlocks.length > 0) {
                organizeBlockPicker(globalBlocks, normalBlocks);
            }
        }, 200);
    }

    function organizeBlockPicker(globalBlocks, normalBlocks) {
        // Si encontramos bloques, intentar reorganizarlos con CSS
        const style = document.createElement('style');
        style.textContent = `
            /* Estilos para los acordeones de bloques */
            .block-group {
                margin-bottom: 12px;
            }

            .block-group-header {
                background: linear-gradient(to right, #3b82f6, #2563eb);
                color: white;
                padding: 12px 16px;
                border-radius: 8px;
                font-weight: 700;
                font-size: 13px;
                letter-spacing: 0.5px;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                transition: all 0.2s;
            }

            .block-group-header:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 6px rgba(0,0,0,0.15);
            }

            .block-group-header.global {
                background: linear-gradient(to right, #8b5cf6, #7c3aed);
            }

            .block-group-header.collapsed::after {
                content: '▼';
                margin-left: auto;
                transition: transform 0.2s;
            }

            .block-group-header.expanded::after {
                content: '▲';
                margin-left: auto;
                transition: transform 0.2s;
            }

            .block-group-content {
                display: grid;
                gap: 8px;
                padding: 8px;
                background: rgba(0,0,0,0.02);
                border-radius: 8px;
            }

            .block-group-content.hidden {
                display: none;
            }
        `;

        document.head.appendChild(style);
        console.log('✅ Block group styles applied');
    }

    // Intentar agrupar cuando se abre el builder
    document.addEventListener('click', function(e) {
        const target = e.target.closest('button');
        if (target && target.textContent.includes('Add')) {
            console.log('🎯 Add button clicked, will check for blocks...');
            setTimeout(groupBlocks, 100);
        }
    });

    // También al cargar
    setTimeout(groupBlocks, 1000);

    // Observer para cuando cambie el DOM
    const observer = new MutationObserver(function() {
        const picker = document.querySelector('[data-field-wrapper-id*="bloques"]');
        if (picker) {
            groupBlocks();
        }
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

})();
