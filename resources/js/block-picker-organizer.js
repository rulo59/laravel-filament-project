console.log('🎨 Block Picker Organizer Loaded');

(function() {
    let initialized = false;

    function organizeBlockPicker() {
        // Buscar el contenedor del builder cuando se muestra el picker
        const pickerContainer = document.querySelector('[role="dialog"], [data-radix-popper-content-wrapper]');

        if (!pickerContainer || pickerContainer.classList.contains('block-picker-organized')) {
            return;
        }

        console.log('🔍 Organizing block picker...');

        // Buscar todos los botones de bloques
        const blockButtons = Array.from(pickerContainer.querySelectorAll('button[type="button"]'))
            .filter(btn => {
                const text = btn.textContent.toLowerCase();
                return text.includes('bloque global') ||
                       text.includes('hero') ||
                       text.includes('texto') ||
                       text.includes('galería') ||
                       text.includes('call to action') ||
                       text.includes('estadísticas') ||
                       text.includes('características') ||
                       text.includes('faq') ||
                       text.includes('precio') ||
                       text.includes('video') ||
                       text.includes('equipo') ||
                       text.includes('newsletter') ||
                       text.includes('columnas') ||
                       text.includes('html');
            });

        if (blockButtons.length === 0) {
            console.log('⚠️ No block buttons found');
            return;
        }

        console.log(`📦 Found ${blockButtons.length} block buttons`);

        // Separar bloques globales de bloques normales
        const globalBlocks = blockButtons.filter(btn =>
            btn.textContent.toLowerCase().includes('bloque global')
        );

        const normalBlocks = blockButtons.filter(btn =>
            !btn.textContent.toLowerCase().includes('bloque global')
        );

        console.log(`🌐 ${globalBlocks.length} global blocks, 📦 ${normalBlocks.length} normal blocks`);

        if (globalBlocks.length === 0 && normalBlocks.length === 0) {
            return;
        }

        // Encontrar el contenedor padre de los botones
        const gridContainer = blockButtons[0]?.closest('[class*="grid"]');
        if (!gridContainer) {
            console.log('⚠️ Grid container not found');
            return;
        }

        // Marcar como organizado
        pickerContainer.classList.add('block-picker-organized');

        // Crear nuevo layout con acordeones
        const newContainer = document.createElement('div');
        newContainer.className = 'block-picker-organized-layout';
        newContainer.style.cssText = 'width: 100%; display: flex; flex-direction: column; gap: 16px;';

        // Crear sección de bloques globales
        if (globalBlocks.length > 0) {
            const globalSection = createAccordionSection(
                '🌐 Bloques Globales',
                globalBlocks,
                true,
                '#8b5cf6'
            );
            newContainer.appendChild(globalSection);
        }

        // Crear sección de bloques normales
        if (normalBlocks.length > 0) {
            const normalSection = createAccordionSection(
                '📦 Bloques de Contenido',
                normalBlocks,
                true,
                '#3b82f6'
            );
            newContainer.appendChild(normalSection);
        }

        // Reemplazar el contenido
        gridContainer.replaceWith(newContainer);

        console.log('✅ Block picker organized successfully!');
    }

    function createAccordionSection(title, blocks, defaultOpen, color) {
        const section = document.createElement('div');
        section.className = 'block-section';
        section.style.cssText = 'border: 2px solid ' + color + '20; border-radius: 12px; overflow: hidden;';

        // Header del acordeón
        const header = document.createElement('button');
        header.type = 'button';
        header.className = 'block-section-header';
        header.style.cssText = `
            width: 100%;
            padding: 14px 16px;
            background: ${color};
            color: white;
            font-weight: 700;
            font-size: 14px;
            text-align: left;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s;
        `;

        const headerText = document.createElement('span');
        headerText.textContent = title;

        const arrow = document.createElement('span');
        arrow.textContent = defaultOpen ? '▼' : '▶';
        arrow.style.cssText = 'transition: transform 0.2s; font-size: 12px;';

        header.appendChild(headerText);
        header.appendChild(arrow);

        // Contenido del acordeón
        const content = document.createElement('div');
        content.className = 'block-section-content';
        content.style.cssText = `
            display: ${defaultOpen ? 'grid' : 'none'};
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            padding: 16px;
            background: white;
            dark:background: #1f2937;
        `;

        // Añadir los bloques al contenido
        blocks.forEach(block => {
            // Clonar el botón para evitar problemas con eventos
            const clonedBlock = block.cloneNode(true);

            // Mantener el evento onclick original
            clonedBlock.onclick = block.onclick;

            // Mejorar el estilo del botón
            clonedBlock.style.cssText = `
                ${block.style.cssText}
                transition: all 0.2s;
            `;

            content.appendChild(clonedBlock);
        });

        // Toggle del acordeón
        header.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const isOpen = content.style.display === 'grid';
            content.style.display = isOpen ? 'none' : 'grid';
            arrow.textContent = isOpen ? '▶' : '▼';

            if (!isOpen) {
                header.style.opacity = '1';
            } else {
                header.style.opacity = '0.8';
            }
        });

        section.appendChild(header);
        section.appendChild(content);

        return section;
    }

    // Observar cuando se abra el modal/dropdown del picker
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(mutation => {
            mutation.addedNodes.forEach(node => {
                if (node.nodeType === 1) {
                    const isDialog = node.getAttribute?.('role') === 'dialog' ||
                                   node.querySelector?.('[role="dialog"]') ||
                                   node.hasAttribute?.('data-radix-popper-content-wrapper') ||
                                   node.querySelector?.('[data-radix-popper-content-wrapper]');

                    if (isDialog) {
                        console.log('📂 Dialog detected, organizing...');
                        setTimeout(organizeBlockPicker, 100);
                    }
                }
            });
        });
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

    // También intentar al cargar y después de un tiempo
    setTimeout(organizeBlockPicker, 1000);
    setTimeout(organizeBlockPicker, 2000);

    console.log('👀 Block picker organizer active');
})();
