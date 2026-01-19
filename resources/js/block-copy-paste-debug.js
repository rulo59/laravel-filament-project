console.log('🎯 Block Copy-Paste Script LOADED!');

// Ejecutar inmediatamente
(function() {
    console.log('🚀 Immediate execution');
    
    function init() {
        console.log('🔍 Searching for blocks...');
        
        // Buscar bloques
        const blocks = document.querySelectorAll('[data-sortable-item]');
        console.log(`📦 Found ${blocks.length} sortable blocks`);
        
        if (blocks.length === 0) {
            console.log('⏰ No blocks found yet, will retry...');
            return false;
        }
        
        blocks.forEach((block, index) => {
            const toolbar = block.querySelector('[role="toolbar"]');
            console.log(`Block ${index}:`, {
                hasToolbar: !!toolbar,
                hasCopyBtn: !!block.querySelector('.copy-block-btn')
            });
            
            if (toolbar && !block.querySelector('.copy-block-btn')) {
                console.log(`✅ Adding copy button to block ${index}`);
                const copyBtn = createCopyButton(block, index);
                toolbar.insertBefore(copyBtn, toolbar.firstChild);
            }
        });
        
        // Agregar botón de pegar
        addPasteButton();
        
        return true;
    }
    
    function createCopyButton(block, index) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'copy-block-btn';
        btn.style.cssText = `
            background: #3b82f6;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            margin-right: 8px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        `;
        btn.innerHTML = '📋 COPIAR';
        btn.title = 'Copiar este bloque';
        
        btn.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log(`📋 Copy clicked on block ${index}`);
            
            const data = extractBlockData(block);
            console.log('Block data:', data);
            
            if (data) {
                localStorage.setItem('filament_copied_block', JSON.stringify(data));
                btn.style.background = '#10b981';
                btn.innerHTML = '✅ COPIADO';
                console.log('💾 Saved to localStorage');
                
                // Actualizar botones de pegar
                setTimeout(() => {
                    addPasteButton();
                    btn.style.background = '#3b82f6';
                    btn.innerHTML = '📋 COPIAR';
                }, 2000);
                
                alert('✅ Bloque copiado al portapapeles');
            }
        };
        
        return btn;
    }
    
    function extractBlockData(block) {
        const data = {
            html: block.innerHTML,
            inputs: []
        };
        
        const inputs = block.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            if (input.name && !input.name.includes('_template')) {
                data.inputs.push({
                    name: input.name,
                    type: input.type,
                    value: input.value,
                    checked: input.checked
                });
            }
        });
        
        return data;
    }
    
    function addPasteButton() {
        console.log('🔍 Looking for paste button location...');
        
        // Eliminar botón anterior si existe
        const oldBtn = document.querySelector('.paste-block-btn-custom');
        if (oldBtn) {
            oldBtn.remove();
        }
        
        const copiedBlock = localStorage.getItem('filament_copied_block');
        if (!copiedBlock) {
            console.log('📦 No block in clipboard');
            return;
        }
        
        console.log('📦 Block found in clipboard!');
        
        // Buscar el contenedor de bloques
        const container = document.querySelector('[data-field-wrapper-id*="bloques"]');
        if (!container) {
            console.log('⚠️ Block container not found');
            return;
        }
        
        console.log('✅ Found block container');
        
        // Crear botón de pegar
        const pasteBtn = document.createElement('button');
        pasteBtn.type = 'button';
        pasteBtn.className = 'paste-block-btn-custom';
        pasteBtn.style.cssText = `
            background: #f59e0b;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            margin: 16px 0;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        `;
        pasteBtn.innerHTML = '📥 PEGAR BLOQUE COPIADO';
        
        pasteBtn.onclick = function(e) {
            e.preventDefault();
            console.log('📥 Paste button clicked!');
            const data = JSON.parse(copiedBlock);
            console.log('Data to paste:', data);
            alert('📥 Función de pegar en desarrollo. Los datos están en la consola.');
        };
        
        // Insertar al principio del contenedor
        container.insertBefore(pasteBtn, container.firstChild);
        console.log('✅ Paste button added!');
    }
    
    // Intentar inicializar inmediatamente
    console.log('🎬 First attempt...');
    if (!init()) {
        // Si no hay bloques, reintentar después
        console.log('⏰ Scheduling retries...');
        setTimeout(() => {
            console.log('⏰ Retry 1 (500ms)');
            init();
        }, 500);
        setTimeout(() => {
            console.log('⏰ Retry 2 (1000ms)');
            init();
        }, 1000);
        setTimeout(() => {
            console.log('⏰ Retry 3 (2000ms)');
            init();
        }, 2000);
    }
    
    // Observer para detectar cambios
    const observer = new MutationObserver(function() {
        console.log('🔄 DOM changed, checking blocks...');
        init();
    });
    
    // Observar todo el documento
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
    
    console.log('👀 Observer active');
})();

// También al cargar DOM
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOMContentLoaded event fired');
});
