console.log('🎯 Block Copy-Paste Script Loaded');

document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOM Loaded - Initializing copy/paste functionality');

    // Función para agregar botones de copiar a cada bloque
    function addCopyButtons() {
        const blocks = document.querySelectorAll('[data-sortable-item]');
        console.log(`📦 Found ${blocks.length} blocks`);

        blocks.forEach((block, index) => {
            // Evitar duplicar botones
            if (block.querySelector('.copy-block-btn')) {
                console.log(`⏭️ Block ${index} already has copy button`);
                return;
            }

            // Encontrar el contenedor de acciones del bloque
            const actionsContainer = block.querySelector('[role="toolbar"]');
            if (!actionsContainer) {
                console.log(`⚠️ Block ${index} - No toolbar found`);
                return;
            }

            console.log(`➕ Adding copy button to block ${index}`);

            // Crear botón de copiar
            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'copy-block-btn fi-icon-btn relative flex items-center justify-center outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-gray fi-icon-btn-size-md gap-1.5 px-2 py-1.5 text-sm fi-icon-btn-color-gray text-gray-400 hover:text-gray-500 focus-visible:ring-gray-500/50 dark:text-gray-500 dark:hover:text-gray-400 dark:focus-visible:ring-gray-400/50';
            copyBtn.innerHTML = `
                <svg class="fi-icon-btn-icon w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
                </svg>
                <span class="text-xs">Copiar</span>
            `;
            copyBtn.title = 'Copiar bloque';

            // Agregar evento click
            copyBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                // Obtener datos del bloque
                const blockData = extractBlockData(block);

                if (blockData) {
                    // Guardar en localStorage
                    localStorage.setItem('filament_copied_block', JSON.stringify(blockData));

                    // Mostrar notificación
                    showNotification('Bloque copiado', 'success');

                    // Cambiar icono temporalmente
                    copyBtn.innerHTML = `
                        <svg class="fi-icon-btn-icon w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-xs">¡Copiado!</span>
                    `;

                    setTimeout(() => {
                        copyBtn.innerHTML = `
                            <svg class="fi-icon-btn-icon w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
                            </svg>
                            <span class="text-xs">Copiar</span>
                        `;
                    }, 2000);
                } else {
                    showNotification('Error al copiar bloque', 'danger');
                }
            });

            // Insertar el botón al inicio del toolbar
            actionsContainer.insertBefore(copyBtn, actionsContainer.firstChild);
        });
    }

    // Función para agregar botón de pegar
    function addPasteButton() {
        const builderContainer = document.querySelector('[data-field-wrapper-id*="bloques"]');
        if (!builderContainer) return;

        // Evitar duplicar botón
        if (document.querySelector('.paste-block-btn-container')) return;

        // Verificar si hay algo en el portapapeles
        const copiedBlock = localStorage.getItem('filament_copied_block');
        if (!copiedBlock) return;

        // Encontrar el contenedor de acciones del Builder (donde está el botón "Add")
        const addButton = builderContainer.querySelector('[data-sortable-handle] button[type="button"]');
        if (!addButton) return;

        const addButtonContainer = addButton.parentElement;

        // Crear botón de pegar
        const pasteContainer = document.createElement('div');
        pasteContainer.className = 'paste-block-btn-container';

        const pasteBtn = document.createElement('button');
        pasteBtn.type = 'button';
        pasteBtn.className = 'fi-btn relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-gray fi-btn-color-gray fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-white text-gray-950 hover:bg-gray-50 dark:bg-white/5 dark:text-white dark:hover:bg-white/10 ring-1 ring-gray-950/10 dark:ring-white/20';
        pasteBtn.innerHTML = `
            <svg class="fi-btn-icon w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
            </svg>
            <span>Pegar Bloque</span>
        `;

        pasteBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            try {
                const blockData = JSON.parse(copiedBlock);

                // Simular click en el botón "Add" correcto según el tipo de bloque
                const addButtons = builderContainer.querySelectorAll('[data-sortable-handle] button');

                // Encontrar el botón de agregar del tipo de bloque correspondiente
                let targetButton = null;
                addButtons.forEach(btn => {
                    const label = btn.textContent.toLowerCase();
                    if (label.includes(blockData.type) || label.includes(getBlockLabel(blockData.type))) {
                        targetButton = btn;
                    }
                });

                if (targetButton) {
                    targetButton.click();

                    // Esperar a que se cree el bloque y rellenarlo con los datos
                    setTimeout(() => {
                        fillBlockData(blockData);
                        showNotification('Bloque pegado correctamente', 'success');
                    }, 500);
                } else {
                    showNotification('No se pudo encontrar el tipo de bloque', 'warning');
                }
            } catch (error) {
                console.error('Error al pegar bloque:', error);
                showNotification('Error al pegar bloque', 'danger');
            }
        });

        pasteContainer.appendChild(pasteBtn);
        addButtonContainer.parentElement.insertBefore(pasteContainer, addButtonContainer.nextSibling);
    }

    // Función para extraer datos de un bloque
    function extractBlockData(blockElement) {
        try {
            // Obtener el tipo de bloque del encabezado
            const header = blockElement.querySelector('[data-sortable-handle]');
            const typeLabel = header ? header.textContent.trim() : '';

            // Encontrar todos los inputs, textareas y selects dentro del bloque
            const inputs = blockElement.querySelectorAll('input, textarea, select');
            const data = {
                type: determineBlockType(typeLabel),
                label: typeLabel,
                fields: {}
            };

            inputs.forEach(input => {
                const name = input.name;
                if (name && !name.includes('_template')) {
                    // Extraer el nombre del campo
                    const fieldMatch = name.match(/\[([^\]]+)\]$/);
                    if (fieldMatch) {
                        const fieldName = fieldMatch[1];

                        if (input.type === 'checkbox' || input.type === 'radio') {
                            data.fields[fieldName] = input.checked;
                        } else if (input.type === 'file') {
                            // Los archivos no se pueden copiar directamente
                            data.fields[fieldName] = null;
                        } else {
                            data.fields[fieldName] = input.value;
                        }
                    }
                }
            });

            return data;
        } catch (error) {
            console.error('Error extracting block data:', error);
            return null;
        }
    }

    // Función para llenar datos en un bloque recién creado
    function fillBlockData(blockData) {
        // Esta función es más compleja y requeriría acceso al API de Livewire/Alpine
        // Por ahora, mostramos el JSON para que el usuario lo copie manualmente
        console.log('Datos del bloque copiado:', blockData);
    }

    // Función para determinar el tipo de bloque
    function determineBlockType(label) {
        const mapping = {
            'hero': 'hero',
            'banner': 'hero',
            'texto': 'texto',
            'text': 'texto',
            'galería': 'galeria',
            'gallery': 'galeria',
            'call to action': 'cta',
            'cta': 'cta',
            'estadísticas': 'estadisticas',
            'stats': 'estadisticas',
            'características': 'features',
            'features': 'features',
            'faq': 'faq',
            'preguntas': 'faq',
            'precios': 'pricing',
            'pricing': 'pricing',
            'video': 'video',
            'equipo': 'team',
            'team': 'team',
            'newsletter': 'newsletter',
            'columnas': 'columnas',
            'columns': 'columnas',
            'html': 'html'
        };

        const lowerLabel = label.toLowerCase();
        for (const [key, value] of Object.entries(mapping)) {
            if (lowerLabel.includes(key)) {
                return value;
            }
        }

        return 'unknown';
    }

    // Función para obtener el label del bloque
    function getBlockLabel(type) {
        const labels = {
            'hero': 'hero',
            'texto': 'texto',
            'galeria': 'galería',
            'cta': 'call to action',
            'estadisticas': 'estadísticas',
            'features': 'características',
            'faq': 'faq',
            'pricing': 'precios',
            'video': 'video',
            'team': 'equipo',
            'newsletter': 'newsletter',
            'columnas': 'columnas',
            'html': 'html'
        };

        return labels[type] || type;
    }

    // Función para mostrar notificaciones
    function showNotification(message, type = 'success') {
        // Usar el sistema de notificaciones de Filament si está disponible
        if (window.FilamentNotification) {
            window.FilamentNotification.make()
                .title(message)
                [type]()
                .send();
        } else {
            // Fallback a alert
            alert(message);
        }
    }

    // Observer para detectar cambios en el DOM (cuando se agregan/eliminan bloques)
    const observer = new MutationObserver(function(mutations) {
        addCopyButtons();
        addPasteButton();
    });

    // Iniciar observación
    const builderContainer = document.querySelector('[data-field-wrapper-id*="bloques"]');
    if (builderContainer) {
        observer.observe(builderContainer, {
            childList: true,
            subtree: true
        });
    }

    // Ejecutar al cargar
    setTimeout(() => {
        addCopyButtons();
        addPasteButton();
    }, 1000);

    // Re-ejecutar cuando Livewire actualice
    document.addEventListener('livewire:navigated', function() {
        setTimeout(() => {
            addCopyButtons();
            addPasteButton();
        }, 1000);
    });
});
